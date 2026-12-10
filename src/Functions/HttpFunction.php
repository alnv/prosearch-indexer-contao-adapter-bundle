<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Functions;

use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\Exception\FunctionException;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Data source maintained in the back end (tl_ps_function): calls an external JSON API.
 *
 * Arguments fill {placeholders} of the URL (URL-encoded, never in scheme or host); the remaining ones are
 * sent as query string (GET) or JSON body (POST). The URL always comes from the back end, never from the model.
 */
class HttpFunction implements SearchFunctionInterface
{
    public const array METHODS = ['GET', 'POST'];
    public const array AUTH_TYPES = ['none', 'header', 'bearer', 'query'];

    /**
     * @param array<string, mixed>  $parameters JSON schema object
     * @param array<string, string> $headers    static request headers
     * @param array<string, string> $mapping    response mapping (items, title, url, text, image, date, base)
     */
    public function __construct(
        private readonly HttpClientInterface $client,
        private readonly UrlGuard            $guard,
        private readonly ResponseMapper      $mapper,
        private readonly FunctionSettings    $settings,
        private readonly string              $name,
        private readonly string              $description,
        private readonly string              $heading,
        private readonly string              $method,
        private readonly string              $url,
        private readonly array               $parameters,
        private readonly array               $headers = [],
        private readonly string              $authType = 'none',
        private readonly string              $authName = '',
        #[\SensitiveParameter]
        private readonly string              $authSecret = '',
        private readonly array               $mapping = [],
        private readonly int                 $maxItems = 0,
        private readonly float               $timeout = 0.0,
        private readonly int                 $cacheTtl = 3600,
        private readonly string              $version = '',
    )
    {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getParameters(): array
    {
        return $this->parameters;
    }

    public function getHeading(): string
    {
        return $this->heading;
    }

    public function getCacheTtl(): int
    {
        return $this->cacheTtl;
    }

    /**
     * Changes with every change of the record (result cache key).
     */
    public function getVersion(): string
    {
        return $this->version;
    }

    public function execute(array $arguments, FunctionContext $context): FunctionResult
    {
        [$url, $rest] = self::buildUrl($this->url, $arguments);
        $method = \in_array($this->method, self::METHODS, true) ? $this->method : 'GET';
        $headers = ['Accept' => 'application/json', 'User-Agent' => 'ProSearch (Contao)'] + $this->headers;
        $query = [];

        switch ($this->authType) {
            case 'header':
                $headers[$this->authName ?: 'X-Api-Key'] = $this->authSecret;
                break;
            case 'bearer':
                $headers['Authorization'] = 'Bearer ' . $this->authSecret;
                break;
            case 'query':
                $query[$this->authName ?: 'api_key'] = $this->authSecret;
                break;
        }

        if ('GET' === $method) {
            $query += $rest;
        }

        if ([] !== $query) {
            $url .= (str_contains($url, '?') ? '&' : '?') . http_build_query(array_map(static fn($v) => \is_bool($v) ? ($v ? '1' : '0') : $v, $query), '', '&', PHP_QUERY_RFC3986);
        }

        $pinned = $this->guard->check($url);
        $timeout = $this->timeout > 0 ? min($this->timeout, $this->settings->getTimeout() * 3) : $this->settings->getTimeout();
        $maxBytes = $this->settings->getMaxResponseBytes();

        $options = [
            'headers' => $headers,
            'timeout' => $timeout,
            'max_duration' => $timeout,
            // a redirect could lead to an internal address
            'max_redirects' => 0,
            'resolve' => [$pinned['host'] => $pinned['ip']],
            'on_progress' => static function (int $downloaded) use ($maxBytes): void {
                if ($downloaded > $maxBytes) {
                    throw new FunctionException('The response of the data source is too large.');
                }
            },
        ];

        if ('POST' === $method) {
            $options['json'] = (object)$rest;
        }

        try {
            $response = $this->client->request($method, $url, $options);
            $status = $response->getStatusCode();
            $type = (string)($response->getHeaders(false)['content-type'][0] ?? '');
            $content = $response->getContent(false);
        } catch (ExceptionInterface $e) {
            throw new FunctionException('The data source is not reachable: ' . $e->getMessage(), 0, $e);
        }

        if (204 === $status || 404 === $status) {
            return new FunctionResult();
        }

        if ($status < 200 || $status >= 300) {
            throw new FunctionException(\sprintf('The data source answered with HTTP %d.', $status));
        }

        if ('' !== $type && !str_contains(strtolower($type), 'json')) {
            throw new FunctionException(\sprintf('The data source did not answer with JSON (%s).', $type));
        }

        if (\strlen($content) > $maxBytes) {
            throw new FunctionException('The response of the data source is too large.');
        }

        try {
            $data = '' === trim($content) ? [] : json_decode($content, true, 64, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw new FunctionException('The data source returned invalid JSON.');
        }

        $limit = $this->maxItems > 0 ? min($this->maxItems, $this->settings->getMaxItems()) : $this->settings->getMaxItems();

        return new FunctionResult($this->mapper->map($data, $this->mapping, $limit), $this->heading);
    }

    /**
     * Replaces {placeholders} with URL-encoded arguments.
     *
     * @param array<string, mixed> $arguments
     *
     * @return array{0: string, 1: array<string, mixed>} URL and the arguments not used in it
     */
    public static function buildUrl(string $template, array $arguments): array
    {
        if (!self::isValidTemplate($template)) {
            throw new FunctionException('Placeholders are only allowed in the path and the query of the URL.');
        }

        $rest = $arguments;

        $url = (string)preg_replace_callback('/\{([A-Za-z][A-Za-z0-9_]*)\}/', static function (array $match) use ($arguments, &$rest): string {
            $value = $arguments[$match[1]] ?? '';
            unset($rest[$match[1]]);

            return rawurlencode(\is_bool($value) ? ($value ? '1' : '0') : (string)$value);
        }, $template);

        return [$url, $rest];
    }

    /**
     * No placeholder in scheme, user info or host ("https://{x}.example.org" could reach any host).
     */
    public static function isValidTemplate(string $template): bool
    {
        if (!preg_match('#^(https?://[^/?\#{}]+)(.*)$#i', trim($template), $match)) {
            return false;
        }

        return !str_contains($match[1], '@');
    }

    /**
     * Placeholders used in the URL.
     *
     * @return list<string>
     */
    public static function placeholders(string $template): array
    {
        preg_match_all('/\{([A-Za-z][A-Za-z0-9_]*)\}/', $template, $matches);

        return array_values(array_unique($matches[1]));
    }
}
