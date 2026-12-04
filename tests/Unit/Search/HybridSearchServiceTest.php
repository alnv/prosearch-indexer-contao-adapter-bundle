<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Search;

use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\IndexVectorInspector;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\Queue\DocumentPayloadBuilder;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\ProxyClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Search\MappingFactory;
use Alnv\ProSearchIndexerContaoAdapterBundle\Search\SearchService;
use Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Embedding\EmbeddingTestTrait;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * Hybrid search in the bundle: query vector in the proxy request, fallbacks, query cache, no
 * embedding for autocomplete; vector field in the mapping and vectors in the document payload.
 */
final class HybridSearchServiceTest extends TestCase
{
    use EmbeddingTestTrait;

    private const INDEX = 'contao_search_a';

    /**
     * @var list<array{url: string, body: mixed}>
     */
    private array $proxyRequests = [];

    private array $profileParams = ['analyzer', 'fuzzy', 'autocomplete_field', 'synonyms', 'vector', 'hybrid'];

    private ?array $vectorField = ['type' => 'knn_vector', 'dimension' => 32];

    private array $searchResult = ['hits' => [], 'total' => 0, 'step' => 0, 'steps' => 3, 'hybrid' => ['active' => true, 'fallback' => null]];

    public function testSearchSendsTheQueryVector(): void
    {
        $service = $this->service();
        $service->search(['query' => 'Karten für Kinder'], [], self::INDEX);

        $request = $this->searchRequest();
        $this->assertCount(32, $request['params']['vector']);
        $this->assertSame(['weight' => 0.7, 'k' => 50], $request['params']['hybrid']);
        $this->assertSame(SearchService::SEARCH_HYBRID, $service->getSearchMode());
        $this->assertSame('Bearer sk_live_search', $this->bluebotRequests[0]['auth']);
    }

    public function testMinScoreAndWeightFromTheCredentials(): void
    {
        $this->service(['hybridVectorWeight' => '0,6', 'hybridMinScore' => '0.2'])->search(['query' => 'x'], [], self::INDEX);

        $this->assertSame(['weight' => 0.6, 'k' => 50, 'min_score' => 0.2], $this->searchRequest()['params']['hybrid']);
    }

    public function testModuleValuesWinOverTheCredentials(): void
    {
        $this->service(['hybridVectorWeight' => '0.6', 'hybridMinScore' => '0.2'])->search(['query' => 'x'], ['semantic' => true, 'vectorWeight' => '0.5', 'minScore' => ''], self::INDEX);

        // empty module value: the former value of the credentials stays the fallback
        $this->assertSame(['weight' => 0.5, 'k' => 50, 'min_score' => 0.2], $this->searchRequest()['params']['hybrid']);
    }

    public function testModuleWithoutSemanticSearchSearchesBm25Only(): void
    {
        $service = $this->service();
        $service->search(['query' => 'x'], ['semantic' => false], self::INDEX);

        $this->assertArrayNotHasKey('vector', $this->searchRequest()['params']);
        $this->assertSame(SearchService::SEARCH_BM25, $service->getSearchMode());
        $this->assertSame([], $this->bluebotRequests);
    }

    public function testRepeatedQueriesUseTheCache(): void
    {
        $cache = new ArrayAdapter();
        $this->service(cache: $cache)->search(['query' => 'Faust'], [], self::INDEX);
        $service = $this->service(cache: $cache);
        $service->search(['query' => 'faust'], [], self::INDEX);

        $this->assertCount(1, $this->bluebotRequests);
        $this->assertSame(SearchService::SEARCH_HYBRID_CACHED, $service->getSearchMode());
    }

    public function testNoCreditFallsBackToBm25(): void
    {
        $service = $this->service(http: $this->bluebotHttp(static fn (): MockResponse => new MockResponse('{"error":{"message":"no credit"}}', ['http_code' => 402])));
        $result = $service->search(['query' => 'x'], [], self::INDEX);

        $this->assertArrayNotHasKey('vector', $this->searchRequest()['params'] ?? []);
        $this->assertSame(SearchService::SEARCH_FALLBACK, $service->getSearchMode());
        $this->assertArrayNotHasKey('error', $result);
    }

