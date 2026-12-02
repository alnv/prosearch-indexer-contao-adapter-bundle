<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Embedding;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingCache;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingService;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\AuthenticationException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\InsufficientCreditException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\RateLimitException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\VectorMath;
use PHPUnit\Framework\TestCase;
use Psr\Log\AbstractLogger;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * Document and chunk embedding, cached query embedding, vector helpers and key encryption.
 */
final class EmbeddingServiceTest extends TestCase
{
    use EmbeddingTestTrait;

    protected function tearDown(): void
    {
        unset($GLOBALS['TL_HOOKS']['psEmbeddingQuery']);
    }

    public function testChunkFailureKeepsCachedAndCompletedVectors(): void
    {
        $cachedHash = hash('sha256', 'cached');
        $firstHash = str_repeat('a', 64);
        $secondHash = hash('sha256', 'bbbb');
        $failedHash = hash('sha256', 'failed');
        $cachedVector = self::vectorFor('cached');
        $cache = $this->createMock(EmbeddingCache::class);
        $cache->expects($this->once())->method('fetch')
            ->with([$cachedHash, $firstHash, $secondHash, $failedHash], 'Qwen3-Embedding-8B', 32)
            ->willReturn([$cachedHash => $cachedVector]);
        $cache->expects($this->once())->method('store')
            ->with([
                $firstHash => ['vector' => self::vectorFor('a'), 'tokens' => 4],
                $secondHash => ['vector' => self::vectorFor('bbbb'), 'tokens' => 16],
            ], 'Qwen3-Embedding-8B', 32);
        $http = $this->bluebotHttp(fn (string $m, string $u, array $options): MockResponse =>
            1 === \count($this->bluebotRequests) ? $this->embeddingResponse($options) : new MockResponse('{}', ['http_code' => 402])
        );
        $service = new EmbeddingService(new BluebotClient($http), $settings = $this->embeddingSettings(batchSize: 2), $this->bluebotFor($settings), $cache);

        $result = $service->embedChunks([
            ['text' => 'cached'], ['text' => 'a', 'hash' => $firstHash], ['text' => 'bbbb', 'hash' => 'short'],
            ['text' => 'a', 'hash' => $firstHash], ['text' => '  '], ['text' => 'failed'],
        ]);

        $this->assertSame([$cachedHash => $cachedVector, $firstHash => self::vectorFor('a'), $secondHash => self::vectorFor('bbbb')], $result->vectors);
        $this->assertSame(1, $result->fromCache);
        $this->assertSame(2, $result->requested);
        $this->assertSame(20, $result->tokens);
        $this->assertInstanceOf(InsufficientCreditException::class, $result->error);
        $this->assertSame([['a', 'bbbb'], ['failed']], array_column(array_column($this->bluebotRequests, 'body'), 'input'));
    }

    public function testQueryRateLimitFallsBackWithoutRetryAndOnlySuccessfulQueryIsCached(): void
    {
        $settings = $this->embeddingSettings([
            'bluebotApiKey' => $this->secretBox()->encrypt('index-fixture'),
            'bluebotSearchApiKey' => $this->secretBox()->encrypt('search-fixture'),
        ], instruction: 'Find relevant events');
        $http = $this->bluebotHttp(fn (string $m, string $u, array $options): MockResponse =>
            2 === \count($this->bluebotRequests)
                ? new MockResponse('{}', ['http_code' => 429, 'response_headers' => ['Retry-After' => '1']])
                : $this->embeddingResponse($options)
        );
        $service = new EmbeddingService(
            new BluebotClient($http), $settings, $this->bluebotFor($settings), $this->createStub(EmbeddingCache::class), queryCache: new ArrayAdapter(),
            sleep: static function (int $seconds): void { self::fail('A query must not wait on a rate limit'); },
        );

        $service->embedDocuments(['Karten']);
        $this->assertNull($service->embedQuery('Karten'));
        $this->assertCount(2, $this->bluebotRequests);
        $this->assertFalse($service->embedQuery('Karten')['cached']);
        $this->assertTrue($service->embedQuery('  karten  ')['cached']);
        $this->assertSame(['Bearer index-fixture', 'Bearer search-fixture', 'Bearer search-fixture'], array_column($this->bluebotRequests, 'auth'));
        $this->assertSame(['Karten'], $this->bluebotRequests[0]['body']['input']);
        $this->assertSame(["Instruct: Find relevant events\nQuery: Karten"], $this->bluebotRequests[2]['body']['input']);
    }

