<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Integration\Indexing;

use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingBlocker;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingCache;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\VectorMath;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Credentials;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\Queue\DocumentPayloadBuilder;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\Queue\IndexQueue;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\Queue\IndexSynchronizer;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\EngineCapabilities;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\ProxyClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Search\DocumentFactory;
use Alnv\ProSearchIndexerContaoAdapterBundle\Search\IndexingService;
use Alnv\ProSearchIndexerContaoAdapterBundle\Search\IndexNameResolver;
use Alnv\ProSearchIndexerContaoAdapterBundle\Search\MappingFactory;
use Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Embedding\EmbeddingTestTrait;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * Queue processing with embeddings: vectors in the bulk request, embedding cache, 402 → documents
 * without vectors + "pending", catching up after a top-up. Simulated proxy and bluebot, real database.
 */
final class IndexSynchronizerEmbeddingTest extends IndicesTestCase
{
    use EmbeddingTestTrait;

    private const INDEX = 'contao_search_sig_1';

    /**
     * @var list<array{method: string, path: string, body: mixed}>
     */
    private array $requests = [];

    /**
     * @var list<MockResponse|null> answers of bluebot (null: embeddings)
     */
    private array $bluebot = [];

    private bool $bluebotNoCredit = false;

    protected function setUp(): void
    {
        parent::setUp();
        $this->migrate();
        $this->connection->executeStatement("CREATE TABLE tl_ps_embedding (id INT UNSIGNED AUTO_INCREMENT NOT NULL, tstamp INT UNSIGNED DEFAULT 0 NOT NULL, hash CHAR(64) DEFAULT '' NOT NULL, model VARCHAR(64) DEFAULT '' NOT NULL, dimensions SMALLINT UNSIGNED DEFAULT 0 NOT NULL, vector BLOB DEFAULT NULL, token_count INT UNSIGNED DEFAULT 0 NOT NULL, last_used INT UNSIGNED DEFAULT 0 NOT NULL, UNIQUE INDEX hash_model_dimensions (hash, model, dimensions), INDEX last_used (last_used), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB");
        $this->connection->executeStatement("CREATE TABLE tl_search_credentials (id INT UNSIGNED AUTO_INCREMENT NOT NULL, tstamp INT UNSIGNED DEFAULT 0 NOT NULL, embeddingsBlocked VARCHAR(16) DEFAULT '' NOT NULL, embeddingsBlockedAt INT UNSIGNED DEFAULT 0 NOT NULL, embeddingsBlockedMessage VARCHAR(255) DEFAULT '' NOT NULL, PRIMARY KEY (id))");
        $this->connection->insert('tl_search_credentials', ['id' => 1]);
    }

    public function testChunksAreTransferredWithVectorsAndTheIndexGetsAVectorField(): void
    {
        $id = $this->repository->save($this->document(text: $this->words(700)))->id;

        $report = $this->synchronizer()->run();

        $create = $this->request('PUT', '/api/v1/indices/'.self::INDEX);
        $this->assertSame(['knn' => true], $create['body']['settings']['index']);
        $this->assertSame(32, $create['body']['mappings']['properties']['chunks']['properties']['embedding']['dimension']);

        $chunks = $this->request('POST', '/_bulk')['body']['operations'][0]['document']['chunks'];
        $this->assertCount(2, $chunks);
        $this->assertCount(32, $chunks[0]['embedding']);
        $this->assertArrayNotHasKey('hash', $chunks[0]);

        $this->assertSame(2, $report->embeddingsRequested);
        $this->assertSame(0, $report->embeddingsFromCache);
        $this->assertSame(20, $report->embeddingTokens);
        $this->assertSame('done', $this->row($id)['embedding_status']);

        // stored as packed float32
        $stored = $this->connection->fetchAssociative('SELECT * FROM tl_ps_embedding LIMIT 1');
        $this->assertSame(128, \strlen($stored['vector']));
        $this->assertSame('Qwen3-Embedding-8B', $stored['model']);
        $this->assertSame(32, \count(VectorMath::unpack($stored['vector'])));
    }