    public function testRateLimitAndTimeoutFallBack(): void
    {
        foreach ([new MockResponse('{}', ['http_code' => 429, 'response_headers' => ['Retry-After' => '5']]), new MockResponse('', ['error' => 'Idle timeout reached']), new MockResponse('{}', ['http_code' => 503])] as $response) {
            $service = $this->service(http: $this->bluebotHttp(static fn (): MockResponse => $response));
            $service->search(['query' => 'x'], [], self::INDEX);

            $this->assertSame(SearchService::SEARCH_FALLBACK, $service->getSearchMode());
        }
    }

    public function testProxyWithoutHybridProfileIsPureBm25(): void
    {
        $this->profileParams = ['analyzer', 'fuzzy', 'autocomplete_field', 'synonyms'];
        $service = $this->service();
        $service->search(['query' => 'x'], [], self::INDEX);

        $this->assertSame([], $this->bluebotRequests, 'nothing is paid without hybrid support');
        $this->assertSame(SearchService::SEARCH_BM25, $service->getSearchMode());
    }

    public function testIndexWithoutMatchingVectorFieldIsPureBm25(): void
    {
        $this->vectorField = ['type' => 'knn_vector', 'dimension' => 1024];
        $this->service()->search(['query' => 'x'], [], self::INDEX);

        $this->assertSame([], $this->bluebotRequests);
        $this->assertArrayNotHasKey('vector', $this->searchRequest()['params'] ?? []);
    }

    public function testDisabledEmbeddingsArePureBm25(): void
    {
        $this->service(['embeddingsEnabled' => ''])->search(['query' => 'x'], [], self::INDEX);

        $this->assertSame([], $this->bluebotRequests);
    }

    public function testAutocompleteNeverEmbeds(): void
    {
        $this->service()->autocomplete(['query' => 'kar'], [], self::INDEX);

        $this->assertSame([], $this->bluebotRequests);
    }

    public function testBm25CursorStaysBm25AndHybridCursorStaysHybrid(): void
    {
        $this->service()->search(['query' => 'x'], ['search_after' => '3.5,https://x.test'], self::INDEX);
        $this->assertSame([], $this->bluebotRequests);

        $this->service()->search(['query' => 'x'], ['search_after' => 'hybrid,20'], self::INDEX);
        $this->assertSame(['hybrid', '20'], $this->searchRequest()['search_after']);
        $this->assertArrayHasKey('vector', $this->searchRequest()['params']);
    }

    public function testProxyFallbackIsReportedAndBestChunkIsMapped(): void
    {
        $this->searchResult = ['hits' => [['id' => '1', 'score' => 0.9, 'source' => ['id' => '1'], 'highlight' => [], 'sort' => ['hybrid', 1], 'chunk' => ['text' => 'Familienvorstellung', 'position' => 2, 'score' => 0.8]]], 'hybrid' => ['active' => false, 'fallback' => 'no_vector_field']];

        $service = $this->service();
        $result = $service->search(['query' => 'x'], [], self::INDEX);

        $this->assertSame(SearchService::SEARCH_FALLBACK, $service->getSearchMode());
        $this->assertSame(['text' => 'Familienvorstellung', 'position' => 2, 'score' => 0.8], $result['hits'][0]['chunk']);
    }

    public function testMappingWithVectorField(): void
    {
        $params = (new MappingFactory())->create(self::INDEX, ['analyzer' => 'german'], null, true, true, ['model' => 'Qwen3-Embedding-8B', 'dimensions' => 1024]);

        $this->assertSame(['knn' => true], $params['body']['settings']['index']);
        $this->assertSame([
            'type' => 'knn_vector', 'dimension' => 1024, 'space_type' => 'cosinesimil',
            'method' => ['name' => 'hnsw', 'engine' => 'faiss', 'parameters' => ['m' => 16, 'ef_construction' => 128]],
        ], $params['body']['mappings']['properties']['chunks']['properties']['embedding']);
        $this->assertSame('Qwen3-Embedding-8B', $params['body']['mappings']['_meta']['prosearch']['embedding']['model']);
        $this->assertSame(1024, $params['body']['mappings']['_meta']['prosearch']['embedding']['dimensions']);
    }

