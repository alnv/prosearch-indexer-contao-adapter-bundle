<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Functions;

use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\ResponseMapper;
use PHPUnit\Framework\TestCase;

final class ResponseMapperTest extends TestCase
{
    public function testMapsNestedPaths(): void
    {
        $data = ['data' => ['events' => [
            ['name' => '<b>Faust</b>', 'links' => [['href' => 'https://theater.example/faust']], 'teaser' => "Ein\n Klassiker", 'start' => '2026-12-20T19:30:00+01:00', 'img' => '/files/faust.jpg'],
            ['name' => '', 'links' => []],
            ['name' => 'Ohne Link', 'links' => [['href' => 'javascript:alert(1)']]],
        ]]];

        $items = (new ResponseMapper())->map($data, ['items' => 'data.events', 'title' => 'name', 'url' => 'links.0.href', 'text' => 'teaser', 'date' => 'start', 'image' => 'img', 'base' => 'https://cdn.example'], 10);

        $this->assertCount(2, $items, 'entries without title are skipped');
        $this->assertSame('Faust', $items[0]->title);
        $this->assertSame('https://theater.example/faust', $items[0]->url);
        $this->assertSame('Ein Klassiker', $items[0]->text);
        $this->assertSame('2026-12-20T19:30:00+01:00', $items[0]->date);
        $this->assertSame('https://cdn.example/files/faust.jpg', $items[0]->image);
        $this->assertSame('', $items[1]->url, 'javascript: is not a URL');
    }

    public function testUmlautsInPathsAreEncoded(): void
    {
        $items = (new ResponseMapper())->map(['pages' => [['title' => 'Faust', 'key' => 'Faust._Eine_Tragödie']]], ['items' => 'pages', 'url' => 'key', 'base' => 'https://de.wikipedia.org/wiki/'], 5);

        $this->assertSame('https://de.wikipedia.org/wiki/Faust._Eine_Trag%C3%B6die', $items[0]->url);
    }

    public function testRootListAndLimit(): void
    {
        $items = (new ResponseMapper())->map([['title' => 'A', 'url' => '/a.html'], ['title' => 'B'], ['title' => 'C']], [], 2);

        $this->assertSame(['A', 'B'], array_map(static fn($i) => $i->title, $items));
        $this->assertSame('/a.html', $items[0]->url, 'path of the own website');
    }

    public function testSingleObjectAndProtocolRelativeUrls(): void
    {
        $items = (new ResponseMapper())->map(['result' => ['title' => 'Einzeln', 'url' => '//evil.example/x']], ['items' => 'result'], 5);

        $this->assertSame('Einzeln', $items[0]->title);
        $this->assertSame('', $items[0]->url);
    }
}
