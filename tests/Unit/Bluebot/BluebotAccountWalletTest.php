<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Bluebot;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotAccount;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingBlocker;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingCache;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingPricing;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingRecovery;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\PackageRecommender;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Embedding\EmbeddingTestTrait;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\WalletService;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\Response\MockResponse;

final class BluebotAccountWalletTest extends TestCase
{
    use EmbeddingTestTrait;

    public static function catalogs(): iterable
    {
        yield 'new wallet preferred' => [['text', 'embedding', 'prosearch'], 'prosearch_10'];
        yield 'old server still supported' => [['text', 'embedding'], 'embedding_10'];
    }

    #[DataProvider('catalogs')]
    public function testOverviewSelectsTheWalletPackages(array $wallets, string $expected): void
    {
        $settings = $this->embeddingSettings();
        $db = $this->createStub(Connection::class);
        $client = new BluebotClient($this->bluebotHttp(static function (string $method, string $url) use ($wallets): MockResponse {
            $data = match (parse_url($url, PHP_URL_PATH)) {
                '/api/v1/topup-packages' => ['data' => array_map(static fn (string $wallet): array => ['id' => $wallet.'_10', 'wallet' => $wallet, 'amount' => '10.00'], $wallets)],
                default => [],
            };

            return new MockResponse(json_encode($data, JSON_THROW_ON_ERROR));
        }));
        $account = new BluebotAccount($settings, $this->bluebotFor($settings), $client, new WalletService($client), new EmbeddingCache($db), new EmbeddingPricing($client, $settings, $this->bluebotFor($settings)), new PackageRecommender(), $this->createStub(EmbeddingRecovery::class), $this->createStub(EmbeddingBlocker::class), $this->createStub(IndicesRepository::class), $this->createStub(LicenseProvider::class), $this->secretBox(), $db);

        self::assertSame([$expected], array_column($account->overview()['packages'], 'id'));
    }

    public function testCompletedTopupClearsCreditBlockAndKeepsCatchUpInEmbeddingResponse(): void
    {
        $settings = $this->embeddingSettings(['embeddingsBlocked' => EmbeddingSettings::BLOCKED_CREDIT]);
        $db = $this->createStub(Connection::class);
        $client = new BluebotClient($this->bluebotHttp([
            new MockResponse('{"status":"pending"}'),
            new MockResponse('{"status":"completed"}'),
        ]));
        $recovery = $this->createMock(EmbeddingRecovery::class);
        $catchUp = ['checked' => true, 'resumed' => false, 'requeued' => 3, 'message' => ''];
        $recovery->expects(self::once())->method('run')->with(true)->willReturn($catchUp);
        $blocker = $this->createMock(EmbeddingBlocker::class);
        $blocker->expects(self::once())->method('clear');
        $account = new BluebotAccount($settings, $this->bluebotFor($settings), $client, new WalletService($client), new EmbeddingCache($db), new EmbeddingPricing($client, $settings, $this->bluebotFor($settings)), new PackageRecommender(), $recovery, $blocker, $this->createStub(IndicesRepository::class), $this->createStub(LicenseProvider::class), $this->secretBox(), $db);

        self::assertSame(['status' => 'pending'], $account->topupStatus('topup'));
        self::assertSame(['status' => 'completed', 'catch_up' => $catchUp], $account->topupStatus('topup'));
        self::assertSame(['GET', 'GET'], array_column($this->bluebotRequests, 'method'));
    }

    public function testRecoveredKeyOfAnExistingAccountIsStoredLikeAfterRegistration(): void
    {
        $settings = $this->embeddingSettings();
        $box = $this->secretBox();
        $client = new BluebotClient($this->bluebotHttp([
            new MockResponse('{"api_key":{"id":"key_recovered","key":"sk_live_recovered"}}', ['http_code' => 201]),
            new MockResponse('{"id":"key_search","key":"sk_live_new_search"}', ['http_code' => 201]),
        ]));
        $stored = [];
        $db = $this->createMock(Connection::class);
        $db->method('update')->willReturnCallback(static function (string $table, array $data, array $criteria) use (&$stored): int {
            self::assertSame('tl_search_credentials', $table);
            self::assertSame(['id' => 1], $criteria);
            $stored[] = $data;

            return 1;
        });
        $licence = $this->createStub(LicenseProvider::class);
        $licence->method('getCredentials')->willReturn(['id' => 1, 'type' => 'licence']);
        $account = new BluebotAccount($settings, $this->bluebotFor($settings), $client, new WalletService($client), new EmbeddingCache($db), new EmbeddingPricing($client, $settings, $this->bluebotFor($settings)), new PackageRecommender(), $this->createStub(EmbeddingRecovery::class), $this->createStub(EmbeddingBlocker::class), $this->createStub(IndicesRepository::class), $licence, $box, $db);

        $result = $account->confirmRecover('test-recover-token', 'www.example.org');

        self::assertSame('', $result['message']);
        self::assertSame(['https://bluebot.test/api/v1/recover/confirm', 'https://bluebot.test/api/v1/keys'], array_column($this->bluebotRequests, 'url'));
        self::assertSame('', $this->bluebotRequests[0]['auth'], 'the recovery code is exchanged anonymously');
        self::assertSame(['token' => 'test-recover-token', 'name' => 'ProSearch (www.example.org)'], $this->bluebotRequests[0]['body']);
        self::assertSame('sk_live_recovered', $box->decrypt($stored[0]['bluebotApiKey']));
        self::assertSame('key_recovered', $stored[0]['bluebotApiKeyId']);
        self::assertSame('1', $stored[0]['embeddingsEnabled']);
        self::assertCount(2, $stored, 'the separate search key is stored afterwards');
    }
}