    public function testUnchangedChunksAreNeverPaidAgain(): void
    {
        $text = $this->words(700);
        $this->repository->save($this->document(text: $text));
        $this->synchronizer()->run();

        // same texts on another page and a rebuild of the first one
        $this->repository->save($this->document('https://x.test/copy', $text));
        $requestsBefore = \count(array_filter($this->requests, static fn (array $r): bool => str_contains($r['path'], 'v1/embeddings')));
        $report = $this->synchronizer()->run();

        $this->assertSame(0, $report->embeddingsRequested);
        $this->assertSame(2, $report->embeddingsFromCache);
        $this->assertSame($requestsBefore, \count(array_filter($this->requests, static fn (array $r): bool => str_contains($r['path'], 'v1/embeddings'))));
        $this->assertCount(32, $this->request('POST', '/_bulk')['body']['operations'][0]['document']['chunks'][0]['embedding']);
    }

    public function testBatchesOfAtMost25Texts(): void
    {
        $this->repository->save($this->document(text: $this->words(600 * 30)));

        $this->synchronizer()->run();

        $embeddingRequests = array_values(array_filter($this->requests, static fn (array $r): bool => str_contains($r['path'], 'v1/embeddings')));
        $this->assertGreaterThanOrEqual(2, \count($embeddingRequests));

        foreach ($embeddingRequests as $request) {
            $this->assertLessThanOrEqual(25, \count($request['body']['input']));
        }
    }

    public function testNoCreditTransfersWithoutVectorsAndMarksPending(): void
    {
        $this->bluebotNoCredit = true;
        $first = $this->repository->save($this->document(text: $this->words(700)))->id;
        $second = $this->repository->save($this->document('https://x.test/b', 'Familienvorstellung am Sonntag'))->id;

        $report = $this->synchronizer()->run();

        $operations = $this->request('POST', '/_bulk')['body']['operations'];
        $this->assertCount(2, $operations, 'BM25 keeps working');
        $this->assertArrayNotHasKey('embedding', $operations[0]['document']['chunks'][0]);
        $this->assertSame(2, $report->indexed);
        $this->assertSame('pending', $this->row($first)['embedding_status']);
        $this->assertSame('pending', $this->row($second)['embedding_status']);
        $this->assertSame('credit', $this->connection->fetchOne('SELECT embeddingsBlocked FROM tl_search_credentials'));
        $this->assertCount(1, array_filter($this->requests, static fn (array $r): bool => str_contains($r['path'], 'v1/embeddings')), 'one failing request, not one per batch');
        $this->assertNotEmpty($report->warnings);
    }

    public function testPendingDocumentsAreCaughtUpAfterATopUp(): void
    {
        $this->bluebotNoCredit = true;
        $id = $this->repository->save($this->document(text: $this->words(700)))->id;
        $this->synchronizer()->run();
        $this->assertSame([$id], $this->repository->findPendingEmbeddings());

        // top-up: credit is available again, the recovery queues the pending documents
        $this->bluebotNoCredit = false;
        $this->repository->requeue($this->repository->findPendingEmbeddings());
        $this->synchronizer()->run();

        $this->assertSame('done', $this->row($id)['embedding_status']);
        $this->assertCount(32, $this->request('POST', '/_bulk')['body']['operations'][0]['document']['chunks'][0]['embedding']);
        $this->assertSame([], $this->repository->findPendingEmbeddings());
    }

    public function testDocumentsTransferredBeforeTheKeyExistedAreFoundForTheCatchUp(): void
    {
        $first = $this->repository->save($this->document(text: $this->words(700)))->id;
        $this->synchronizer()->run();
        $this->assertSame('done', $this->row($first)['embedding_status']);

        // transferred again without vectors (semantic search off / no key): "done" no longer applies
        $this->repository->requeue([$first]);
        $this->synchronizer(['embeddingsEnabled' => ''])->run();
        $this->assertSame('', $this->row($first)['embedding_status']);
        $this->assertSame([$first], $this->repository->findDocumentsWithoutVectors());
        $this->assertSame([], $this->repository->findPendingEmbeddings(), 'the minutely recovery does not touch them');

        // key stored: the catch-up queues the document, the queue transfers it with (cached) vectors
        $this->repository->requeue($this->repository->findDocumentsWithoutVectors());
        $this->synchronizer()->run();

        $this->assertSame('done', $this->row($first)['embedding_status']);
        $this->assertArrayHasKey('embedding', $this->request('POST', '/_bulk')['body']['operations'][0]['document']['chunks'][0]);
        $this->assertSame([], $this->repository->findDocumentsWithoutVectors());
    }

