<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Chat;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotConnection;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\AuthenticationException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\InsufficientCreditException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\UnavailableException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\Response\MockResponse;

final class ChatClientTest extends TestCase
{
    use ChatTestTrait;

    public function testChatCompletion(): void
    {
        $client = new BluebotClient($this->bluebotHttp([new MockResponse(json_encode([
            'model' => 'gpt-oss-120b',
            'choices' => [['message' => ['role' => 'assistant', 'content' => 'Antwort [1]'], 'finish_reason' => 'stop']],
            'usage' => ['prompt_tokens' => 100, 'completion_tokens' => 20, 'total_tokens' => 120],
        ]), ['response_headers' => ['x-credits-remaining' => '1.000000']])]));

        $result = $client->chatCompletions(new BluebotConnection('https://bluebot.test', 'sk_live_chat'), ['model' => 'gpt-oss-120b', 'messages' => [['role' => 'user', 'content' => 'Hi']], 'stream' => true]);

        $this->assertSame('https://bluebot.test/v1/chat/completions', $this->bluebotRequests[0]['url']);
        $this->assertSame('Bearer sk_live_chat', $this->bluebotRequests[0]['auth']);
        $this->assertFalse($this->bluebotRequests[0]['body']['stream']);
        $this->assertSame('Antwort [1]', $result['content']);
        $this->assertSame('stop', $result['finish_reason']);
        $this->assertSame(['prompt_tokens' => 100, 'completion_tokens' => 20, 'total_tokens' => 120], $result['usage']);
        $this->assertSame('1.000000', $result['credits_remaining']);
    }

    public function testStreamedChatCompletion(): void
    {
        $client = new BluebotClient($this->bluebotHttp([self::chatStream(['Die ', 'Kasse ', 'öffnet um 18 Uhr [1].'])]));
        $fragments = [];

        $result = $client->streamChatCompletions(new BluebotConnection('https://bluebot.test', 'sk_live_chat'), ['model' => 'gpt-oss-120b', 'messages' => []], static function (string $text) use (&$fragments): void {
            $fragments[] = $text;
        });

        $this->assertTrue($this->bluebotRequests[0]['body']['stream']);
        $this->assertSame(['include_usage' => true], $this->bluebotRequests[0]['body']['stream_options']);
        $this->assertSame(['Die ', 'Kasse ', 'öffnet um 18 Uhr [1].'], $fragments);
        $this->assertSame('Die Kasse öffnet um 18 Uhr [1].', $result['content']);
        $this->assertSame('stop', $result['finish_reason']);
        $this->assertSame(150, $result['usage']['total_tokens']);
        $this->assertSame('4.500000', $result['credits_remaining']);
    }

    public function testEventsSplitAcrossChunksAndReasoningIsSkipped(): void
    {
        $first = 'data: ' . json_encode(['choices' => [['delta' => ['reasoning_content' => 'thinking …']]]]) . "\n\n";
        $second = 'data: ' . json_encode(['choices' => [['delta' => ['content' => 'Ja.'], 'finish_reason' => 'stop']]]) . "\n\ndata: [DONE]\n\n";
        $client = new BluebotClient($this->bluebotHttp([new MockResponse([$first . substr($second, 0, 20), substr($second, 20)])]));
        $fragments = [];

        $result = $client->streamChatCompletions(new BluebotConnection('https://b.test', 'k'), ['model' => 'm'], static function (string $text) use (&$fragments): void {
            $fragments[] = $text;
        });

        $this->assertSame(['Ja.'], $fragments);
        $this->assertSame('Ja.', $result['content']);
    }

    public function testStreamWithoutCredit(): void
    {
        $client = new BluebotClient($this->bluebotHttp([new MockResponse(json_encode(['error' => ['message' => 'Insufficient credit.', 'type' => 'insufficient_quota', 'code' => 'insufficient_quota']]), ['http_code' => 402])]));

        $this->expectException(InsufficientCreditException::class);
        $client->streamChatCompletions(new BluebotConnection('https://b.test', 'k'), ['model' => 'm'], static function (): void {});
    }

    public function testStreamWithMissingScope(): void
    {
        $client = new BluebotClient($this->bluebotHttp([new MockResponse(json_encode(['error' => ['message' => 'This API key lacks the scope "inference:text".', 'code' => 'insufficient_scope']]), ['http_code' => 403])]));

        $this->expectException(AuthenticationException::class);
        $client->streamChatCompletions(new BluebotConnection('https://b.test', 'k'), ['model' => 'm'], static function (): void {});
    }

    public function testErrorEventInsideTheStream(): void
    {
        $client = new BluebotClient($this->bluebotHttp([new MockResponse(['data: ' . json_encode(['error' => ['message' => 'upstream failed', 'code' => 'upstream_unavailable', 'status' => 502]]) . "\n\n"])]));

        $this->expectException(UnavailableException::class);
        $client->streamChatCompletions(new BluebotConnection('https://b.test', 'k'), ['model' => 'm'], static function (): void {});
    }
}
