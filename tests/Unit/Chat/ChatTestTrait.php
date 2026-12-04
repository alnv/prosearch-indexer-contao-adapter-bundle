<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Chat;

use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\ChatSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Embedding\EmbeddingTestTrait;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * Chat settings with an encrypted chat key and simulated bluebot chat responses.
 */
trait ChatTestTrait
{
    use EmbeddingTestTrait;

    /**
     * @param array<string, mixed> $credentials
     */
    private function chatSettings(array $credentials = [], int $sources = 5, int $contextTokens = 3000, int $neighbours = 1, int $cacheTtl = 86400): ChatSettings
    {
        $credentials += ['bluebotChatApiKey' => $this->secretBox()->encrypt('sk_live_chat')];
        $embeddings = $this->embeddingSettings($credentials);

        return new ChatSettings($this->bluebotFor($embeddings), $embeddings, 'gpt-oss-120b', 1500, 'low', 0.2, $sources, $contextTokens, $neighbours, 0.0, 25.0, $cacheTtl, 200, '');
    }

    /**
     * Server-sent events of a streamed chat completion, one chunk per fragment.
     *
     * @param list<string> $fragments
     */
    private static function chatStream(array $fragments, string $finishReason = 'stop', array $usage = ['prompt_tokens' => 120, 'completion_tokens' => 30, 'total_tokens' => 150]): MockResponse
    {
        $events = [];

        foreach ($fragments as $fragment) {
            $events[] = 'data: ' . json_encode(['model' => 'gpt-oss-120b', 'choices' => [['index' => 0, 'delta' => ['content' => $fragment], 'finish_reason' => null]]]) . "\n\n";
        }

        $events[] = 'data: ' . json_encode(['choices' => [['index' => 0, 'delta' => [], 'finish_reason' => $finishReason]]]) . "\n\n";
        $events[] = 'data: ' . json_encode(['choices' => [], 'usage' => $usage]) . "\n\n";
        $events[] = "data: [DONE]\n\n";

        return new MockResponse($events, ['response_headers' => ['content-type' => 'text/event-stream', 'x-credits-remaining' => '4.500000']]);
    }

    /**
     * @param array<string, mixed> $chunk
     */
    private static function hit(string $id, string $text, int $position = 0, string $title = '', array $chunk = []): array
    {
        return [
            '_source' => ['id' => $id],
            'chunk' => ['text' => $text, 'position' => $position, 'score' => 0.8] + $chunk,
            'document' => ['id' => $id, 'title' => '' !== $title ? $title : 'Seite ' . $id, 'url' => '/seite-' . $id . '.html'],
        ];
    }
}