    public function testDocumentsUseTheIndexingKeyAndBatches(): void
    {
        $texts = array_map(static fn (int $i): string => 'Text '.$i, range(1, 30));

        $batch = $this->embeddingService($this->embeddingSettings())->embedDocuments($texts);

        $this->assertCount(2, $this->bluebotRequests, '25 inputs per request at most (OVH limit)');
        $this->assertCount(25, $this->bluebotRequests[0]['body']['input']);
        $this->assertSame('Bearer sk_live_indexing', $this->bluebotRequests[0]['auth']);
        $this->assertSame(32, $this->bluebotRequests[0]['body']['dimensions']);
        $this->assertCount(30, $batch->vectors);
        $this->assertSame(300, $batch->tokens);
        $this->assertSame(self::vectorFor('Text 30'), $batch->vectors[29]);
    }

    public function testRequestTokenLimitSplitsBatches(): void
    {
        $service = $this->embeddingService($this->embeddingSettings(maxRequestTokens: 1000));

        $service->embedDocuments([str_repeat('a', 1800), str_repeat('b', 1800), 'c']);

        $this->assertCount(2, $this->bluebotRequests);
        $this->assertSame(['b', 'c'], array_map(static fn (string $t): string => $t[0], $this->bluebotRequests[1]['body']['input']));
    }

    public function testQueriesUseTheSearchKeyAndTheInstruction(): void
    {
        $service = $this->embeddingService($this->embeddingSettings(instruction: 'Given a web search query, retrieve relevant passages that answer the query'));

        $service->embedQuery('Karten für Kinder');

        $this->assertSame('Bearer sk_live_search', $this->bluebotRequests[0]['auth']);
        $this->assertSame(["Instruct: Given a web search query, retrieve relevant passages that answer the query\nQuery: Karten für Kinder"], $this->bluebotRequests[0]['body']['input']);
    }

    public function testDocumentsAreEmbeddedWithoutInstruction(): void
    {
        $this->embeddingService($this->embeddingSettings(instruction: 'Given a web search query'))->embedDocuments(['Familienvorstellung']);

        $this->assertSame(['Familienvorstellung'], $this->bluebotRequests[0]['body']['input']);
    }

    public function testLongerVectorsAreTruncatedAndNormalized(): void
    {
        $http = $this->bluebotHttp(fn (string $m, string $u, array $options): MockResponse => $this->embeddingResponse($options, 64));

        $vector = $this->embeddingService($this->embeddingSettings(), $http)->embedDocuments(['x'])->vectors[0];

        $this->assertCount(32, $vector);
        $this->assertEqualsWithDelta(1.0, sqrt(array_sum(array_map(static fn (float $v): float => $v * $v, $vector))), 1e-9);
    }

    public function testShorterVectorsAreRejected(): void
    {
        $http = $this->bluebotHttp(fn (string $m, string $u, array $options): MockResponse => $this->embeddingResponse($options, 16));

        $this->expectExceptionMessage('16 instead of 32 dimensions');
        $this->embeddingService($this->embeddingSettings(), $http)->embedDocuments(['x']);
    }

    public function testRateLimitIsRetriedAfterRetryAfter(): void
    {
        $waited = [];
        $responses = [
            new MockResponse('{"error":{"message":"slow down"}}', ['http_code' => 429, 'response_headers' => ['Retry-After' => '3']]),
            null,
        ];
        $http = $this->bluebotHttp(function (string $m, string $u, array $options) use (&$responses): MockResponse {
            return array_shift($responses) ?? $this->embeddingResponse($options);
        });

        $batch = $this->embeddingService($this->embeddingSettings(), $http, static function (int $s) use (&$waited): void {
            $waited[] = $s;
        })->embedDocuments(['x']);

        $this->assertSame([3], $waited);
        $this->assertCount(1, $batch->vectors);
    }

    public function testLongRetryAfterIsNotAwaited(): void
    {
        $http = $this->bluebotHttp([new MockResponse('{}', ['http_code' => 429, 'response_headers' => ['Retry-After' => '120']])]);

        $this->expectException(RateLimitException::class);
        $this->embeddingService($this->embeddingSettings(), $http)->embedDocuments(['x']);
    }

    public function testMissingKeyIsAnAuthenticationError(): void
    {
        $this->expectException(AuthenticationException::class);
        $this->embeddingService($this->embeddingSettings(['bluebotApiKey' => '']))->embedDocuments(['x']);
    }

