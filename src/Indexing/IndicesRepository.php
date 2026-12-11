<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Indexing;

use Alnv\ProSearchIndexerContaoAdapterBundle\Chunking\TextChunker;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\DBAL\ParameterType;

class IndicesRepository
{
    public const string TABLE = 'tl_indices';
    public const string CHUNK_TABLE = 'tl_indices_chunks';

    private const int CHUNK_INSERT_BATCH = 50;

    public function __construct(
        private readonly Connection  $connection,
        private readonly TextChunker $chunker,
    )
    {
    }

    public function getChunker(): TextChunker
    {
        return $this->chunker;
    }

    public function save(IndexDocument $document): SaveResult
    {
        $urlHash = IndexDocument::urlHash($document->url);
        $contentHash = null !== $document->text ? hash('sha256', $document->text) : null;

        try {
            return $this->saveDocument($document, $urlHash, $contentHash);
        } catch (UniqueConstraintViolationException) {
            // another process inserted the same URL in the meantime: store as update of that record
            return $this->saveDocument($document, $urlHash, $contentHash);
        }
    }

    private function saveDocument(IndexDocument $document, string $urlHash, ?string $contentHash): SaveResult
    {
        $chunks = null;

        return $this->connection->transactional(function (Connection $connection) use ($document, $urlHash, &$chunks, &$contentHash): SaveResult {
            $row = $connection->fetchAssociative(
                'SELECT id, settings, state, checksum, content_hash, title, description, images, chunk_count FROM ' . self::TABLE . ' WHERE url_hash=? ORDER BY id LIMIT 1 FOR UPDATE',
                [$urlHash],
            );

            $settings = $row ? self::deserialize($row['settings']) : [];

            if (\in_array('preventIndex', $settings, true)) {
                return new SaveResult(SaveResult::PREVENTED, (int)$row['id']);
            }

            $metadata = $document->metadataForChecksum();

            if ($row && \in_array('preventIndexMetadata', $settings, true)) {
                $metadata['title'] = (string)$row['title'];
                $metadata['description'] = (string)$row['description'];
                $metadata['images'] = self::deserialize($row['images']);
            }

            // text unchanged (null): keep the stored text and chunks
            $contentHash ??= $row ? (string)$row['content_hash'] : hash('sha256', '');
            $checksum = IndexDocument::checksum($metadata, $contentHash);

            if ($row && States::ACTIVE === $row['state'] && $checksum === $row['checksum']) {
                return new SaveResult(SaveResult::UNCHANGED, (int)$row['id'], (int)$row['chunk_count']);
            }

            $textChanged = null !== $document->text && (!$row || $contentHash !== $row['content_hash'] || (0 === (int)$row['chunk_count'] && '' !== trim($document->text)));

            if ($textChanged) {
                $chunks = iterator_to_array($this->chunker->chunk($document->text), false);
            }

            $data = [
                'tstamp' => time(),
                'url' => $document->url,
                'url_hash' => $urlHash,
                'domain' => $document->domain,
                'doc_type' => $document->docType,
                'language' => $document->language,
                'pageId' => $document->pageId,
                'rootId' => $document->rootId,
                'title' => $metadata['title'],
                'description' => $metadata['description'],
                'images' => serialize(array_values($metadata['images'])),
                'types' => serialize(array_values($document->types)),
                'strong' => serialize(array_values($document->strong)),
                'headings' => serialize($document->headings + IndexDocument::emptyHeadings()),
                'origin_url' => $document->originUrl,
                'protected' => $document->protected ? '1' : '',
                'groups' => serialize(array_values($document->groups)),
                'state' => States::ACTIVE,
                'checksum' => $checksum,
                'content_hash' => $contentHash,
                'source_hash' => $document->sourceHash,
                'sync_status' => SyncStatus::PENDING,
                'sync_attempts' => 0,
                'sync_error' => '',
                'sync_next_at' => 0,
            ];

            if (null !== $document->text) {
                $data['text'] = $document->text;
            }

            if (null !== $chunks) {
                $data['chunk_count'] = \count($chunks);
                // new chunks: the vectors in the search index no longer match (backfill transfers them again)
                $data['embedding_status'] = '';
            }

            if ($row) {
                $id = (int)$row['id'];
                $this->update($connection, $id, $data);
            } else {
                $id = $this->insert($connection, $data + ['revision' => 1, 'settings' => serialize([])]);
            }

            if (null !== $chunks) {
                $this->replaceChunks($connection, $id, $chunks);
            }

            return new SaveResult($row ? SaveResult::UPDATED : SaveResult::CREATED, $id, null !== $chunks ? \count($chunks) : (int)($row['chunk_count'] ?? 0), null !== $chunks);
        });
    }

