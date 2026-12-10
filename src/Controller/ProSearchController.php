<?php

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Controller;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\AuthenticationException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\InsufficientCreditException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\RateLimitException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\Answer;
use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\AnswerRateLimiter;
use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\AnswerService;
use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\ChatSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\ClientAbortedException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionContext;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionResultRenderer;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionService;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Categories;
use Alnv\ProSearchIndexerContaoAdapterBundle\Stats\AnswerLogRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Stats\FunctionLogRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Search\FrontendRequestToken;
use Alnv\ProSearchIndexerContaoAdapterBundle\Search\IndexNameResolver;
use Alnv\ProSearchIndexerContaoAdapterBundle\Search\DisplayOptions;
use Alnv\ProSearchIndexerContaoAdapterBundle\Search\SearchPanelRenderer;
use Alnv\ProSearchIndexerContaoAdapterBundle\Search\SearchResultProvider;
use Alnv\ProSearchIndexerContaoAdapterBundle\Search\SearchService;
use Contao\CoreBundle\Controller\AbstractController;
use Contao\Input;
use Contao\CoreBundle\Util\LocaleUtil;
use Contao\ModuleModel;
use Contao\PageModel;
use Contao\StringUtil;
use Contao\System;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\JsonResponse;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route(defaults: ['_scope' => 'frontend', '_token_check' => false])]
class ProSearchController extends AbstractController
{
    private const string LEGACY_ROUTE_PREFIX = 'elastic-controller.';

    public function __construct(
        private readonly SearchService $searchService,
        private readonly IndexNameResolver $indexNameResolver,
        private readonly ?SearchResultProvider $resultProvider = null,
        private readonly ?SearchPanelRenderer $panelRenderer = null,
        private readonly ?FrontendRequestToken $requestToken = null,
        private readonly ?AnswerService $answerService = null,
        private readonly ?ChatSettings $chatSettings = null,
        private readonly ?AnswerRateLimiter $answerRateLimiter = null,
        private readonly ?LoggerInterface $logger = null,
        private readonly ?AnswerLogRepository $answerLog = null,
        private readonly ?FunctionService $functionService = null,
        private readonly ?FunctionResultRenderer $functionRenderer = null,
        #[Autowire(service: 'prosearch.function_rate_limiter')]
        private readonly ?AnswerRateLimiter $functionRateLimiter = null,
        private readonly ?FunctionLogRepository $functionLog = null,
    ) {
    }

    #[Route(path: '/prosearch/search/results', name: 'prosearch-controller.search_results', methods: ['POST'])]
    #[Route(path: '/elastic/search/results', name: 'elastic-controller.search_results', methods: ['POST'])]
    public function getSearchResults(Request $request): JsonResponse
    {
        $this->deprecateLegacyRoute($request, '/prosearch/search/results');
        $this->container->get('contao.framework')->initialize();

        if (!$this->requestToken()->isValid($request)) {
            return $this->requestToken()->createInvalidTokenResponse();
        }

        $this->closeSession($request);
        $params = $this->getParams($request);

        $result = $this->resultProvider()->search([
            'query' => $params['query'],
            'module' => $params['module'],
            'root' => $params['root'],
            'categories' => $params['categories'],
            'group' => $params['group'],
            'search_after' => $params['search_after'],
            'source' => $params['source'],
        ], $this);

        // rendered results area for prosearch-search.js (same template as the server-side rendering)
        if ($params['view']) {
            $this->applyLanguage($request, $params['root']);
            $module = '' !== $params['module'] ? ModuleModel::findByPk($params['module']) : null;

            $result['view'] = $this->panelRenderer()->render($result, [
                'formId' => $this->sanitizeId($params['form']),
                'idPrefix' => $this->sanitizeId($params['id_prefix']),
                'grouped' => $params['group'],
                'categories' => $params['group'],
                'activeCategories' => \is_array($params['categories']) ? array_values(array_filter($params['categories'], 'is_string')) : [],
                'categoryOptions' => $params['group'] ? (new Categories())->getTranslatedCategories($params['root']) : [],
                'onlyCategories' => StringUtil::deserialize($module?->psSearchCategories, true),
                'headingLevel' => (int) $params['heading'],
                'loaded' => (int) $params['loaded'],
                'display' => DisplayOptions::fromModule($module),
            ]);
        }

        // the front end requests the AI answer separately, so it never delays the results
        $result['results']['answer'] = ($result['results']['answerable'] ?? false) && ChatSettings::moduleAllows($module ?? ('' !== $params['module'] ? ModuleModel::findByPk($params['module']) : null)) && (bool) $this->chatSettings?->canAnswer();

        // data sources (function calling): also requested separately, never on "load more"
        $result['results']['functions'] = '' === $params['search_after'] && (bool) $this->functionService?->isAvailableFor($module ?? ('' !== $params['module'] ? ModuleModel::findByPk($params['module']) : null));

        return $this->requestToken()->createResponse($result);
    }

