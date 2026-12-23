<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Indexing\Collector;

use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\Collector\PdfDocumentCollector;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\Extraction\PdfTextExtractor;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndexDocument;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\SaveResult;
use Contao\CoreBundle\Search\Document;
use Contao\FilesModel;
use Contao\System;
use Nyholm\Psr7\Uri;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Filesystem\Filesystem;

final class PdfDocumentCollectorTest extends TestCase
{
    private const string PAGE_URL = 'https://example.org/page';

    private string $dir;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir().'/ps_collector_'.bin2hex(random_bytes(4));

        $filesystem = new Filesystem();
        $filesystem->dumpFile($this->dir.'/files/public/.public', '');
        $filesystem->dumpFile($this->dir.'/files/public/sub/public.pdf', 'x');
        $filesystem->dumpFile($this->dir.'/files/private/private.pdf', 'x');

        $container = new ContainerBuilder();
        $container->setParameter('kernel.project_dir', $this->dir);
        $container->setParameter('contao.upload_path', 'files');
        System::setContainer($container);
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove($this->dir);
    }

    public function testIndexesPublicFiles(): void
    {
        $repository = $this->createMock(IndicesRepository::class);
        $repository->expects($this->never())->method('markDeleted');
        $repository
            ->expects($this->once())
            ->method('save')
            ->with($this->callback(static fn (IndexDocument $document): bool => 'https://example.org/files/public/sub/public.pdf' === $document->url))
            ->willReturn(new SaveResult(SaveResult::CREATED, 1))
        ;

        $extractor = $this->createMock(PdfTextExtractor::class);
        $extractor->expects($this->once())->method('extract')->willReturn('Text');

        $this->assertSame(1, $this->collectFile($repository, $extractor, 'files/public/sub/public.pdf')?->id);
    }

    #[DataProvider('nonPublicFiles')]
    public function testDoesNotReadOrIndexNonPublicFiles(string $path): void
    {
        $repository = $this->createMock(IndicesRepository::class);
        $repository->method('findSourceState')->willReturn(null);
        $repository->expects($this->never())->method('save');
        $repository->expects($this->never())->method('markDeleted');

        $this->assertNull($this->collectFile($repository, $this->unusedExtractor(), $path));
    }

    #[DataProvider('nonPublicFiles')]
    public function testRemovesExistingEntriesOfNonPublicFiles(string $path): void
    {
        $repository = $this->createMock(IndicesRepository::class);
        $repository
            ->method('findSourceState')
            ->with('https://example.org/'.$path)
            ->willReturn(['id' => 42, 'source_hash' => 'a', 'content_hash' => 'b', 'state' => States::ACTIVE])
        ;
        $repository->expects($this->never())->method('save');
        $repository->expects($this->once())->method('markDeleted')->with([42]);

        $this->assertNull($this->collectFile($repository, $this->unusedExtractor(), $path));
    }

    public function testDoesNotQueueAlreadyDeletedEntriesAgain(): void
    {
        $repository = $this->createMock(IndicesRepository::class);
        $repository->method('findSourceState')->willReturn(['id' => 42, 'source_hash' => 'a', 'content_hash' => 'b', 'state' => States::DELETE]);
        $repository->expects($this->never())->method('markDeleted');

        $this->assertNull($this->collectFile($repository, $this->unusedExtractor(), 'files/private/private.pdf'));
    }

    public static function nonPublicFiles(): iterable
    {
        yield 'protected folder' => ['files/private/private.pdf'];
        yield 'missing file in a public folder' => ['files/public/missing.pdf'];
    }

    private function unusedExtractor(): PdfTextExtractor
    {
        $extractor = $this->createMock(PdfTextExtractor::class);
        $extractor->expects($this->never())->method('extract');

        return $extractor;
    }

    /**
     * FilesModel::findByPath() needs a database, so the lookup in collect() is skipped.
     */
    private function collectFile(IndicesRepository $repository, PdfTextExtractor $extractor, string $path): ?SaveResult
    {
        $file = (new \ReflectionClass(FilesModel::class))->newInstanceWithoutConstructor();
        (new \ReflectionProperty(FilesModel::class, 'arrData'))->setValue($file, ['path' => $path, 'hash' => 'h', 'meta' => null]);

        $link = (new \DOMDocument())->createElement('a', 'Link');
        $collector = new PdfDocumentCollector($repository, $extractor, $this->dir);

        return (new \ReflectionMethod($collector, 'collectFile'))->invoke(
            $collector,
            $file,
            'https://example.org/'.$path,
            $link,
            'de',
            new Document(new Uri(self::PAGE_URL), 200, [], ''),
            null,
            [],
        );
    }
}