    public function testWithoutEmbeddingConfigurationNothingChanges(): void
    {
        $id = $this->repository->save($this->document(text: $this->words(700)))->id;

        $this->synchronizer(['embeddingsEnabled' => ''])->run();

        $this->assertArrayNotHasKey('embedding', $this->request('PUT', '/api/v1/indices/'.self::INDEX)['body']['mappings']['properties']['chunks']['properties']);
        $this->assertArrayNotHasKey('embedding', $this->request('POST', '/_bulk')['body']['operations'][0]['document']['chunks'][0]);
        $this->assertSame('', $this->row($id)['embedding_status']);
        $this->assertSame([], array_filter($this->requests, static fn (array $r): bool => str_contains($r['path'], 'v1/embeddings')));
    }

    public function testOrphanedCacheEntriesAreRemoved(): void
    {
        $cache = new EmbeddingCache($this->connection);
        $cache->store([str_repeat('a', 64) => ['vector' => [0.1, 0.2], 'tokens' => 3]], 'm', 2);
        $this->connection->executeStatement('UPDATE tl_ps_embedding SET last_used=?', [time() - 40 * 86400]);

        $this->assertSame(0, $cache->deleteOrphans(60));
        $this->assertSame(1, $cache->deleteOrphans(30));
        $this->assertSame([], $cache->fetch([str_repeat('a', 64)], 'm', 2));
    }

    private function synchronizer(array $credentials = []): IndexSynchronizer
    {
        $licenseProvider = new LicenseProvider(new class extends Credentials {
            public function getCredentials(): array|bool
            {
                return ['id' => 1, 'type' => 'licence', 'signature' => 'sig', 'key' => 'LIC', 'keys' => '', 'authToken' => '', 'singleDocument' => ''];
            }
        });
        $http = new MockHttpClient($this->respond(...));
        $proxy = new ProxyClient($http, 'https://proxy.test');
        $indexNames = new IndexNameResolver($licenseProvider);
        $indexing = new IndexingService($proxy, $licenseProvider, $indexNames, new MappingFactory(), new DocumentFactory());
        $settings = $this->embeddingSettings($credentials);

        return new IndexSynchronizer(
            new IndexQueue($this->connection, 300, 3, 60, 3600),
            $this->repository,
            new DocumentPayloadBuilder(),
            $proxy,
            $licenseProvider,
            $indexNames,
            $indexing,
            new EngineCapabilities($proxy, $licenseProvider, $this->connection),
            null,
            50,
            8 * 1024 * 1024,
            60,
            static fn (array $row): array => ['analyzer' => 'german', 'language' => $row['language']],
            $this->embeddingService($settings, $http, chunkCache: new EmbeddingCache($this->connection)),
            $settings,
            new EmbeddingBlocker($this->connection, $licenseProvider, $settings),
        );
    }

    private function respond(string $method, string $url, array $options): MockResponse
    {
        $path = (string) parse_url($url, PHP_URL_PATH);
        $body = isset($options['body']) ? json_decode((string) $options['body'], true) : null;
        $this->requests[] = ['method' => $method, 'path' => $path, 'body' => $body];

        if (str_ends_with($path, '/v1/embeddings')) {
            return $this->bluebotNoCredit
                ? new MockResponse('{"error":{"message":"Insufficient credit.","code":"insufficient_quota"}}', ['http_code' => 402])
                : $this->embeddingResponse($options);
        }

        if (str_ends_with($path, '/api/v1/engine')) {
            return new MockResponse('{"product":"opensearch","version":"3.8.0","reachable":true,"supports":{"nested":true,"chunks":true,"vectors":true,"hybrid":true}}');
        }

        if ('PUT' === $method && preg_match('#/api/v1/indices/[^/]+$#', $path)) {
            return new MockResponse('{"created":true}');
        }

        if (str_ends_with($path, '/mapping')) {
            return new MockResponse('GET' === $method ? '{"mappings":{}}' : '{"acknowledged":true}');
        }

        if (str_ends_with($path, '/_bulk')) {
            $items = array_map(static fn (array $o): array => ['action' => $o['action'], 'id' => $o['id'], 'status' => 201, 'result' => 'created'], $body['operations']);

            return new MockResponse(json_encode(['errors' => false, 'items' => $items]));
        }

        return new MockResponse('{}');
    }

    private function request(string $method, string $pathPart): array
    {
        foreach (array_reverse($this->requests) as $request) {
            if ($method === $request['method'] && str_contains($request['path'], $pathPart)) {
                return $request;
            }
        }

        $this->fail(\sprintf('No %s request to %s.', $method, $pathPart));
    }
}