    public function testMappingWithoutEmbeddingConfigurationHasNoVectorField(): void
    {
        $params = (new MappingFactory())->create(self::INDEX, [], null, true, true);

        $this->assertArrayNotHasKey('embedding', $params['body']['mappings']['properties']['chunks']['properties']);
        $this->assertArrayNotHasKey('embedding', $params['body']['mappings']['_meta']['prosearch'] ?? []);
    }

    public function testPayloadCarriesRoundedVectorsByTextHash(): void
    {
        $chunks = [
            ['text' => 'a', 'position' => 0, 'token_count' => 1, 'hash' => str_repeat('a', 64)],
            ['text' => 'b', 'position' => 1, 'token_count' => 1, 'hash' => str_repeat('b', 64)],
        ];

        $document = (new DocumentPayloadBuilder())->build(['id' => 5, 'title' => 't'], $chunks, [str_repeat('a', 64) => [0.123456789, 1.0]]);

        $this->assertSame([0.1234568, 1.0], $document['chunks'][0]['embedding']);
        $this->assertArrayNotHasKey('embedding', $document['chunks'][1], 'missing vector: chunk without embedding (pending)');
        $this->assertArrayNotHasKey('hash', $document['chunks'][0]);
        $this->assertArrayNotHasKey('embedding', (new DocumentPayloadBuilder())->build(['id' => 5], $chunks)['chunks'][0]);
    }

    public function testVectorInspectorDetectsMismatches(): void
    {
        $mapping = ['mappings' => ['properties' => ['chunks' => ['properties' => ['embedding' => ['type' => 'knn_vector', 'dimension' => 1024]]]], '_meta' => ['prosearch' => ['embedding' => ['model' => 'Qwen3-Embedding-8B', 'dimensions' => 1024]]]]];

        $this->assertSame(IndexVectorInspector::STATE_READY, IndexVectorInspector::evaluate($mapping, 'Qwen3-Embedding-8B', 1024)['state']);
        $this->assertSame(IndexVectorInspector::STATE_MISMATCH, IndexVectorInspector::evaluate($mapping, 'Qwen3-Embedding-8B', 512)['state']);
        $this->assertSame(IndexVectorInspector::STATE_MISMATCH, IndexVectorInspector::evaluate($mapping, 'other-model', 1024)['state']);
        $this->assertSame(IndexVectorInspector::STATE_MISSING, IndexVectorInspector::evaluate(['properties' => []], 'Qwen3-Embedding-8B', 1024)['state']);
    }

    private function searchRequest(): array
    {
        foreach (array_reverse($this->proxyRequests) as $request) {
            if (str_ends_with($request['url'], '/search')) {
                return $request['body'];
            }
        }

        $this->fail('No search request.');
    }

    private function service(array $credentials = [], ?ArrayAdapter $cache = null, ?MockHttpClient $http = null): SearchService
    {
        $settings = $this->embeddingSettings($credentials);
        $licenseProvider = new class extends LicenseProvider {
            public function getLicenseIdentifier(?string $domain = null): string
            {
                return 'LICENSE';
            }
        };
        $proxy = new ProxyClient(new MockHttpClient(function (string $method, string $url, array $options): MockResponse {
            $this->proxyRequests[] = ['url' => $url, 'body' => isset($options['body']) ? json_decode((string) $options['body'], true) : null];

            if (str_ends_with($url, '/api/v1/search/capabilities')) {
                return new MockResponse(json_encode(['profiles' => ['prosearch_default'], 'profile_params' => ['prosearch_default' => $this->profileParams]]));
            }

            if (str_ends_with($url, '/mapping')) {
                return new MockResponse(json_encode(['mappings' => ['properties' => ['chunks' => ['type' => 'nested', 'properties' => array_filter(['text' => ['type' => 'text'], 'embedding' => $this->vectorField])]]]]));
            }

            if (str_ends_with($url, '/autocomplete')) {
                return new MockResponse('{"items":[],"suggestions":{"autocomplete":[],"did_you_mean":[]}}');
            }

            return new MockResponse(json_encode($this->searchResult));
        }), 'https://proxy.example');

        return new SearchService($proxy, $licenseProvider, 'prosearch_default', new ArrayAdapter(), $this->embeddingService($settings, $http, queryCache: $cache), $settings, new IndexVectorInspector($proxy, $settings));
    }
}
