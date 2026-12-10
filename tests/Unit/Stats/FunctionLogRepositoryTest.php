<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Stats;

use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionResult;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionResultItem;
use Alnv\ProSearchIndexerContaoAdapterBundle\Stats\FunctionLogRepository;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\TestCase;

final class FunctionLogRepositoryTest extends TestCase
{
    public function testLogStoresTheArgumentsOnlyAsHash(): void
    {
        $row = null;
        $connection = $this->createMock(Connection::class);
        $connection->method('insert')->willReturnCallback(static function (string $table, array $data) use (&$row): int {
            $row = $data;

            return 1;
        });
        $connection->method('lastInsertId')->willReturn('7');

        $result = (new FunctionResult([new FunctionResultItem('Faust')]))->withMeta('Spielplan', 'find_events', ['keyword' => 'Faust für Max Mustermann'], true);
        $id = (new FunctionLogRepository($connection, 'secret'))->log($result, 36, 1, 'Faust f&uuml;r Max', 1234, 1_000_000);

        $this->assertSame(7, $id);
        $this->assertSame('called', $row['state']);
        $this->assertSame('find_events', $row['function']);
        $this->assertSame(1, $row['items']);
        $this->assertSame('1', $row['cached']);
        $this->assertSame(64, \strlen($row['args_hash']));
        $this->assertStringNotContainsString('Mustermann', implode('|', array_map('strval', $row)));
    }

    public function testStatesWithoutCall(): void
    {
        $states = [];
        $connection = $this->createMock(Connection::class);
        $connection->method('insert')->willReturnCallback(static function (string $table, array $data) use (&$states): int {
            $states[] = [$data['state'], $data['function'], $data['args_hash']];

            return 1;
        });
        $connection->method('lastInsertId')->willReturn('1');
        $repository = new FunctionLogRepository($connection);

        $repository->log(FunctionResult::none('no_function'), 36, 1, 'Gastronomie', 900);
        $repository->log((new FunctionResult())->withMeta('Spielplan', 'find_events', ['date_from' => '2026-12-20'], false), 36, 1, 'x', 900);

        $this->assertSame(['no_function', '', ''], $states[0]);
        $this->assertSame('empty', $states[1][0]);
    }

    public function testClicksNeedTheSignedToken(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection->expects($this->once())->method('executeStatement')
            ->with($this->stringContains("SET clicks=LEAST(clicks+1, 65535) WHERE id=? AND state='called'"), [42, 1_000_000 - FunctionLogRepository::CLICK_WINDOW])
            ->willReturn(1);
        $repository = new FunctionLogRepository($connection, 'secret');
        $token = $repository->clickToken(42);

        $this->assertFalse($repository->click('43' . substr($token, 2), 1_000_000));
        $this->assertFalse($repository->click('42.' . str_repeat('a', 32), 1_000_000));
        $this->assertFalse((new FunctionLogRepository($connection, 'other'))->click($token, 1_000_000));
        $this->assertTrue($repository->click($token, 1_000_000));
    }

    public function testMissingTableDoesNotFail(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection->method('insert')->willThrowException(new \RuntimeException('Table not found'));
        $connection->method('fetchAssociative')->willThrowException(new \RuntimeException('Table not found'));
        $connection->method('fetchAllAssociative')->willThrowException(new \RuntimeException('Table not found'));
        $repository = new FunctionLogRepository($connection);

        $this->assertNull($repository->log(FunctionResult::none('no_function'), 1, 1, 'x', 1));
        $this->assertSame(0, $repository->totals(null, time())['requests']);
        $this->assertSame([], $repository->byFunction(null, time()));
        $this->assertSame([], $repository->topTerms(null, time()));
    }
}
