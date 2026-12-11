<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Embedding;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingBlocker;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingCache;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingRecovery;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingService;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\WalletService;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\Response\JsonMockResponse;
use Symfony\Component\HttpClient\Response\MockResponse;

final class EmbeddingRecoveryWalletTest extends TestCase
{
    use EmbeddingTestTrait;

    public function testMissingBillingScopeUsesExistingEmbeddingProbeAndRestartsQueue(): void
    {
        $client = new BluebotClient($this->bluebotHttp(function (string $method, string $url, array $options): MockResponse {
            return 'POST' === $method
                ? $this->embeddingResponse($options)
                : new JsonMockResponse(['code' => 'insufficient_scope', 'detail' => 'Required scope "billing:read"'], ['http_code' => 403]);
        }));
        $settings = $this->embeddingSettings(['embeddingsBlocked' => EmbeddingSettings::BLOCKED_CREDIT]);
        $embedding = new EmbeddingService($client, $settings, $this->bluebotFor($settings), new EmbeddingCache($this->createStub(Connection::class)));
        $blocker = $this->createMock(EmbeddingBlocker::class);
        $blocker->expects(self::once())->method('clear');
        $indices = $this->createMock(IndicesRepository::class);
        $indices->method('findPendingEmbeddings')->willReturn([21]);
        $indices->expects(self::once())->method('requeue')->with([21])->willReturn(1);
        $recovery = new EmbeddingRecovery($settings, $this->bluebotFor($settings), new WalletService($client), $blocker, $indices, $embedding);

        self::assertSame(['checked' => true, 'resumed' => true, 'requeued' => 1, 'message' => ''], $recovery->run(true));
        self::assertSame(['GET', 'POST'], array_column($this->bluebotRequests, 'method'));
        self::assertSame(['https://bluebot.test/api/v1/wallets/prosearch', 'https://bluebot.test/v1/embeddings'], array_column($this->bluebotRequests, 'url'));
        self::assertSame(['ok'], $this->bluebotRequests[1]['body']['input']);
    }

    public function testCatchUpAllQueuesEveryDocumentWithoutVectorsInBatches(): void
    {
        $settings = $this->embeddingSettings();
        $client = new BluebotClient($this->bluebotHttp(fn (): MockResponse => new JsonMockResponse([])));
        $indices = $this->createMock(IndicesRepository::class);
        $indices->method('findDocumentsWithoutVectors')->willReturnOnConsecutiveCalls([1, 2], [3], []);
        $indices->expects(self::exactly(2))->method('requeue')->willReturnCallback(static fn (array $ids): int => \count($ids));
        $recovery = new EmbeddingRecovery($settings, $this->bluebotFor($settings), new WalletService($client), $this->createStub(EmbeddingBlocker::class), $indices);

        self::assertSame(3, $recovery->catchUpAll());
        self::assertSame([], $this->bluebotRequests, 'no bluebot request');
    }

    public function testCatchUpAllWaitsForCorrectedCredentials(): void
    {
        $settings = $this->embeddingSettings(['embeddingsBlocked' => EmbeddingSettings::BLOCKED_AUTH]);
        $client = new BluebotClient($this->bluebotHttp(fn (): MockResponse => new JsonMockResponse([])));
        $indices = $this->createMock(IndicesRepository::class);
        $indices->expects(self::never())->method('requeue');
        $recovery = new EmbeddingRecovery($settings, $this->bluebotFor($settings), new WalletService($client), $this->createStub(EmbeddingBlocker::class), $indices);

        self::assertSame(0, $recovery->catchUpAll());
    }
}