    public function testSearchNeedsSeparateKeys(): void
    {
        $box = $this->secretBox();

        $this->assertTrue($this->embeddingSettings()->canSearch());
        $this->assertFalse($this->embeddingSettings(['bluebotSearchApiKey' => ''])->canSearch());
        $this->assertFalse($this->embeddingSettings(['bluebotSearchApiKey' => $box->encrypt('sk_live_indexing')])->canSearch());
        $this->assertFalse($this->embeddingSettings(['embeddingsBlocked' => 'auth'])->canSearch());
        $this->assertTrue($this->embeddingSettings(['embeddingsBlocked' => 'credit'])->canSearch(), '402 fails fast at query time');
        $this->assertFalse($this->embeddingSettings(['embeddingsEnabled' => ''])->canIndex());
    }

    public function testQueryVectorIsCachedByHash(): void
    {
        $cache = new ArrayAdapter();
        $service = $this->embeddingService($this->embeddingSettings(), queryCache: $cache);

        $first = $service->embedQuery('  Karten   für Kinder ');
        $second = ($this->embeddingService($this->embeddingSettings(), queryCache: $cache))->embedQuery('karten für kinder');

        $this->assertFalse($first['cached']);
        $this->assertTrue($second['cached']);
        $this->assertCount(1, $this->bluebotRequests);
        $this->assertEqualsWithDelta($first['vector'], $second['vector'], 1e-6);

        foreach (array_keys($cache->getValues()) as $key) {
            $this->assertStringNotContainsStringIgnoringCase('kinder', $key, 'no plain text query in the cache');
        }
    }

    public function testQueryErrorsFallBackAndAreLoggedOnce(): void
    {
        $logger = new class extends AbstractLogger {
            public array $records = [];

            public function log($level, \Stringable|string $message, array $context = []): void
            {
                $this->records[] = (string) $message;
            }
        };
        $http = $this->bluebotHttp(static fn (): MockResponse => new MockResponse('{"error":{"message":"Insufficient credit.","code":"insufficient_quota"}}', ['http_code' => 402]));
        $service = $this->embeddingService($this->embeddingSettings(), $http, queryCache: new ArrayAdapter(), logger: $logger);

        $this->assertNull($service->embedQuery('a'));
        $this->assertNull($service->embedQuery('b'));
        $this->assertCount(1, $logger->records);
        $this->assertStringContainsString('BM25', $logger->records[0]);
    }

    public function testTimeoutFallsBack(): void
    {
        $http = $this->bluebotHttp(static fn (): MockResponse => new MockResponse('', ['error' => 'Idle timeout reached']));

        $this->assertNull(($this->embeddingService($this->embeddingSettings(), $http))->embedQuery('x'));
    }

    public function testHookAdjustsTheQueryText(): void
    {
        $GLOBALS['TL_HOOKS']['psEmbeddingQuery'][] = static fn (string $text, string $original): string => $text.' Theater';

        ($this->embeddingService($this->embeddingSettings()))->embedQuery('Karten');

        $this->assertSame(['Karten Theater'], $this->bluebotRequests[0]['body']['input']);
    }

    public function testVectorPackingRoundTrip(): void
    {
        $vector = [0.125, -1.5, 3.0e-7, 0.333333];
        $packed = VectorMath::pack($vector);

        $this->assertSame(16, \strlen($packed), 'float32');
        $this->assertEqualsWithDelta($vector, VectorMath::unpack($packed), 1e-7);
        $this->assertSame([0.1234568, -1.0], VectorMath::round([0.123456789, -1.0]));
    }

    public function testTruncateRenormalizes(): void
    {
        $this->assertEqualsWithDelta([0.6, 0.8], VectorMath::truncate([3.0, 4.0, 12.0], 2), 1e-12);
        $this->assertSame([0.0, 0.0], VectorMath::normalize([0.0, 0.0]));
    }

    public function testSecretBoxEncryptsAndKeepsPlainValuesReadable(): void
    {
        $box = $this->secretBox();
        $encrypted = $box->encrypt('sk_live_abc');

        $this->assertStringStartsWith('enc:v1:', $encrypted);
        $this->assertStringNotContainsString('sk_live_abc', $encrypted);
        $this->assertNotSame($encrypted, $box->encrypt('sk_live_abc'), 'random nonce');
        $this->assertSame('sk_live_abc', $box->decrypt($encrypted));
        $this->assertSame('sk_live_plain', $box->decrypt('sk_live_plain'));
        $this->assertNull((new \Alnv\ProSearchIndexerContaoAdapterBundle\Security\SecretBox('other-secret'))->decrypt($encrypted));
    }

    public function testDocumentEmbeddingThrowsOnInsufficientCredit(): void
    {
        $http = $this->bluebotHttp([new MockResponse('{"error":{"message":"no credit"}}', ['http_code' => 402])]);

        $this->expectException(InsufficientCreditException::class);
        $this->embeddingService($this->embeddingSettings(), $http)->embedDocuments(['x']);
    }
}
