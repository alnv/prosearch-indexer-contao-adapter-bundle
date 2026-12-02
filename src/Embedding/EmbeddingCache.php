<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Embedding;

use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\ParameterType;

/**
 * Embedding cache tl_ps_embedding: one vector per chunk text (sha256 = tl_indices_chunks.hash),
 * model and dimensions, stored as binary float32. Unchanged chunks are never paid twice, also not
 * when an index is rebuilt.
 */
class EmbeddingCache
{
    public const string TABLE = 'tl_ps_embedding';

    private const int BATCH = 500;

    public function __construct(private readonly Connection $connection)
    {
    }

    /**
     * Cached vectors of the given hashes; marks them as used (orphan cleanup).
     *
     * @param list<string> $hashes
     *
     * @return array<string, list<float>> hash => vector
     */
    public function fetch(array $hashes, string $model, int $dimensions): array
    {
        $hashes = array_values(array_unique(array_filter($hashes, static fn(string $h): bool => 64 === \strlen($h))));
        $result = [];

        foreach (array_chunk($hashes, self::BATCH) as $batch) {
            $rows = $this->connection->fetchAllAssociative(
                'SELECT hash, vector FROM ' . self::TABLE . ' WHERE model=? AND dimensions=? AND hash IN (?)',
                [$model, $dimensions, $batch],
                [ParameterType::STRING, ParameterType::INTEGER, ArrayParameterType::STRING],
            );

            foreach ($rows as $row) {
                $vector = VectorMath::unpack((string)$row['vector']);

                if (\count($vector) === $dimensions) {
                    $result[(string)$row['hash']] = $vector;
                }
            }

            if ([] !== $rows) {
                $this->connection->executeStatement(
                    'UPDATE ' . self::TABLE . ' SET last_used=? WHERE model=? AND dimensions=? AND hash IN (?)',
                    [time(), $model, $dimensions, array_column($rows, 'hash')],
                    [ParameterType::INTEGER, ParameterType::STRING, ParameterType::INTEGER, ArrayParameterType::STRING],
                );
            }
        }

        return $result;
    }

    /**
     * @param array<string, array{vector: list<float>, tokens: int}> $entries hash => vector + tokens billed for the text
     */
    public function store(array $entries, string $model, int $dimensions): void
    {
        $now = time();

        foreach (array_chunk($entries, 100, true) as $batch) {
            $placeholders = [];
            $values = [];
            $types = [];

            foreach ($batch as $hash => $entry) {
                $placeholders[] = '(?, ?, ?, ?, ?, ?, ?)';
                array_push($values, $now, (string)$hash, $model, $dimensions, VectorMath::pack($entry['vector']), max(0, (int)$entry['tokens']), $now);
                array_push($types, ParameterType::INTEGER, ParameterType::STRING, ParameterType::STRING, ParameterType::INTEGER, ParameterType::BINARY, ParameterType::INTEGER, ParameterType::INTEGER);
            }

            $this->connection->executeStatement(
                'INSERT INTO ' . self::TABLE . ' (tstamp, hash, model, dimensions, vector, token_count, last_used) VALUES ' . implode(', ', $placeholders)
                . ' ON DUPLICATE KEY UPDATE vector=VALUES(vector), token_count=VALUES(token_count), last_used=VALUES(last_used)',
                $values,
                $types,
            );
        }
    }

    /**
     * Removes vectors whose text no longer occurs in any chunk and that were not used for $days days.
     */
    public function deleteOrphans(int $days, ?int $now = null): int
    {
        if ($days <= 0) {
            return 0;
        }

        return $this->connection->executeStatement(
            'DELETE e FROM ' . self::TABLE . ' e LEFT JOIN ' . IndicesRepository::CHUNK_TABLE . ' c ON c.hash=e.hash WHERE c.id IS NULL AND e.last_used<?',
            [($now ?? time()) - $days * 86400],
        );
    }

    /**
     * Local key figures for the back end and "prosearch:index:status".
     *
     * @return array{chunks: int, chunk_tokens: int, embedded: int, missing: int, missing_tokens: int, cached: int, cached_tokens: int, token_ratio: float|null}
     */
    public function statistics(string $model, int $dimensions): array
    {
        $chunks = $this->connection->fetchAssociative(
            'SELECT COUNT(DISTINCT c.hash) AS chunks, COALESCE(SUM(c.token_count), 0) AS tokens FROM ' . IndicesRepository::CHUNK_TABLE . ' c'
            . ' INNER JOIN ' . IndicesRepository::TABLE . " i ON i.id=c.pid AND i.state='active'",
        ) ?: [];

        // distinct texts with/without cached vector (a text shared by several documents is paid once)
        $coverage = $this->connection->fetchAssociative(
            'SELECT SUM(e.id IS NOT NULL) AS embedded, SUM(e.id IS NULL) AS missing, COALESCE(SUM(CASE WHEN e.id IS NULL THEN t.tokens ELSE 0 END), 0) AS missing_tokens,'
            . ' COALESCE(SUM(CASE WHEN e.id IS NOT NULL THEN t.tokens ELSE 0 END), 0) AS embedded_estimate, COALESCE(SUM(e.token_count), 0) AS embedded_real'
            . ' FROM (SELECT c.hash, MAX(c.token_count) AS tokens FROM ' . IndicesRepository::CHUNK_TABLE . ' c INNER JOIN ' . IndicesRepository::TABLE . " i ON i.id=c.pid AND i.state='active' GROUP BY c.hash) t"
            . ' LEFT JOIN ' . self::TABLE . ' e ON e.hash=t.hash AND e.model=? AND e.dimensions=?',
            [$model, $dimensions],
        ) ?: [];

        $cached = $this->connection->fetchAssociative(
            'SELECT COUNT(*) AS cached, COALESCE(SUM(token_count), 0) AS tokens FROM ' . self::TABLE . ' WHERE model=? AND dimensions=?',
            [$model, $dimensions],
        ) ?: [];

        $estimate = (int)($coverage['embedded_estimate'] ?? 0);
        $real = (int)($coverage['embedded_real'] ?? 0);

        return [
            'chunks' => (int)($chunks['chunks'] ?? 0),
            'chunk_tokens' => (int)($chunks['tokens'] ?? 0),
            'embedded' => (int)($coverage['embedded'] ?? 0),
            'missing' => (int)($coverage['missing'] ?? 0),
            'missing_tokens' => (int)($coverage['missing_tokens'] ?? 0),
            'cached' => (int)($cached['cached'] ?? 0),
            'cached_tokens' => (int)($cached['tokens'] ?? 0),
            // tokens billed by the provider per token of the built-in tokenizer (null: no data yet)
            'token_ratio' => $estimate > 1000 && $real > 0 ? round($real / $estimate, 3) : null,
        ];
    }
}
