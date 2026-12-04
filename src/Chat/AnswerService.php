<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Chat;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Psr\Cache\CacheItemPoolInterface;

/**
 * AI answer of a search query based on the chunks of the hybrid search (bluebot AI Cloud, chat key).
 *
 * Answers are cached per query, language and sources (the same query with changed page contents gets a
 * new answer). Errors of bluebot (no credit, rate limit, timeout) are thrown as BluebotException: the
 * search results are shown anyway, the caller just skips the answer.
 */
class AnswerService
{
    public function __construct(
        private readonly ChatSettings            $settings,
        private readonly BluebotSettings         $bluebot,
        private readonly BluebotClient           $client,
        private readonly ContextBuilder          $context,
        private readonly PromptBuilder           $prompt,
        private readonly ?CacheItemPoolInterface $cache = null,
    )
    {
    }

    /**
     * @param list<array<string, mixed>>   $hits      visible hits of SearchResultProvider::searchHits()
     * @param string                       $language  language of the page (answer language)
     * @param string                       $site      name or host of the website (system prompt)
     * @param callable(list<array>): void|null $onSources receives the sources before the answer is generated
     * @param callable(string): void|null  $onDelta   receives the answer text fragment by fragment (streaming)
     *
     * @throws BluebotException
     */
    public function answer(string $query, array $hits, string $language = '', string $site = '', ?callable $onSources = null, ?callable $onDelta = null): Answer
    {
        if (!$this->settings->canAnswer()) {
            return Answer::none('disabled');
        }

        $query = trim((string)preg_replace('/\s+/u', ' ', $query));

        if ('' === $query || mb_strlen($query) > $this->settings->getMaxQueryLength()) {
            return Answer::none('query');
        }

        $sources = $this->context->build($hits);

        if ([] === $sources) {
            return Answer::none('no_sources');
        }

        $public = array_map(static fn(array $source): array => ['number' => $source['number'], 'id' => $source['id'], 'title' => $source['title'], 'url' => $source['url']], $sources);

        if (null !== $onSources) {
            $onSources($public);
        }

        $item = $this->cache?->getItem($this->cacheKey($query, $sources, $language));

        if (null !== $item && $item->isHit() && \is_array($cached = $item->get())) {
            $content = (string)($cached['content'] ?? '');

            if ('' === $content) {
                return Answer::none('no_answer', $public);
            }

            if (null !== $onDelta) {
                $onDelta($content);
            }

            return new Answer($content, $public, PromptBuilder::citations($content, \count($sources)), '', true, model: (string)($cached['model'] ?? ''));
        }

        $payload = [
            'model' => $this->settings->getModel(),
            'messages' => $this->prompt->build($query, $sources, $language, $site, $this->settings->getInstructions()),
            'max_tokens' => $this->settings->getMaxTokens(),
            'temperature' => $this->settings->getTemperature(),
        ];

        if ('' !== $this->settings->getReasoningEffort()) {
            $payload['reasoning_effort'] = $this->settings->getReasoningEffort();
        }

        $connection = $this->bluebot->chatConnection();

        if (null === $onDelta) {
            $result = $this->client->chatCompletions($connection, $payload, $this->settings->getTimeout());
        } else {
            $forward = self::holdNoAnswer($onDelta);
            $result = $this->client->streamChatCompletions($connection, $payload, $forward, $this->settings->getTimeout());
            $forward(null);
        }

        $content = trim($result['content']);
        $complete = \in_array($result['finish_reason'], ['stop', ''], true);

        if ('' === $content || str_starts_with($content, PromptBuilder::NO_ANSWER)) {
            // a reasoning model that used up max_tokens while thinking is not cached
            if ($complete) {
                $this->store($item, '', $result['model']);
            }

            return new Answer('', $public, [], 'no_answer', false, $result['usage'], $result['model'], $result['finish_reason']);
        }

        if ($complete) {
            $this->store($item, $content, $result['model']);
        }

        return new Answer($content, $public, PromptBuilder::citations($content, \count($sources)), '', false, $result['usage'], $result['model'], $result['finish_reason']);
    }

    /**
     * Holds back the beginning of the stream while it could still be NO_ANSWER, so the visitor never sees
     * it. Call the returned function with null at the end to flush a held fragment.
     *
     * @param callable(string): void $onDelta
     *
     * @return \Closure(string|null): void
     */
    private static function holdNoAnswer(callable $onDelta): \Closure
    {
        $held = '';
        $passed = false;

        return static function (?string $text) use ($onDelta, &$held, &$passed): void {
            if ($passed) {
                if (null !== $text) {
                    $onDelta($text);
                }

                return;
            }

            if (null === $text) {
                // end of the stream: a complete or partial NO_ANSWER is dropped
                if ('' !== trim($held) && !str_starts_with(PromptBuilder::NO_ANSWER, trim($held)) && !str_starts_with(trim($held), PromptBuilder::NO_ANSWER)) {
                    $onDelta($held);
                }

                $held = '';

                return;
            }

            $held .= $text;
            $start = ltrim($held);

            if ('' === $start || str_starts_with(PromptBuilder::NO_ANSWER, $start) || str_starts_with($start, PromptBuilder::NO_ANSWER)) {
                return;
            }

            $passed = true;
            $onDelta($held);
            $held = '';
        };
    }

    private function store(?\Psr\Cache\CacheItemInterface $item, string $content, string $model): void
    {
        if (null === $item || $this->settings->getCacheTtl() <= 0) {
            return;
        }

        $item->set(['content' => $content, 'model' => $model]);
        $item->expiresAfter($this->settings->getCacheTtl());
        $this->cache?->save($item);
    }

    /**
     * @param list<array{text: string}> $sources
     */
    private function cacheKey(string $query, array $sources, string $language): string
    {
        $parts = [
            $this->settings->getModel(),
            $this->settings->getInstructions(),
            strtolower($language),
            mb_strtolower($query),
            ...array_map(static fn(array $source): string => hash('sha256', $source['text']), $sources),
        ];

        // the query itself is never part of the key (hash only)
        return 'prosearch_answer_' . hash('sha256', implode("\0", $parts));
    }
}