    public function findSourceState(string $url): ?array
    {
        $row = $this->connection->fetchAssociative(
            'SELECT id, source_hash, content_hash, state FROM ' . self::TABLE . ' WHERE url_hash=? AND url=? ORDER BY id LIMIT 1',
            [IndexDocument::urlHash($url), $url],
        );

        if (!$row) {
            return null;
        }

        return ['id' => (int)$row['id'], 'source_hash' => (string)$row['source_hash'], 'content_hash' => (string)$row['content_hash'], 'state' => (string)$row['state']];
    }

    public function markDeletedByUrl(string $url): bool
    {
        $row = $this->connection->fetchAssociative('SELECT id, settings FROM ' . self::TABLE . ' WHERE url_hash=? AND url=? ORDER BY id LIMIT 1', [IndexDocument::urlHash($url), $url]);

        if (!$row || array_intersect(['preventIndex', 'preventIndexMetadata'], self::deserialize($row['settings']))) {
            return false;
        }

        $this->markDeleted([(int)$row['id']]);

        return true;
    }

    public function markDeleted(array $ids): int
    {
        if ([] === $ids) {
            return 0;
        }

        return $this->connection->transactional(function (Connection $connection) use ($ids): int {
            $count = $connection->executeStatement(
                'UPDATE ' . self::TABLE . ' SET state=?, revision=revision+1, sync_status=?, sync_attempts=0, sync_error=?, sync_next_at=0, chunk_count=0, tstamp=? WHERE id IN (?)',
                [States::DELETE, SyncStatus::PENDING, '', time(), $ids],
                [4 => ArrayParameterType::INTEGER],
            );

            $connection->executeStatement('DELETE FROM ' . self::CHUNK_TABLE . ' WHERE pid IN (?)', [$ids], [ArrayParameterType::INTEGER]);

            return $count;
        });
    }

    public function markAllDeleted(): int
    {
        $ids = [];

        foreach ($this->connection->iterateAssociative('SELECT id, settings FROM ' . self::TABLE . ' WHERE state<>?', [States::DELETE]) as $row) {
            if (!array_intersect(['preventIndex', 'preventIndexMetadata'], self::deserialize($row['settings']))) {
                $ids[] = (int)$row['id'];
            }
        }

        $count = 0;

        foreach (array_chunk($ids, 1000) as $batch) {
            $count += $this->markDeleted($batch);
        }

        return $count;
    }

    public function requeue(array $ids, bool $resetTarget = false): int
    {
        if ([] === $ids) {
            return 0;
        }

        return $this->connection->executeStatement(
            'UPDATE ' . self::TABLE . ' SET revision=revision+1, sync_status=?, sync_attempts=0, sync_error=?, sync_next_at=0' . ($resetTarget ? ", synced_index=''" : '') . ' WHERE id IN (?)',
            [SyncStatus::PENDING, '', $ids],
            [2 => ArrayParameterType::INTEGER],
        );
    }

    public function updateContent(int $id, string $text, array $strong, array $headings): void
    {
        $chunks = iterator_to_array($this->chunker->chunk($text), false);

        $this->connection->transactional(function (Connection $connection) use ($id, $text, $strong, $headings, $chunks): void {
            $contentHash = hash('sha256', $text);
            $this->update($connection, $id, [
                'text' => $text,
                'strong' => serialize(array_values($strong)),
                'headings' => serialize($headings + IndexDocument::emptyHeadings()),
                'content_hash' => $contentHash,
                // forces a new comparison on the next crawl
                'checksum' => '',
                'chunk_count' => \count($chunks),
                'embedding_status' => '',
                'sync_status' => SyncStatus::PENDING,
                'sync_attempts' => 0,
                'sync_error' => '',
                'sync_next_at' => 0,
                'tstamp' => time(),
            ]);
            $this->replaceChunks($connection, $id, $chunks);
        });
    }

    public function fetchChunks(array $ids): array
    {
        if ([] === $ids) {
            return [];
        }

        $result = [];
        $rows = $this->connection->iterateAssociative(
            'SELECT pid, sorting, text, token_count, hash FROM ' . self::CHUNK_TABLE . ' WHERE pid IN (?) ORDER BY pid, sorting',
            [$ids],
            [ArrayParameterType::INTEGER],
        );

        foreach ($rows as $row) {
            $result[(int)$row['pid']][] = ['text' => (string)$row['text'], 'position' => (int)$row['sorting'], 'token_count' => (int)$row['token_count'], 'hash' => (string)$row['hash']];
        }

        return $result;
    }

    public function fetchChunkWindows(array $positions, int $neighbours = 0): array
    {
        if ([] === $positions) {
            return [];
        }

        $where = [];
        $params = [];

        foreach ($positions as $id => $position) {
            $where[] = '(c.pid=? AND c.sorting BETWEEN ? AND ?)';
            array_push($params, (int)$id, max(0, (int)$position - $neighbours), (int)$position + $neighbours);
        }

        $rows = $this->connection->iterateAssociative(
            'SELECT c.pid, c.sorting, c.text, c.token_count FROM ' . self::CHUNK_TABLE . ' c INNER JOIN ' . self::TABLE . " i ON i.id=c.pid AND i.state='active' WHERE " . implode(' OR ', $where) . ' ORDER BY c.pid, c.sorting',
            $params,
        );
        $result = [];

        foreach ($rows as $row) {
            $result[(int)$row['pid']][(int)$row['sorting']] = ['text' => (string)$row['text'], 'position' => (int)$row['sorting'], 'token_count' => (int)$row['token_count']];
        }

        return $result;
    }