    /**
     * Data source of a search query (same parameters as the search): the AI decides whether one of the data
     * sources of the module is needed and with which arguments; the result is returned as rendered section
     * ("view") or null with a reason.
     */
    #[Route(path: '/prosearch/search/functions', name: 'prosearch-controller.search_functions', methods: ['POST'])]
    public function getFunctionResults(Request $request): JsonResponse
    {
        $this->container->get('contao.framework')->initialize();

        if (!$this->requestToken()->isValid($request)) {
            return $this->requestToken()->createInvalidTokenResponse();
        }

        $this->closeSession($request);
        $params = $this->getParams($request);
        $module = '' !== $params['module'] ? ModuleModel::findByPk($params['module']) : null;

        if (null === $this->functionService || !$this->functionService->isAvailableFor($module)) {
            return $this->requestToken()->createResponse(['result' => null, 'reason' => 'disabled']);
        }

        if (null !== $this->functionRateLimiter && !$this->functionRateLimiter->consume($request->getClientIp())) {
            return $this->requestToken()->createResponse(['result' => null, 'reason' => 'rate_limit'], Response::HTTP_TOO_MANY_REQUESTS);
        }

        $this->applyLanguage($request, $params['root']);
        $root = '' !== $params['root'] ? PageModel::findByPk($params['root']) : null;
        $language = (string) ($root?->language ?: ($GLOBALS['TL_LANGUAGE'] ?? ''));
        $query = html_entity_decode($params['query'], ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $started = microtime(true);
        $result = $this->functionService->run($query, $module, new FunctionContext($query, $language, (int) $params['root'], (int) $params['module']));
        // keyword encoded like the search statistics, arguments only as hash
        $logId = 'disabled' === $result->reason ? null : $this->functionLog?->log($result, (int) $params['module'], (int) $params['root'], $params['query'], (int) round((microtime(true) - $started) * 1000));

        if (!$result->hasItems()) {
            return $this->requestToken()->createResponse(['result' => null, 'reason' => $result->reason ?: 'empty']);
        }

        return $this->requestToken()->createResponse([
            'result' => [
                'function' => $result->function,
                'heading' => $result->heading,
                'count' => \count($result->items),
                'cached' => $result->cached,
            ],
            'view' => ['html' => $this->functionRenderer()->render($result, $this->sanitizeId($params['id_prefix']), clickToken: null !== $logId ? $this->functionLog->clickToken($logId) : '')],
        ]);
    }

    /**
     * Click on a result link of a data source ("token" from the data-ps-function-log attribute).
     */
    #[Route(path: '/prosearch/search/functions/click', name: 'prosearch-controller.search_functions_click', methods: ['POST'])]
    public function countFunctionClick(Request $request): JsonResponse
    {
        $this->container->get('contao.framework')->initialize();

        if (!$this->requestToken()->isValid($request)) {
            return $this->requestToken()->createInvalidTokenResponse();
        }

        $this->closeSession($request);
        $stored = null !== $this->functionLog && $this->functionLog->click($this->scalar(Input::post('token')));

        return $this->requestToken()->createResponse(['stored' => $stored], $stored ? Response::HTTP_OK : Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * AI answer of a search query (same parameters as the search). Runs the search again on the server (the
     * query vector comes from the cache), so only visible pages are used as sources and no text is taken
     * from the browser.
     *
     * Accept: text/event-stream (or stream=1) streams server-sent events "sources", "delta" (text fragment),
     * "done" and "none" (no answer, with reason); otherwise the complete answer is returned as JSON.
     */
    #[Route(path: '/prosearch/search/answer', name: 'prosearch-controller.search_answer', methods: ['POST'])]
    public function getAnswer(Request $request): Response
    {
        $this->container->get('contao.framework')->initialize();

        if (!$this->requestToken()->isValid($request)) {
            return $this->requestToken()->createInvalidTokenResponse();
        }

        $this->closeSession($request);
        $params = $this->getParams($request);

        $module = '' !== $params['module'] ? ModuleModel::findByPk($params['module']) : null;

        if (null === $this->answerService || !ChatSettings::moduleAllows($module) || !$this->chatSettings?->canAnswer()) {
            return $this->requestToken()->createResponse(Answer::none('disabled')->toArray());
        }

        if (null !== $this->answerRateLimiter && !$this->answerRateLimiter->consume($request->getClientIp())) {
            return $this->requestToken()->createResponse(Answer::none('rate_limit')->toArray(), Response::HTTP_TOO_MANY_REQUESTS);
        }

        $this->applyLanguage($request, $params['root']);
        $root = '' !== $params['root'] ? PageModel::findByPk($params['root']) : null;
        $language = (string) ($root?->language ?: ($GLOBALS['TL_LANGUAGE'] ?? ''));
        $site = (string) ($root?->pageTitle ?: ($root?->title ?: $request->getHost()));
        $query = html_entity_decode($params['query'], ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $search = $this->resultProvider()->searchHits([
            'query' => $params['query'],
            'module' => $params['module'],
            'root' => $params['root'],
            'categories' => $params['categories'],
        ]);

        $started = microtime(true);
        $log = fn (Answer $answer): ?string => $this->logAnswer($answer, $params, $language, $started);
        $stream = str_contains((string) $request->headers->get('Accept'), 'text/event-stream') || filter_var($this->scalar(Input::post('stream')), FILTER_VALIDATE_BOOLEAN);

        if (!$stream) {
            try {
                $answer = $this->answerService->answer($query, $search['hits'], $language, $site);
            } catch (BluebotException $e) {
                $answer = Answer::none($this->errorReason($e));
            }

            return $this->requestToken()->createResponse($answer->toArray() + ['feedback' => $log($answer)]);
        }

        $token = $this->requestToken()->getValue();
        $send = static function (string $event, array $data): void {
            echo 'event: ', $event, "\n", 'data: ', json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE), "\n\n";

            flush();
        };

        $response = new StreamedResponse(function () use ($query, $search, $language, $site, $token, $send, $log): void {
            // without these, PHP (output_buffering, zlib) or Apache (mod_deflate) collect the whole answer
            // and the visitor sees it at once instead of fragment by fragment
            @ini_set('zlib.output_compression', '0');
            @ini_set('implicit_flush', '1');

            if (\function_exists('apache_setenv')) {
                @apache_setenv('no-gzip', '1');
            }

            while (ob_get_level() > 0) {
                @ob_end_flush();
            }

            // SSE comment: sends the headers at once (ignored by the client)
            echo ": stream\n\n";
            flush();

            try {
                $answer = $this->answerService->answer(
                    $query,
                    $search['hits'],
                    $language,
                    $site,
                    static fn (array $sources) => $send('sources', ['sources' => $sources]),
                    static function (string $text) use ($send): void {
                        if (connection_aborted()) {
                            throw new ClientAbortedException();
                        }

                        $send('delta', ['text' => $text]);
                    },
                );
            } catch (ClientAbortedException) {
                return;
            } catch (BluebotException $e) {
                $answer = Answer::none($this->errorReason($e));
            }

            $feedback = $log($answer);

            if ($answer->hasAnswer()) {
                $send('done', ['citations' => $answer->citations, 'cached' => $answer->cached, 'feedback' => $feedback, 'requestToken' => $token]);
            } else {
                $send('none', ['reason' => $answer->reason, 'requestToken' => $token]);
            }
        });

        $response->headers->set('Content-Type', 'text/event-stream; charset=utf-8');
        $response->headers->set('Cache-Control', 'no-store, private');
        $response->headers->set('X-Accel-Buffering', 'no');
        $response->headers->set('Content-Encoding', 'identity');

        return $response;
    }

    /**
     * Thumbs up (1), down (-1) or withdrawn (0) for an AI answer; "feedback" is the signed token of the
     * "done" event.
     */
    #[Route(path: '/prosearch/search/answer/feedback', name: 'prosearch-controller.search_answer_feedback', methods: ['POST'])]
    public function rateAnswer(Request $request): JsonResponse
    {
        $this->container->get('contao.framework')->initialize();

        if (!$this->requestToken()->isValid($request)) {
            return $this->requestToken()->createInvalidTokenResponse();
        }

        $this->closeSession($request);
        $rating = filter_var($this->scalar(Input::post('rating')), FILTER_VALIDATE_INT);
        $stored = false !== $rating && null !== $this->answerLog && $this->answerLog->rate($this->scalar(Input::post('feedback')), $rating);

        return $this->requestToken()->createResponse(['stored' => $stored], $stored ? Response::HTTP_OK : Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Route(path: '/prosearch/search/autocompletion', name: 'prosearch-controller.search_autocompletion', methods: ['POST'])]
    #[Route(path: '/elastic/search/autocompletion', name: 'elastic-controller.search_autocompletion', methods: ['POST'])]
    public function getAutoCompletion(Request $request): JsonResponse
    {
        $this->deprecateLegacyRoute($request, '/prosearch/search/autocompletion');
        $this->container->get('contao.framework')->initialize();

        if (!$this->requestToken()->isValid($request)) {
            return $this->requestToken()->createInvalidTokenResponse();
        }

        $this->closeSession($request);
        $params = $this->getParams($request);

        return $this->requestToken()->createResponse($this->resultProvider()->autocomplete([
            'query' => $params['query'],
            'module' => $params['module'],
            'root' => $params['root'],
            'categories' => $params['categories'],
        ]));
    }

    /**
     * @deprecated since 4.0, use SearchResultProvider::getOptions()
     */
    protected function getOptionsByModuleAndRootId($strModuleId, $strRootPageId = null): array
    {
        return $this->resultProvider()->getOptions((string) $strModuleId, (string) $strRootPageId);
    }

    private function getParams(Request $request): array
    {
        // JSON bodies (fetch() in custom templates of ProSearch < 4) are mapped to POST values
        if (!$request->request->count() && str_contains((string) $request->headers->get('Content-Type'), 'json')) {
            $json = json_decode($request->getContent(), true);

            if (\is_array($json)) {
                foreach ($json as $key => $value) {
                    if (\is_string($key)) {
                        Input::setPost($key, $value);
                    }
                }
            }
        }

        // Contao\Input encodes special characters as before (the statistics store the keywords this way)
        $value = static function (string $key, bool $fromQueryString = false): mixed {
            $post = Input::post($key);

            if ((null === $post || '' === $post) && $fromQueryString) {
                return Input::get($key);
            }

            return $post;
        };

        return [
            'query' => trim($this->scalar($value('query', true))),
            'search_after' => $this->scalar($value('search_after', true)),
            'module' => $this->scalar($value('module')),
            'root' => $this->scalar($value('root')),
            'categories' => $value('categories') ?: [],
            'group' => filter_var($this->scalar($value('group')), FILTER_VALIDATE_BOOLEAN),
            'source' => $this->scalar($value('source')),
            'view' => filter_var($this->scalar($value('view')), FILTER_VALIDATE_BOOLEAN),
            'form' => $this->scalar($value('form')),
            'id_prefix' => $this->scalar($value('id_prefix')),
            'heading' => $this->scalar($value('heading')),
            'loaded' => $this->scalar($value('loaded')),
        ];
    }

    private function applyLanguage(Request $request, string $rootId): void
    {
        $root = '' !== $rootId ? PageModel::findByPk($rootId) : null;

        if (!$root || !$root->language) {
            return;
        }

        $locale = LocaleUtil::formatAsLocale($root->language);
        $request->setLocale($locale);
        $request->attributes->set('_locale', $locale);
        $GLOBALS['TL_LANGUAGE'] = LocaleUtil::formatAsLanguageTag($root->language);
        System::loadLanguageFile('default', $GLOBALS['TL_LANGUAGE'], true);
    }

    private function deprecateLegacyRoute(Request $request, string $path): void
    {
        if (str_starts_with((string) $request->attributes->get('_route'), self::LEGACY_ROUTE_PREFIX)) {
            \trigger_deprecation('alnv/prosearch-indexer-contao-adapter-bundle', '4.0', 'The route "%s" is deprecated and will be removed in 5.0, use "%s" instead.', $request->getPathInfo(), $path);
        }
    }

    /**
     * Statistics row of a requested answer (not for disabled answers); returns the feedback token of an answer.
     */
    private function logAnswer(Answer $answer, array $params, string $language, float $started): ?string
    {
        if (null === $this->answerLog || 'disabled' === $answer->reason) {
            return null;
        }

        $id = $this->answerLog->log([
            'module' => (int) $params['module'],
            'root' => (int) $params['root'],
            // encoded like the keywords of the search statistics
            'keyword' => $params['query'],
            'language' => $language,
            'state' => $answer->hasAnswer() ? 'answered' : $answer->reason,
            'cached' => $answer->cached,
            'sources' => \count($answer->sources),
            'citations' => $answer->citations,
            'prompt_tokens' => $answer->usage['prompt_tokens'] ?? 0,
            'completion_tokens' => $answer->usage['completion_tokens'] ?? 0,
            'model' => $answer->model,
            'duration' => (int) round((microtime(true) - $started) * 1000),
        ]);

        return null !== $id && $answer->hasAnswer() ? $this->answerLog->feedbackToken($id) : null;
    }

    /**
     * Reason of a skipped answer for the front end; the details only go to the log.
     */
    private function errorReason(BluebotException $e): string
    {
        $reason = match (true) {
            $e instanceof InsufficientCreditException => 'credit',
            $e instanceof RateLimitException => 'rate_limit',
            $e instanceof AuthenticationException => 'auth',
            default => 'unavailable',
        };

        if ('credit' === $reason) {
            $this->logger?->info('ProSearch AI answer skipped: the ProSearch wallet has no credit.');
        } else {
            $this->logger?->warning('ProSearch AI answer failed: {message}', ['message' => $e->getMessage()]);
        }

        return $reason;
    }

    private function scalar(mixed $value): string
    {
        return \is_scalar($value) ? (string) $value : '';
    }

    private function sanitizeId(string $id): string
    {
        return preg_replace('/[^A-Za-z0-9_-]/', '', $id) ?: 'ps_search';
    }

    private function closeSession(Request $request): void
    {
        if ($request->hasSession() && $request->getSession()->isStarted()) {
            $request->getSession()->save();
        }
    }

    private function resultProvider(): SearchResultProvider
    {
        return $this->resultProvider ?? new SearchResultProvider($this->searchService, $this->indexNameResolver);
    }

    private function functionRenderer(): FunctionResultRenderer
    {
        return $this->functionRenderer ?? new FunctionResultRenderer();
    }

    private function panelRenderer(): SearchPanelRenderer
    {
        return $this->panelRenderer ?? new SearchPanelRenderer();
    }

    private function requestToken(): FrontendRequestToken
    {
        return $this->requestToken ?? new FrontendRequestToken($this->container->get('contao.csrf.token_manager'), $this->getParameter('contao.csrf_token_name'));
    }
}
