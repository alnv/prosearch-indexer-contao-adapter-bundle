<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Chat;

use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\ContextBuilder;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use PHPUnit\Framework\TestCase;

final class ContextBuilderTest extends TestCase
{
    use ChatTestTrait;

    public function testBestChunksFirstThenNeighbours(): void
    {
        $indices = $this->createMock(IndicesRepository::class);
        $indices->expects($this->once())->method('fetchChunkWindows')->with([4 => 2, 7 => 0], 1)->willReturn([
            4 => [
                1 => ['text' => 'Davor.', 'position' => 1, 'token_count' => 10],
                2 => ['text' => 'Lokaler Text 4.', 'position' => 2, 'token_count' => 10],
                3 => ['text' => 'Danach.', 'position' => 3, 'token_count' => 10],
            ],
            7 => [
                0 => ['text' => 'Lokaler Text 7.', 'position' => 0, 'token_count' => 10],
                1 => ['text' => 'Weiter 7.', 'position' => 1, 'token_count' => 10],
            ],
        ]);

        // budget: two best chunks (20) + two neighbours (20)
        $sources = (new ContextBuilder($indices, $this->chatSettings(contextTokens: 40)))->build([
            self::hit('4', 'Indexierter Text 4.', 2, 'Kasse'),
            self::hit('4', 'Doppelter Treffer.', 5),
            self::hit('7', 'Indexierter Text 7.', 0),
            ['_source' => ['id' => '9'], 'highlight' => []],
        ]);

        $this->assertCount(2, $sources);
        $this->assertSame(['number' => 1, 'id' => '4', 'title' => 'Kasse', 'url' => '/seite-4.html', 'text' => "Davor.\nLokaler Text 4.\nDanach."], $sources[0]);
        $this->assertSame('Lokaler Text 7.', $sources[1]['text']);
    }

    public function testFallsBackToTheIndexedChunkText(): void
    {
        $indices = $this->createMock(IndicesRepository::class);
        $indices->method('fetchChunkWindows')->willThrowException(new \RuntimeException('Table not found'));

        $sources = (new ContextBuilder($indices, $this->chatSettings(sources: 1)))->build([self::hit('4', 'Text 4.'), self::hit('5', 'Text 5.')]);

        $this->assertSame(['Text 4.'], array_column($sources, 'text'));
    }

    public function testWithoutChunksThereAreNoSources(): void
    {
        $indices = $this->createMock(IndicesRepository::class);
        $indices->expects($this->never())->method('fetchChunkWindows');

        $this->assertSame([], (new ContextBuilder($indices, $this->chatSettings()))->build([['_source' => ['id' => '1']]]));
    }
}
