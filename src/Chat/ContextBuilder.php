<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Chat;

use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;

/**
 * Sources of an AI answer: the best chunk of the top hits of the hybrid search, extended by the
 * neighbouring chunks from tl_indices_chunks while the token budget allows it.
 *
 * Pass 1 takes the best chunk of every hit (by rank), pass 2 adds the neighbours of the hits in rank order,
 * so that more documents are preferred over more context of a single one.
 */
class ContextBuilder
{
    public function __construct(
        private readonly IndicesRepository $indices,
        private readonly ChatSettings      $settings,
    )
    {
    }

    /**
     * @param list<array<string, mixed>> $hits visible hits of SearchResultProvider::searchHits()
     *
     * @return list<array{number: int, id: string, title: string, url: string, text: string}>
     */
    public function build(array $hits): array
    {
        $candidates = [];

        foreach ($hits as $hit) {
            $text = trim((string)($hit['chunk']['text'] ?? ''));
            $id = (string)($hit['document']['id'] ?? $hit['_source']['id'] ?? '');

            if ('' === $text || '' === $id || isset($candidates[$id])) {
                continue;
            }

            $score = $hit['chunk']['score'] ?? null;

            if ($this->settings->getMinChunkScore() > 0 && is_numeric($score) && (float)$score < $this->settings->getMinChunkScore()) {
                continue;
            }

            $candidates[$id] = [
                'id' => $id,
                'title' => trim((string)($hit['document']['title'] ?? $hit['_source']['title'] ?? '')),
                'url' => (string)($hit['document']['url'] ?? $hit['_source']['url'] ?? ''),
                'position' => (int)($hit['chunk']['position'] ?? 0),
                'text' => $text,
            ];

            if (\count($candidates) >= $this->settings->getSources()) {
                break;
            }
        }

        if ([] === $candidates) {
            return [];
        }

        $neighbours = $this->settings->getNeighbours();
        $windows = [];

        try {
            $windows = $this->indices->fetchChunkWindows(array_map(static fn(array $c): int => $c['position'], array_filter($candidates, static fn(array $c): bool => ctype_digit($c['id']))), $neighbours);
        } catch (\Throwable) {
            // table not updated yet: the chunk texts of the hits are enough
        }

        $budget = $this->settings->getContextTokens();
        $parts = [];

        // pass 1: best chunk of every hit (the local text if it still matches, otherwise the indexed one)
        foreach ($candidates as $id => $candidate) {
            $chunk = $windows[(int)$id][$candidate['position']] ?? ['text' => $candidate['text'], 'token_count' => 0];
            $tokens = self::tokens($chunk);

            if ($tokens > $budget) {
                if ([] !== $parts) {
                    continue;
                }

                // a single oversized chunk is cut instead of answering without source
                $chunk = ['text' => mb_substr($chunk['text'], 0, $budget * 4), 'token_count' => 0];
                $tokens = self::tokens($chunk);
            }

            $budget -= $tokens;
            $parts[$id] = [$candidate['position'] => $chunk['text']];
        }

        // pass 2: neighbours, nearest first
        for ($distance = 1; $distance <= $neighbours; ++$distance) {
            foreach (array_keys($parts) as $id) {
                foreach ([$candidates[$id]['position'] - $distance, $candidates[$id]['position'] + $distance] as $position) {
                    $chunk = $windows[(int)$id][$position] ?? null;

                    if (null === $chunk || isset($parts[$id][$position]) || self::tokens($chunk) > $budget) {
                        continue;
                    }

                    $budget -= self::tokens($chunk);
                    $parts[$id][$position] = $chunk['text'];
                }
            }
        }

        $sources = [];

        foreach ($parts as $id => $texts) {
            ksort($texts);
            $text = '';
            $previous = null;

            foreach ($texts as $position => $chunkText) {
                // consecutive chunks overlap by a few tokens: plain concatenation is good enough for the model
                $text .= (null === $previous ? '' : ($position === $previous + 1 ? "\n" : "\n[…]\n")) . trim($chunkText);
                $previous = $position;
            }

            $sources[] = ['number' => \count($sources) + 1, 'id' => (string)$id, 'title' => $candidates[$id]['title'], 'url' => $candidates[$id]['url'], 'text' => $text];
        }

        return $sources;
    }

    /**
     * @param array{text: string, token_count?: int} $chunk
     */
    private static function tokens(array $chunk): int
    {
        // token_count of the built-in tokenizer; otherwise ~4 characters per token
        return max((int)($chunk['token_count'] ?? 0), (int)ceil(mb_strlen($chunk['text']) / 4));
    }
}