    public function setEmbeddingStatus(array $states): void
    {
        foreach (array_keys(array_flip(array_values($states))) as $state) {
            $ids = array_keys(array_filter($states, static fn(string $s): bool => $s === (string)$state));

            foreach (array_chunk($ids, 500) as $batch) {
                $this->connection->executeStatement(
                    'UPDATE ' . self::TABLE . ' SET embedding_status=? WHERE id IN (?)',
                    [(string)$state, $batch],
                    [ParameterType::STRING, ArrayParameterType::INTEGER],
                );
            }
        }
    }

    public function findPendingEmbeddings(int $limit = 500, ?int $rootId = null): array
    {
        return array_map('intval', $this->connection->fetchFirstColumn(
            'SELECT id FROM ' . self::TABLE . " WHERE embedding_status='pending' AND state=? AND sync_status=?" . (null !== $rootId ? ' AND rootId=' . (int)$rootId : '') . ' ORDER BY id LIMIT ' . max(1, $limit),
            [States::ACTIVE, SyncStatus::DONE],
        ));
    }

    /**
     * Transferred documents with chunks whose vectors are not (completely) in the search index: pending or
     * transferred while the semantic search had no API key yet.
     *
     * @return list<int>
     */
    public function findDocumentsWithoutVectors(int $limit = 500): array
    {
        return array_map('intval', $this->connection->fetchFirstColumn(
            'SELECT id FROM ' . self::TABLE . " WHERE embedding_status<>'done' AND chunk_count>0 AND state=? AND sync_status=? ORDER BY id LIMIT " . max(1, $limit),
            [States::ACTIVE, SyncStatus::DONE],
        ));
    }

    public function countPendingEmbeddings(): int
    {
        return (int)$this->connection->fetchOne('SELECT COUNT(*) FROM ' . self::TABLE . " WHERE embedding_status='pending' AND state=?", [States::ACTIVE]);
    }

    public function deleteOrphanedChunks(): int
    {
        return $this->connection->executeStatement(
            'DELETE c FROM ' . self::CHUNK_TABLE . ' c LEFT JOIN ' . self::TABLE . ' i ON i.id=c.pid WHERE i.id IS NULL',
        );
    }

    public function replaceChunks(Connection $connection, int $id, array $chunks): void
    {
        $connection->executeStatement('DELETE FROM ' . self::CHUNK_TABLE . ' WHERE pid=?', [$id]);
        $now = time();

        foreach (array_chunk($chunks, self::CHUNK_INSERT_BATCH) as $batch) {
            $placeholders = [];
            $values = [];

            foreach ($batch as $chunk) {
                $placeholders[] = '(?, ?, ?, ?, ?, ?, ?, ?)';
                array_push($values, $id, $now, $chunk->position, $chunk->text, $chunk->tokenCount, $chunk->startOffset, $chunk->endOffset, $chunk->getHash());
            }

            $connection->executeStatement(
                'INSERT INTO ' . self::CHUNK_TABLE . ' (pid, tstamp, sorting, text, token_count, start_offset, end_offset, hash) VALUES ' . implode(', ', $placeholders),
                $values,
            );
        }
    }

    private function insert(Connection $connection, array $data): int
    {
        $columns = implode(', ', array_map($connection->quoteIdentifier(...), array_keys($data)));
        $connection->executeStatement('INSERT INTO ' . self::TABLE . ' (' . $columns . ') VALUES (' . implode(', ', array_fill(0, \count($data), '?')) . ')', array_values($data));

        return (int)$connection->lastInsertId();
    }

    private function update(Connection $connection, int $id, array $data): void
    {
        $assignments = [];

        foreach (array_keys($data) as $column) {
            $assignments[] = $connection->quoteIdentifier($column) . '=?';
        }

        $connection->executeStatement(
            'UPDATE ' . self::TABLE . ' SET ' . implode(', ', $assignments) . ', revision=revision+1 WHERE id=?',
            [...array_values($data), $id],
        );
    }

    public static function deserialize(mixed $value): array
    {
        if (\is_array($value)) {
            return array_values(array_map('strval', array_filter($value, 'is_scalar')));
        }

        if (!\is_string($value) || '' === $value || !str_starts_with($value, 'a:')) {
            return [];
        }

        $data = @unserialize($value, ['allowed_classes' => false]);

        return \is_array($data) ? array_values(array_map('strval', array_filter($data, 'is_scalar'))) : [];
    }
}