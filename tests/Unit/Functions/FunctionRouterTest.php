<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Functions;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\ArgumentValidator;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionContext;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionRegistry;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionResult;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionResultItem;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionRouter;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionService;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\HttpFunctionRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\SearchFunctionInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\HttpClient\Response\JsonMockResponse;

final class FunctionRouterTest extends TestCase
{
    use FunctionTestTrait;

    public function testTheModelChoosesAFunctionWithValidatedArguments(): void
    {
        $router = $this->router([self::toolCall('find_events', '{"date_from":"2026-12-12","date_to":"2026-12-13","injected":"x"}')]);

        $decision = $router->route('Was läuft nächstes Wochenende?', ['find_events' => $this->events()], new FunctionContext('q', 'de', now: new \DateTimeImmutable('2026-12-10 12:00', new \DateTimeZone('Europe/Berlin'))));

        $this->assertSame(['function' => 'find_events', 'arguments' => ['date_from' => '2026-12-12', 'date_to' => '2026-12-13']], $decision);

        $body = $this->bluebotRequests[0]['body'];
        $this->assertSame('required', $body['tool_choice']);
        $this->assertSame(['find_events', FunctionRouter::NO_FUNCTION], array_column(array_column($body['tools'], 'function'), 'name'));
        $this->assertStringContainsString('Today is Thursday, 2026-12-10', $body['messages'][0]['content']);
        $this->assertSame('Bearer sk_live_chat', $this->bluebotRequests[0]['auth']);
    }

    public function testNoFunctionInvalidArgumentsAndUnknownNames(): void
    {
        $context = new FunctionContext('q');
        $functions = ['find_events' => $this->events()];

        $this->assertSame(['function' => null, 'reason' => 'no_function'], $this->router([self::toolCall(FunctionRouter::NO_FUNCTION, '{}')])->route('Gastronomie', $functions, $context));
        $this->assertSame(['function' => null, 'reason' => 'no_function'], $this->router([self::toolCall('delete_everything', '{}')])->route('x', $functions, $context));
        $this->assertSame(['function' => null, 'reason' => 'invalid_arguments'], $this->router([self::toolCall('find_events', '{"date_from":"morgen"}')])->route('x', $functions, $context));
        $this->assertSame(['function' => null, 'reason' => 'invalid_arguments'], $this->router([self::toolCall('find_events', 'not json')])->route('x', $functions, $context));
    }

    public function testDecisionsAreCached(): void
    {
        $router = $this->router([self::toolCall(FunctionRouter::NO_FUNCTION, '{}')], new ArrayAdapter());
        $context = new FunctionContext('q', 'de', now: new \DateTimeImmutable('2026-12-10'));

        $router->route('Gastronomie', ['find_events' => $this->events()], $context);
        $router->route('gastronomie', ['find_events' => $this->events()], $context);

        $this->assertCount(1, $this->bluebotRequests);
    }

    public function testServiceExecutesAndCachesTheResult(): void
    {
        $events = $this->events();
        $service = new FunctionService(
            new FunctionRegistry([$events], $this->createStub(HttpFunctionRepository::class), $this->functionSettings()),
            $this->router([self::toolCall('find_events', '{"date_from":"2026-12-20"}'), self::toolCall('find_events', '{"date_from":"2026-12-20"}')]),
            $this->functionSettings(),
            $this->chatSettings(),
            new ArrayAdapter(),
        );
        $module = (object)['psFunctions' => serialize(['find_events'])];

        $first = $service->run('Was läuft am 20.12.?', $module, new FunctionContext('q', 'de'));
        $second = $service->run('Was läuft am 20. Dezember?', $module, new FunctionContext('q', 'de'));

        $this->assertSame('Faust', $first->items[0]->title);
        $this->assertSame('Spielplan', $first->heading);
        $this->assertFalse($first->cached);
        $this->assertTrue($second->cached);
        $this->assertSame(1, $events->calls);
        $this->assertSame('disabled', $service->run('x', (object)['psFunctions' => null], new FunctionContext('x'))->reason);
    }

    private function router(array $responses, ?ArrayAdapter $cache = null): FunctionRouter
    {
        $chat = $this->chatSettings();
        $bluebot = (new \ReflectionProperty($chat, 'bluebot'))->getValue($chat);

        return new FunctionRouter(new BluebotClient($this->bluebotHttp($responses)), $bluebot, $chat, $this->functionSettings(), new ArgumentValidator(), $cache);
    }

    private static function toolCall(string $name, string $arguments): JsonMockResponse
    {
        return new JsonMockResponse(['choices' => [['message' => ['role' => 'assistant', 'content' => null, 'tool_calls' => [['id' => 't1', 'type' => 'function', 'function' => ['name' => $name, 'arguments' => $arguments]]]], 'finish_reason' => 'tool_calls']], 'usage' => ['prompt_tokens' => 200, 'completion_tokens' => 50]]);
    }

    private function events(): SearchFunctionInterface
    {
        return new class implements SearchFunctionInterface {
            public int $calls = 0;

            public function getName(): string { return 'find_events'; }
            public function getDescription(): string { return 'Finds performances.'; }
            public function getParameters(): array { return ['type' => 'object', 'properties' => ['date_from' => ['type' => 'string', 'format' => 'date'], 'date_to' => ['type' => 'string', 'format' => 'date']], 'required' => ['date_from']]; }
            public function getHeading(): string { return 'Spielplan'; }
            public function getCacheTtl(): int { return 60; }

            public function execute(array $arguments, \Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionContext $context): FunctionResult
            {
                ++$this->calls;

                return new FunctionResult([new FunctionResultItem('Faust', '/faust.html', '', '', $arguments['date_from'])]);
            }
        };
    }
}
