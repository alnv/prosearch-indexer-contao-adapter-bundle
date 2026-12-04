<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Bluebot;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotConnection;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\WalletService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;

final class WalletServiceTest extends TestCase
{
    public function testOverviewFallsBackForLegacyWalletAndKeepsSectionErrors(): void
    {
        $http = new MockHttpClient([
            new JsonMockResponse(['code' => 'not_found'], ['http_code' => 404]),
            new JsonMockResponse(['available' => '4.00', 'lots' => [['original_amount' => '10.00', 'remaining_amount' => '4.00'], ['original_amount' => '5.00', 'remaining_amount' => '0.00']]]),
            new JsonMockResponse(['code' => 'insufficient_scope', 'detail' => 'Required scope "billing:read"'], ['http_code' => 403]),
            new JsonMockResponse(['data' => [['id' => 'legacy', 'wallet' => 'embedding'], ['id' => 'unrelated', 'wallet' => 'text']]]),
        ]);
        $wallet = new WalletService(new BluebotClient($http), new ArrayAdapter());
        $connection = new BluebotConnection('https://bluebot.test', 'key');

        $overview = $wallet->overview($connection);
        self::assertSame('4.00', $overview['wallet']['available']);
        self::assertSame(10.0, $overview['wallet']['threshold_base']);
        self::assertSame(['legacy'], array_column($overview['packages'], 'id'));
        self::assertSame([], $overview['notifications']);
        self::assertSame('insufficient_scope', $overview['errors']['notifications']['code']);
        self::assertSame(403, $overview['errors']['notifications']['status']);
        self::assertSame('billing:read', $overview['errors']['notifications']['scope']);
        self::assertSame($overview['wallet'], $wallet->balance($connection));
        self::assertSame(4, $http->getRequestsCount());
    }

    public function testLedgerUsesOnlyExplicitServiceAttribution(): void
    {
        $rows = [
            ['type' => 'debit', 'service' => 'embedding'],
            ['type' => 'debit', 'metadata' => ['service' => 'rerank']],
            ['type' => 'debit', 'reference' => 'embedding', 'metadata' => []],
            ['type' => 'credit', 'reference' => 'embedding_10'],
        ];
        $result = ['data' => $rows, 'next_cursor' => 'opaque+/='];
        $urls = [];
        $http = new MockHttpClient(static function (string $method, string $url) use (&$urls, $result): JsonMockResponse {
            $urls[] = $url;

            return str_contains($url, '/prosearch/')
                ? new JsonMockResponse([], ['http_code' => 404])
                : new JsonMockResponse($result);
        });
        $wallet = new WalletService(new BluebotClient($http), new ArrayAdapter());
        $connection = new BluebotConnection('https://bluebot.test', 'key');

        $ledger = $wallet->ledger($connection, 'opaque+/=');
        $result['data'][1]['service'] = 'rerank';
        self::assertSame($result, $ledger);
        self::assertSame($ledger, $wallet->ledger($connection, 'opaque+/='));
        self::assertSame([
            'https://bluebot.test/api/v1/wallets/prosearch/ledger?limit=20&cursor=opaque%2B%2F%3D',
            'https://bluebot.test/api/v1/wallets/embedding/ledger?limit=20&cursor=opaque%2B%2F%3D',
        ], $urls);
    }

    public function testLedgerClassifiesChargesByPublishedModelType(): void
    {
        $rows = [
            ['type' => 'usage', 'metadata' => ['model' => 'embed-model']],
            ['type' => 'usage', 'metadata' => ['model' => 'unknown-model']],
            ['type' => 'topup', 'metadata' => ['model' => 'embed-model']],
            ['type' => 'usage', 'metadata' => ['model' => 'gpt-oss-120b']],
            ['type' => 'usage', 'metadata' => ['model' => 'gpt-oss-120b', 'service' => 'text']],
        ];
        $http = new MockHttpClient([
            new JsonMockResponse(['data' => $rows]),
            new JsonMockResponse(['data' => [['id' => 'embed-model', 'type' => 'embedding'], ['id' => 'gpt-oss-120b', 'type' => 'chat']]]),
        ]);
        $wallet = new WalletService(new BluebotClient($http), new ArrayAdapter());

        $rows[0]['service'] = 'embedding';
        $rows[3]['service'] = 'chat';
        $rows[4]['service'] = 'chat';
        self::assertSame($rows, $wallet->ledger(new BluebotConnection('https://bluebot.test', 'key'))['data']);
        self::assertSame(2, $http->getRequestsCount());
    }

