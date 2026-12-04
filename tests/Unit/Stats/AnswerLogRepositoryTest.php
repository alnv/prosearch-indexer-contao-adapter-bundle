<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Stats;

use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\ChatSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Stats\AnswerLogRepository;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\TestCase;

final class AnswerLogRepositoryTest extends TestCase
{
    public function testRatingNeedsTheSignedToken(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection->expects($this->once())->method('executeStatement')
            ->with($this->stringContains("SET rating=?, rated_at=? WHERE id=? AND state='answered' AND tstamp>=?"), [-1, 1_000_000, 42, 1_000_000 - AnswerLogRepository::RATING_WINDOW])
            ->willReturn(1);
        $repository = new AnswerLogRepository($connection, 'secret');
        $token = $repository->feedbackToken(42);

        $this->assertMatchesRegularExpression('/^42\.[a-f0-9]{32}$/', $token);
        $this->assertFalse($repository->rate('43' . substr($token, 2), -1, 1_000_000), 'token of another answer');
        $this->assertFalse($repository->rate('42.' . str_repeat('0', 32), -1, 1_000_000), 'forged token');
        $this->assertFalse($repository->rate($token, 5, 1_000_000), 'invalid rating');
        $this->assertFalse((new AnswerLogRepository($connection, 'other'))->rate($token, 1, 1_000_000), 'other secret');
        $this->assertTrue($repository->rate($token, -1, 1_000_000));
    }

    public function testWithdrawnRatingResetsTheDate(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection->expects($this->once())->method('executeStatement')->with($this->anything(), [0, 0, 7, 1_000_000 - AnswerLogRepository::RATING_WINDOW])->willReturn(1);
        $repository = new AnswerLogRepository($connection, 'secret');

        $this->assertTrue($repository->rate($repository->feedbackToken(7), 0, 1_000_000));
    }

    public function testLogWithoutTableDoesNotFail(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection->method('insert')->willThrowException(new \RuntimeException('Table not found'));

        $this->assertNull((new AnswerLogRepository($connection))->log(['state' => 'answered']));
    }

    public function testModuleOptions(): void
    {
        $this->assertTrue(ChatSettings::moduleAllows((object)['psSemanticSearch' => '1', 'psAiAnswer' => '1']));
        $this->assertFalse(ChatSettings::moduleAllows((object)['psSemanticSearch' => '', 'psAiAnswer' => '1']), 'answers need the semantic search');
        $this->assertFalse(ChatSettings::moduleAllows((object)['psSemanticSearch' => '1', 'psAiAnswer' => '']));
        $this->assertFalse(ChatSettings::moduleAllows(null));
    }
}
