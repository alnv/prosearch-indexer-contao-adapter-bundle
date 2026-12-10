<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Functions;

use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\Exception\FunctionException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionContext;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;
use Symfony\Component\HttpClient\Response\MockResponse;

final class HttpFunctionTest extends TestCase
{
    use FunctionTestTrait;

    public function testGetRequestWithPlaceholdersQueryAndAuth(): void
    {
        $requests = [];
        $client = new MockHttpClient(static function (string $method, string $url, array $options) use (&$requests): JsonMockResponse {
            $requests[] = [$method, $url, $options];

            return new JsonMockResponse(['data' => [['name' => 'Faust', 'link' => 'https://theater.example/faust', 'teaser' => 'Klassiker', 'start' => '2026-12-20']]]);
        });

        $result = $this->httpFunction($client, options: ['authType' => 'header', 'authName' => 'X-Api-Key', 'authSecret' => 'secret-key', 'headers' => ['X-Tenant' => 'eisleben']])
            ->execute(['date_from' => '2026-12-20', 'keyword' => 'Faust & Co'], new FunctionContext('Faust'));

        [$method, $url, $options] = $requests[0];
        $this->assertSame('GET', $method);
        $this->assertSame('https://api.example.org/events?from=2026-12-20&keyword=Faust%20%26%20Co', $url);
        $this->assertContains('X-Api-Key: secret-key', $options['headers']);
        $this->assertContains('X-Tenant: eisleben', $options['headers']);
        $this->assertSame(0, $options['max_redirects']);
        $this->assertSame(['api.example.org' => '93.184.215.14'], $options['resolve']);
        $this->assertSame('Faust', $result->items[0]->title);
        $this->assertSame('Aus dem Spielplan', $result->heading);
    }

    public function testPostSendsTheArgumentsAsJson(): void
    {
        $body = null;
        $client = new MockHttpClient(static function (string $method, string $url, array $options) use (&$body): JsonMockResponse {
            $body = $options['body'];

            return new JsonMockResponse(['data' => []]);
        });

        $result = $this->httpFunction($client, 'https://api.example.org/search', ['method' => 'POST', 'authType' => 'bearer', 'authSecret' => 'tok'])
            ->execute(['date_from' => '2026-12-20'], new FunctionContext('x'));

        $this->assertSame('{"date_from":"2026-12-20"}', $body);
        $this->assertFalse($result->hasItems());
    }

    public function testNotFoundIsAnEmptyResult(): void
    {
        $this->assertFalse($this->httpFunction(new MockHttpClient(new MockResponse('', ['http_code' => 404])))->execute(['date_from' => '2026-12-20'], new FunctionContext('x'))->hasItems());
    }

    #[DataProvider('failures')]
    public function testFailures(MockResponse $response): void
    {
        $this->expectException(FunctionException::class);
        $this->httpFunction(new MockHttpClient($response))->execute(['date_from' => '2026-12-20'], new FunctionContext('x'));
    }

    public static function failures(): iterable
    {
        yield 'server error' => [new MockResponse('{}', ['http_code' => 500, 'response_headers' => ['content-type' => 'application/json']])];
        yield 'redirect' => [new MockResponse('', ['http_code' => 302, 'response_headers' => ['location' => 'http://127.0.0.1/']])];
        yield 'html' => [new MockResponse('<html></html>', ['response_headers' => ['content-type' => 'text/html']])];
        yield 'invalid json' => [new MockResponse('{"data": [', ['response_headers' => ['content-type' => 'application/json']])];
        yield 'too large' => [new MockResponse(str_repeat('x', 1024 * 1024 + 10), ['response_headers' => ['content-type' => 'application/json']])];
    }

    public function testBlockedHostIsNeverRequested(): void
    {
        $client = new MockHttpClient(function (): never {
            $this->fail('No request to a private address.');
        });
        $settings = $this->functionSettings();
        $function = new \Alnv\ProSearchIndexerContaoAdapterBundle\Functions\HttpFunction($client, $this->guard($settings, ['127.0.0.1']), new \Alnv\ProSearchIndexerContaoAdapterBundle\Functions\ResponseMapper(), $settings, 'x', 'd', 'h', 'GET', 'https://internal.example/', []);

        $this->expectException(FunctionException::class);
        $function->execute([], new FunctionContext('x'));
    }
}