    public function testCompletedTopupInvalidatesWalletAndFirstPages(): void
    {
        $http = new MockHttpClient([
            new JsonMockResponse(['available' => '1.00']),
            new JsonMockResponse(['data' => []]),
            new JsonMockResponse(['data' => []]),
            new JsonMockResponse(['status' => 'pending']),
            new JsonMockResponse(['status' => 'completed']),
            new JsonMockResponse(['available' => '11.00']),
            new JsonMockResponse(['data' => [['id' => 'topup']]]),
            new JsonMockResponse(['data' => [['id' => 'credit']]]),
        ]);
        $wallet = new WalletService(new BluebotClient($http), new ArrayAdapter());
        $connection = new BluebotConnection('https://bluebot.test', 'key');

        self::assertSame('1.00', $wallet->balance($connection)['available']);
        self::assertSame([], $wallet->topups($connection)['data']);
        self::assertSame([], $wallet->ledger($connection)['data']);
        self::assertSame(['status' => 'pending'], $wallet->topupStatus($connection, 'topup'));
        self::assertSame('1.00', $wallet->balance($connection)['available']);
        self::assertSame(['status' => 'completed'], $wallet->topupStatus($connection, 'topup'));
        self::assertSame('11.00', $wallet->balance($connection)['available']);
        self::assertSame([['id' => 'topup']], $wallet->topups($connection)['data']);
        self::assertSame([['id' => 'credit']], $wallet->ledger($connection)['data']);
        self::assertSame(8, $http->getRequestsCount());
    }

    public function testTopupKeepsIdempotencyHeaderAndInvoiceResponse(): void
    {
        $responses = [new JsonMockResponse(['data' => []]), new JsonMockResponse(['id' => 'order/id']), new JsonMockResponse(['data' => [['id' => 'order/id']]]), new JsonMockResponse(['url' => 'https://invoice.test'])];
        $requests = [];
        $http = new MockHttpClient(static function (string $method, string $url, array $options) use (&$requests, &$responses): JsonMockResponse {
            $requests[] = [$method, $url, $options];

            return array_shift($responses);
        });
        $wallet = new WalletService(new BluebotClient($http), new ArrayAdapter());
        $connection = new BluebotConnection('https://bluebot.test', 'key');

        self::assertSame(['data' => []], $wallet->topups($connection));
        self::assertSame(['id' => 'order/id'], $wallet->createTopup($connection, 'shared_10', 'request-id'));
        self::assertSame(['data' => [['id' => 'order/id']]], $wallet->topups($connection));
        self::assertSame(['url' => 'https://invoice.test'], $wallet->invoice($connection, 'order/id'));
        self::assertSame(['POST', 'https://bluebot.test/api/v1/topups'], array_slice($requests[1], 0, 2));
        self::assertSame(['package_id' => 'shared_10'], json_decode($requests[1][2]['body'], true, flags: JSON_THROW_ON_ERROR));
        self::assertContains('Idempotency-Key: request-id', $requests[1][2]['headers']);
        self::assertSame(['GET', 'https://bluebot.test/api/v1/topups/order%2Fid/invoice'], array_slice($requests[3], 0, 2));
    }

    public function testUpdatingNotificationsNormalizesPayloadAndInvalidatesCache(): void
    {
        $requests = [];
        $http = new MockHttpClient(static function (string $method, string $url, array $options) use (&$requests): JsonMockResponse {
            $requests[] = [$method, $url, $options];

            return new JsonMockResponse(['threshold_percent' => 1 === count($requests) ? 50 : 99]);
        });
        $wallet = new WalletService(new BluebotClient($http), new ArrayAdapter());
        $connection = new BluebotConnection('https://bluebot.test', 'key');

        self::assertSame(['threshold_percent' => 50], $wallet->notificationSettings($connection));
        self::assertSame(['threshold_percent' => 99], $wallet->updateNotifications($connection, ['threshold_percent' => 110, 'notify_on_zero' => false, 'email' => '  ', 'extra' => 'ignored']));
        self::assertSame(['threshold_percent' => 99], $wallet->notificationSettings($connection));
        self::assertSame(['PUT', 'https://bluebot.test/api/v1/notification-settings'], array_slice($requests[1], 0, 2));
        self::assertSame(['threshold_percent' => 99, 'notify_on_zero' => false, 'email' => null], json_decode($requests[1][2]['body'], true, flags: JSON_THROW_ON_ERROR));
    }

    public function testRegistrationRequestsRemainAnonymous(): void
    {
        $requests = [];
        $http = new MockHttpClient(static function (string $method, string $url, array $options) use (&$requests): JsonMockResponse {
            $requests[] = [$method, $url, $options];

            return new JsonMockResponse(['success' => true]);
        });
        $wallet = new WalletService(new BluebotClient($http));
        $connection = new BluebotConnection('https://bluebot.test', 'key');

        self::assertSame(['success' => true], $wallet->register($connection, ['email' => 'test@example.org']));
        self::assertSame(['success' => true], $wallet->resendVerification($connection, 'test@example.org'));
        self::assertSame(['success' => true], $wallet->verify($connection, 'verification-token'));
        self::assertSame([
            'https://bluebot.test/api/v1/register',
            'https://bluebot.test/api/v1/register/resend',
            'https://bluebot.test/api/v1/register/verify',
        ], array_column($requests, 1));

        foreach ($requests as [$method, , $options]) {
            self::assertSame('POST', $method);
            self::assertArrayNotHasKey('authorization', $options['normalized_headers']);
        }
    }
}