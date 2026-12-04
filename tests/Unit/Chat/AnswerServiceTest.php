<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Chat;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\InsufficientCreditException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\AnswerService;
use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\ChatSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\ContextBuilder;
use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\PromptBuilder;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\HttpClient\Response\MockResponse;

final class AnswerServiceTest extends TestCase
{
    use ChatTestTrait;

    public function testStreamsTheAnswerWithSources(): void
    {
        $service = $this->service([self::chatStream(['Die Kasse ', 'öffnet um 18 Uhr [1].'])]);
        $sources = null;
        $text = '';

        $answer = $service->answer('Wann öffnet die Kasse?', [self::hit('4', 'Die Kasse öffnet um 18 Uhr.')], 'de', 'Theater', static function (array $s) use (&$sources): void {
            $sources = $s;
        }, static function (string $t) use (&$text): void {
            $text .= $t;
        });

        $this->assertSame([['number' => 1, 'id' => '4', 'title' => 'Seite 4', 'url' => '/seite-4.html']], $sources);
        $this->assertSame('Die Kasse öffnet um 18 Uhr [1].', $text);
        $this->assertSame('Die Kasse öffnet um 18 Uhr [1].', $answer->content);
        $this->assertSame([1], $answer->citations);
        $this->assertFalse($answer->cached);

        $body = $this->bluebotRequests[0]['body'];
        $this->assertSame('Bearer sk_live_chat', $this->bluebotRequests[0]['auth']);
        $this->assertSame('gpt-oss-120b', $body['model']);
        $this->assertSame('low', $body['reasoning_effort']);
        $this->assertSame(1500, $body['max_tokens']);
        $this->assertStringContainsString('Die Kasse öffnet um 18 Uhr.', $body['messages'][1]['content']);
    }

    public function testSecondRequestIsServedFromTheCache(): void
    {
        $service = $this->service([self::chatStream(['Antwort [1].'])]);
        $hits = [self::hit('4', 'Text.')];

        $service->answer('Frage', $hits, 'de', '', null, static function (): void {});
        $text = '';
        $answer = $service->answer('  frage ', $hits, 'de', '', null, static function (string $t) use (&$text): void {
            $text .= $t;
        });

        $this->assertCount(1, $this->bluebotRequests);
        $this->assertTrue($answer->cached);
        $this->assertSame('Antwort [1].', $text);
    }

    public function testChangedSourcesAreNotServedFromTheCache(): void
    {
        $service = $this->service([self::chatStream(['A [1].']), self::chatStream(['B [1].'])]);

        $noop = static function (): void {};
        $service->answer('Frage', [self::hit('4', 'Alter Text.')], 'de', '', null, $noop);
        $answer = $service->answer('Frage', [self::hit('4', 'Neuer Text.')], 'de', '', null, $noop);

        $this->assertCount(2, $this->bluebotRequests);
        $this->assertSame('B [1].', $answer->content);
    }

    public function testNoAnswerIsNeverShownToTheVisitor(): void
    {
        $service = $this->service([self::chatStream(['NO_', 'ANSWER'])]);
        $text = '';

        $answer = $service->answer('Frage', [self::hit('4', 'Text.')], 'de', '', null, static function (string $t) use (&$text): void {
            $text .= $t;
        });

        $this->assertSame('', $text);
        $this->assertFalse($answer->hasAnswer());
        $this->assertSame('no_answer', $answer->reason);
    }

    public function testAnswerStartingLikeNoAnswerIsForwarded(): void
    {
        $service = $this->service([self::chatStream(['N', 'ein, montags ist geschlossen [1].'])]);
        $text = '';

        $service->answer('Frage', [self::hit('4', 'Text.')], 'de', '', null, static function (string $t) use (&$text): void {
            $text .= $t;
        });

        $this->assertSame('Nein, montags ist geschlossen [1].', $text);
    }

    public function testTruncatedAnswersAreNotCached(): void
    {
        $service = $this->service([self::chatStream([], 'length'), self::chatStream(['Antwort [1].'])]);
        $hits = [self::hit('4', 'Text.')];

        $noop = static function (): void {};
        $this->assertSame('no_answer', $service->answer('Frage', $hits, 'de', '', null, $noop)->reason);
        $this->assertSame('Antwort [1].', $service->answer('Frage', $hits, 'de', '', null, $noop)->content);
    }

    public function testWithoutAnswerReasons(): void
    {
        $this->assertSame('disabled', $this->service([], $this->chatSettings(['bluebotSearchApiKey' => '']))->answer('Frage', [self::hit('4', 'Text.')])->reason);
        $this->assertSame('disabled', $this->service([], $this->chatSettings(['bluebotChatApiKey' => '']))->answer('Frage', [self::hit('4', 'Text.')])->reason);
        $this->assertSame('query', $this->service([])->answer(str_repeat('x', 201), [self::hit('4', 'Text.')])->reason);
        $this->assertSame('no_sources', $this->service([])->answer('Frage', [['_source' => ['id' => '4']]])->reason);
        $this->assertSame([], $this->bluebotRequests);
    }

    public function testCreditErrorsArePassedOn(): void
    {
        $service = $this->service([new MockResponse(json_encode(['error' => ['message' => 'Insufficient credit.', 'code' => 'insufficient_quota']]), ['http_code' => 402])]);

        $this->expectException(InsufficientCreditException::class);
        $service->answer('Frage', [self::hit('4', 'Text.')], 'de', '', null, static function (): void {});
    }

    /**
     * @param list<MockResponse> $responses
     */
    private function service(array $responses, ?ChatSettings $settings = null): AnswerService
    {
        $settings ??= $this->chatSettings();
        $bluebot = (new \ReflectionProperty($settings, 'bluebot'))->getValue($settings);
        $indices = $this->createMock(IndicesRepository::class);
        $indices->method('fetchChunkWindows')->willReturn([]);

        return new AnswerService($settings, $bluebot, new BluebotClient($this->bluebotHttp($responses)), new ContextBuilder($indices, $settings), new PromptBuilder(), new ArrayAdapter());
    }
}
