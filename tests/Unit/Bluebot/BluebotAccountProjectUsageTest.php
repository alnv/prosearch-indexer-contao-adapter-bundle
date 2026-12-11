<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Bluebot;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotAccount;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\WalletService;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingBlocker;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingCache;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingPricing;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingRecovery;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Embedding\EmbeddingTestTrait;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * One account, several projects: each project only sees the usage of its own (current and former) keys.
 */
final class BluebotAccountProjectUsageTest extends TestCase
{
    use EmbeddingTestTrait;

    public function testUsageIsFilteredByTheKeysOfThisProject(): void
    {
        $credentials = ['bluebotApiKeyId' => 'key_idx2', 'bluebotSearchApiKeyId' => 'key_search', 'bluebotKeyHistory' => json_encode(['indexing' => ['key_idx1'], 'search' => [], 'chat' => []])];
        $stored = [];
        $account = $this->account($credentials, static function (string $method, string $url): MockResponse {
            parse_str((string)parse_url($url, PHP_URL_QUERY), $query);
            $data = match ($query['group_by'] ?? '') {
                'api_key' => ['data' => [
                    ['api_key' => 'key_idx1', 'requests' => 2, 'total_tokens' => 100, 'cost' => 0.01],
                    ['api_key' => 'key_idx2', 'requests' => 3, 'total_tokens' => 300, 'cost' => 0.03],
                    ['api_key' => 'key_search', 'requests' => 5, 'total_tokens' => 50, 'cost' => 0.005],
                ]],
                default => ['data' => [['day' => (new \DateTimeImmutable('today', new \DateTimeZone('UTC')))->format('Y-m-d'), 'requests' => 10, 'total_tokens' => 450, 'cost' => 0.045]]],
            };

            return new MockResponse(json_encode($data, JSON_THROW_ON_ERROR));
        }, $stored);

        $usage = $account->usage('7d');

        foreach ($this->bluebotRequests as $request) {
            parse_str((string)parse_url($request['url'], PHP_URL_QUERY), $query);
            self::assertSame('key_idx1,key_idx2,key_search', $query['api_key_id'] ?? null, 'every usage query is limited to the project keys');
        }

        self::assertSame('project', $usage['scope']);
        self::assertSame(10, $usage['totals']['requests']);
        self::assertSame(5, $usage['split']['indexing']['requests'], 'former and current indexing key');
        self::assertSame(5, $usage['split']['search']['requests']);
        self::assertNull($usage['split']['other']);
        self::assertSame(['indexing' => ['key_idx1', 'key_idx2'], 'search' => ['key_search'], 'chat' => []], json_decode($stored['bluebotKeyHistory'], true), 'new key ids are added to the history');
    }

    public function testWithoutKnownKeysTheAccountUsageIsShown(): void
    {
        $stored = [];
        $account = $this->account([], static fn(): MockResponse => new MockResponse('{"data":[]}'), $stored);

        $usage = $account->usage('30d');

        self::assertSame('account', $usage['scope']);
        self::assertFalse($usage['split_available']);
        self::assertStringNotContainsString('api_key_id', implode(' ', array_column($this->bluebotRequests, 'url')));
    }

    public function testKeyHistoryIsMergedWithoutDuplicates(): void
    {
        $history = BluebotAccount::decodeKeyHistory('{"indexing":["a","a",""],"search":"broken","chat":[5]}');

        self::assertSame(['indexing' => ['a'], 'search' => [], 'chat' => ['5']], $history);
        self::assertSame(['indexing' => ['a', 'b'], 'search' => ['s'], 'chat' => ['5']], BluebotAccount::mergeKeyHistory($history, ['indexing' => 'b', 'search' => 's', 'chat' => '5']));
        self::assertSame(['indexing' => [], 'search' => [], 'chat' => []], BluebotAccount::decodeKeyHistory(null));
    }

    /**
     * @param array<string, string> $stored receives the columns written to tl_search_credentials
     */
    private function account(array $credentials, callable $http, array &$stored): BluebotAccount
    {
        $settings = $this->embeddingSettings($credentials);
        $client = new BluebotClient($this->bluebotHttp($http));
        $licence = $this->createStub(LicenseProvider::class);
        $licence->method('getCredentials')->willReturnCallback(static fn(): array => ['id' => 1, 'type' => 'licence'] + $stored + $credentials);
        $db = $this->createStub(Connection::class);
        $db->method('update')->willReturnCallback(static function (string $table, array $data) use (&$stored): int {
            $stored = array_replace($stored, array_diff_key($data, ['tstamp' => true]));

            return 1;
        });

        return new BluebotAccount($settings, $this->bluebotFor($settings), $client, new WalletService($client), new EmbeddingCache($db), new EmbeddingPricing($client, $settings, $this->bluebotFor($settings)), $this->createStub(EmbeddingRecovery::class), $this->createStub(EmbeddingBlocker::class), $this->createStub(IndicesRepository::class), $licence, $this->secretBox(), $db);
    }
}
