<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Embedding;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingCache;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingService;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Credentials;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Alnv\ProSearchIndexerContaoAdapterBundle\Security\SecretBox;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Contracts\Cache\CacheInterface;

/**
 * Embedding settings with encrypted keys and a simulated bluebot API (32 dimensions).
 */
trait EmbeddingTestTrait
{
    /**
     * @var list<array{method: string, url: string, body: mixed, auth: string}>
     */
    private array $bluebotRequests = [];

    /**
     * BluebotSettings created together with each EmbeddingSettings (same credentials).
     */
    private ?\WeakMap $bluebotSettings = null;

    private function secretBox(): SecretBox
    {
        return new SecretBox('test-secret-for-the-prosearch-unit-tests');
    }

    /**
     * @param array<string, mixed> $credentials columns of tl_search_credentials
     */
    private function embeddingSettings(array $credentials = [], string $instruction = '', int $batchSize = 25, int $maxRequestTokens = 30000): EmbeddingSettings
    {
        $box = $this->secretBox();
        $credentials += [
            'id' => 1, 'type' => 'licence', 'signature' => 'sig', 'key' => 'LIC', 'keys' => '', 'authToken' => '', 'singleDocument' => '',
            'embeddingsEnabled' => '1',
            'bluebotUrl' => 'https://bluebot.test',
            'bluebotApiKey' => $box->encrypt('sk_live_indexing'),
            'bluebotSearchApiKey' => $box->encrypt('sk_live_search'),
            'embeddingDimensions' => '32',
            'hybridVectorWeight' => '0.7',
        ];

        $reader = new class($credentials) extends Credentials {
            public function __construct(private readonly array $values)
            {
            }

            public function getCredentials(): array|bool
            {
                return $this->values;
            }
        };

        $licence = new LicenseProvider($reader);
        $bluebot = new BluebotSettings($licence, $box, 'https://bluebot.default');
        $settings = new EmbeddingSettings($licence, $bluebot, 'Qwen3-Embedding-8B', 1024, $batchSize, $maxRequestTokens, 30.0, 1.5, 86400, $instruction);
        $this->bluebotSettings ??= new \WeakMap();
        $this->bluebotSettings[$settings] = $bluebot;

        return $settings;
    }

    /**
     * Bluebot access (URL, keys) belonging to the given embedding settings.
     */
    private function bluebotFor(EmbeddingSettings $settings): BluebotSettings
    {
        return $this->bluebotSettings[$settings] ?? throw new \LogicException('Create the settings with embeddingSettings().');
    }

    /**
     * @param callable(string, string, array): MockResponse|list<MockResponse>|null $responses
     */
    private function bluebotHttp(callable|array|null $responses = null): MockHttpClient
    {
        $responses ??= fn (string $method, string $url, array $options): MockResponse => $this->embeddingResponse($options);

        return new MockHttpClient(function (string $method, string $url, array $options) use (&$responses): MockResponse {
            $auth = '';

            foreach ($options['headers'] ?? [] as $header) {
                if (str_starts_with(strtolower((string) $header), 'authorization:')) {
                    $auth = trim(substr((string) $header, 14));
                }
            }

            $this->bluebotRequests[] = ['method' => $method, 'url' => $url, 'body' => isset($options['body']) ? json_decode((string) $options['body'], true) : null, 'auth' => $auth];

            return \is_array($responses) ? array_shift($responses) : $responses($method, $url, $options);
        });
    }

    /**
     * Answer of POST /v1/embeddings: a deterministic vector per input, 10 tokens per input.
     */
    private function embeddingResponse(array $options, int $dimensions = 32): MockResponse
    {
        $body = json_decode((string) $options['body'], true);
        $data = [];

        foreach ($body['input'] as $i => $text) {
            $data[] = ['object' => 'embedding', 'index' => $i, 'embedding' => self::vectorFor((string) $text, $dimensions)];
        }

        return new MockResponse(json_encode(['object' => 'list', 'model' => $body['model'], 'data' => $data, 'usage' => ['prompt_tokens' => 10 * \count($data), 'total_tokens' => 10 * \count($data)]]), [
            'response_headers' => ['X-Credits-Remaining' => '9.990000'],
        ]);
    }

    /**
     * @return list<float>
     */
    private static function vectorFor(string $text, int $dimensions = 32): array
    {
        $seed = crc32($text);

        return array_map(static fn (int $i): float => round(sin($seed + $i), 6), range(1, $dimensions));
    }

    private function embeddingService(
        EmbeddingSettings $settings,
        ?MockHttpClient $http = null,
        ?\Closure $sleep = null,
        ?EmbeddingCache $chunkCache = null,
        ?CacheInterface $queryCache = null,
        ?LoggerInterface $logger = null,
    ): EmbeddingService {
        return new EmbeddingService(
            new BluebotClient($http ?? $this->bluebotHttp()),
            $settings,
            $this->bluebotFor($settings),
            $chunkCache ?? $this->createStub(EmbeddingCache::class),
            queryCache: $queryCache,
            logger: $logger,
            sleep: $sleep ?? static function (int $seconds): void {},
        );
    }
}
