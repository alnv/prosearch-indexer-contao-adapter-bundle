<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Bluebot;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotConnection;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\AuthenticationException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\InsufficientCreditException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\RateLimitException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\UnavailableException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Embedding\EmbeddingTestTrait;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class BluebotClientTest extends TestCase
{
    use EmbeddingTestTrait;

    public function testEmbeddingsSendModelDimensionsAndKey(): void
    {
        $client = new BluebotClient($this->bluebotHttp());

        $result = $client->embeddings(new BluebotConnection('https://bluebot.test/', 'sk_live_x'), 'Qwen3-Embedding-8B', ['a', 'b'], 1024);

        $request = $this->bluebotRequests[0];
        $this->assertSame('https://bluebot.test/v1/embeddings', $request['url']);
        $this->assertSame(['model' => 'Qwen3-Embedding-8B', 'input' => ['a', 'b'], 'encoding_format' => 'float', 'dimensions' => 1024], $request['body']);
        $this->assertSame('Bearer sk_live_x', $request['auth']);
        $this->assertCount(2, $result['vectors']);
        $this->assertSame(20, $result['tokens']);
        $this->assertSame('9.990000', $result['credits_remaining']);
    }

    public function testVectorsAreOrderedByIndex(): void
    {
        $client = new BluebotClient(new MockHttpClient(new MockResponse(json_encode(['data' => [['index' => 1, 'embedding' => [2.0]], ['index' => 0, 'embedding' => [1.0]]], 'usage' => ['total_tokens' => 3]]))));

        $this->assertSame([[1.0], [2.0]], $client->embeddings(new BluebotConnection('https://b.test', 'k'), 'm', ['a', 'b'])['vectors']);
    }

    public function testMissingVectorsAreAnInvalidResponse(): void
    {
        $client = new BluebotClient(new MockHttpClient(new MockResponse(json_encode(['data' => [['index' => 0, 'embedding' => [1.0]]]]))));

        $this->expectException(UnavailableException::class);
        $client->embeddings(new BluebotConnection('https://b.test', 'k'), 'm', ['a', 'b']);
    }

    public function testInsufficientCredit(): void
    {
        $exception = $this->failWith(new MockResponse(json_encode(['error' => ['message' => 'Insufficient credit.', 'type' => 'insufficient_quota', 'code' => 'insufficient_quota']]), ['http_code' => 402]));

        $this->assertInstanceOf(InsufficientCreditException::class, $exception);
        $this->assertSame('insufficient_quota', $exception->getErrorCode());
        $this->assertSame(402, $exception->getStatusCode());
    }

    public function testRateLimitWithRetryAfter(): void
    {
        $exception = $this->failWith(new MockResponse(json_encode(['error' => ['message' => 'Rate limit exceeded.', 'code' => 'rate_limit_exceeded']]), ['http_code' => 429, 'response_headers' => ['Retry-After' => '7']]));

        $this->assertInstanceOf(RateLimitException::class, $exception);
        $this->assertSame(7, $exception->getRetryAfter());
    }

    public function testUnauthorized(): void
    {
        $exception = $this->failWith(new MockResponse(json_encode(['type' => 'about:blank', 'title' => 'Unauthorized', 'status' => 401, 'detail' => 'Invalid API key.', 'code' => 'invalid_api_key']), ['http_code' => 401]));

        $this->assertInstanceOf(AuthenticationException::class, $exception);
        $this->assertSame('bluebot: Invalid API key.', $exception->getMessage());
    }

    public function testTimeoutAndServerErrorsAreUnavailable(): void
    {
        $this->assertInstanceOf(UnavailableException::class, $this->failWith(new MockResponse('', ['error' => 'Idle timeout reached'])));
        $this->assertInstanceOf(UnavailableException::class, $this->failWith(new MockResponse('{"error":{"message":"upstream"}}', ['http_code' => 503])));
    }

    public function testApiKeyNeverAppearsInMessagesOrDumps(): void
    {
        $exception = $this->failWith(new MockResponse('', ['error' => 'Connection refused']));
        $connection = new BluebotConnection('https://bluebot.test', 'sk_live_secret_value');

        $this->assertStringNotContainsString('sk_live_secret_value', $exception->getMessage());
        $this->assertStringNotContainsString('sk_live_secret_value', print_r($connection, true));

        $this->expectException(\LogicException::class);
        serialize($connection);
    }

    public function testTopupSendsTheIdempotencyKey(): void
    {
        $headers = [];
        $client = new BluebotClient(new MockHttpClient(static function (string $method, string $url, array $options) use (&$headers): MockResponse {
            $headers = $options['headers'];

            return new MockResponse('{"id":"top_1","status":"pending","checkout_url":"https://pay.test/c"}', ['http_code' => 201]);
        }));

        $topup = $client->createTopup(new BluebotConnection('https://b.test', 'k'), 'embedding_10', 'idem-123456789012345');

        $this->assertContains('Idempotency-Key: idem-123456789012345', $headers);
        $this->assertSame('https://pay.test/c', $topup['checkout_url']);
    }

    public function testValidationErrorsKeepTheFields(): void
    {
        $exception = $this->failWith(new MockResponse(json_encode(['title' => 'Validation failed', 'status' => 422, 'code' => 'validation_failed', 'errors' => ['email' => ['Invalid e-mail address.']]]), ['http_code' => 422]));

        $this->assertSame(['email' => ['Invalid e-mail address.']], $exception->getFieldErrors());
    }

    public function testRegistrationValidationKeepsBluebotViolations(): void
    {
        $violations = ['billing_address.country_code' => ['An ISO 3166-1 alpha-2 country code is required.']];
        $client = new BluebotClient(new MockHttpClient(new MockResponse(json_encode([
            'type' => 'urn:bluebot:problem:validation_failed',
            'title' => 'Unprocessable Content',
            'status' => 422,
            'detail' => 'The request is invalid.',
            'code' => 'validation_failed',
            'violations' => $violations,
        ]), ['http_code' => 422])));

        try {
            $client->register(new BluebotConnection('https://bluebot.test'), ['billing_address' => ['country_code' => 'DEU']]);
            self::fail('Expected a validation exception.');
        } catch (BluebotException $exception) {
            self::assertSame($violations, $exception->getFieldErrors());
        }
    }

    public function testPublicAccountCallsDoNotSendTheStoredKey(): void
    {
        $client = new BluebotClient($this->bluebotHttp(array_map(static fn (): MockResponse => new MockResponse('{}'), range(1, 5))));
        $connection = new BluebotConnection('https://bluebot.test', 'key-that-must-not-leave');

        $client->register($connection, ['email' => 'user@example.test']);
        $client->verify($connection, 'test-verification-token');
        $client->resendVerification($connection, 'user@example.test');
        $client->recover($connection, 'user@example.test');
        $client->confirmRecover($connection, 'test-recover-token', 'ProSearch');

        self::assertSame([
            'https://bluebot.test/api/v1/register',
            'https://bluebot.test/api/v1/register/verify',
            'https://bluebot.test/api/v1/register/resend',
            'https://bluebot.test/api/v1/recover',
            'https://bluebot.test/api/v1/recover/confirm',
        ], array_column($this->bluebotRequests, 'url'));
        self::assertSame(['', '', '', '', ''], array_column($this->bluebotRequests, 'auth'));
        self::assertSame(['POST', 'POST', 'POST', 'POST', 'POST'], array_column($this->bluebotRequests, 'method'));
    }

    public function testCheckoutRateLimitIsReportedWithoutRetryingThePurchase(): void
    {
        $client = new BluebotClient($this->bluebotHttp([
            new MockResponse('{"code":"rate_limit_exceeded","detail":"Retry later"}', ['http_code' => 429, 'response_headers' => ['Retry-After: 7']]),
        ]));

        try {
            $client->createTopup(new BluebotConnection('https://bluebot.test', 'test-key'), 'prosearch_10', 'test-idempotency-key');
            self::fail('Expected a rate-limit exception.');
        } catch (RateLimitException $exception) {
            self::assertSame(7, $exception->getRetryAfter());
            self::assertCount(1, $this->bluebotRequests);
        }
    }

    private function failWith(MockResponse $response): BluebotException
    {
        try {
            (new BluebotClient(new MockHttpClient($response)))->embeddings(new BluebotConnection('https://b.test', 'k'), 'm', ['a']);
        } catch (BluebotException $e) {
            return $e;
        }

        $this->fail('No exception thrown.');
    }
}
