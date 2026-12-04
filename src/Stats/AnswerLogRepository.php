<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Stats;

use Doctrine\DBAL\Connection;

/**
 * Log of the AI answers (tl_search_answer_log) and the thumbs up/down of the visitors.
 *
 * Visitors rate an answer with a signed token (id + HMAC), never with the plain id, so nobody can rate
 * foreign answers. A rating can be changed for RATING_WINDOW seconds.
 */
class AnswerLogRepository
{
    public const string TABLE = 'tl_search_answer_log';
    public const int RATING_WINDOW = 86400;
    public const int UP = 1;
    public const int DOWN = -1;

    public function __construct(
        private readonly Connection $connection,
        private readonly string     $secret = '',
        private readonly int        $retentionDays = 0,
    )
    {
    }

    /**
     * @param array{module?: int, root?: int, keyword?: string, language?: string, state: string, cached?: bool, sources?: int, citations?: list<int>, prompt_tokens?: int, completion_tokens?: int, model?: string, duration?: int} $entry
     *
     * @return int|null id, null if the table does not exist yet
     */
    public function log(array $entry, ?int $now = null): ?int
    {
        try {
            $this->connection->insert(self::TABLE, [
                'tstamp' => $now ?? time(),
                'module' => max(0, (int)($entry['module'] ?? 0)),
                'root' => max(0, (int)($entry['root'] ?? 0)),
                'keyword' => mb_substr((string)($entry['keyword'] ?? ''), 0, 255),
                'language' => mb_substr((string)($entry['language'] ?? ''), 0, 16),
                'state' => mb_substr($entry['state'], 0, 16),
                'cached' => ($entry['cached'] ?? false) ? '1' : '',
                'sources' => max(0, (int)($entry['sources'] ?? 0)),
                'citations' => mb_substr(implode(',', array_map('intval', $entry['citations'] ?? [])), 0, 255),
                'prompt_tokens' => max(0, (int)($entry['prompt_tokens'] ?? 0)),
                'completion_tokens' => max(0, (int)($entry['completion_tokens'] ?? 0)),
                'model' => mb_substr((string)($entry['model'] ?? ''), 0, 64),
                'duration' => max(0, (int)($entry['duration'] ?? 0)),
            ]);
        } catch (\Throwable) {
            return null; // database not updated yet: answers work without statistics
        }

        return (int)$this->connection->lastInsertId();
    }

    /**
     * Token for the thumbs up/down of an answer.
     */
    public function feedbackToken(int $id): string
    {
        return $id . '.' . substr(hash_hmac('sha256', 'prosearch_answer_' . $id, $this->secret), 0, 32);
    }

    /**
     * @param int $rating self::UP, self::DOWN or 0 (withdrawn)
     *
     * @return bool the rating was stored
     */
    public function rate(string $token, int $rating, ?int $now = null): bool
    {
        if (!\in_array($rating, [self::UP, self::DOWN, 0], true) || !preg_match('/^(\d+)\.([a-f0-9]{32})$/', $token, $match)) {
            return false;
        }

        $id = (int)$match[1];

        if (!hash_equals($this->feedbackToken($id), $token)) {
            return false;
        }

        $now ??= time();

        try {
            return (bool)$this->connection->executeStatement(
                'UPDATE ' . self::TABLE . " SET rating=?, rated_at=? WHERE id=? AND state='answered' AND tstamp>=?",
                [$rating, 0 === $rating ? 0 : $now, $id, $now - self::RATING_WINDOW],
            );
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * @return array{requests: int, answered: int, no_answer: int, errors: int, cached: int, up: int, down: int, prompt_tokens: int, completion_tokens: int, avg_duration: int}
     */
    public function totals(?int $start, int $end): array
    {
        [$where, $params] = $this->range($start, $end);

        try {
            $row = $this->connection->fetchAssociative(
                'SELECT COUNT(*) AS requests,'
                . " SUM(state='answered') AS answered,"
                . " SUM(state IN ('no_answer', 'no_sources')) AS no_answer,"
                . " SUM(state IN ('credit', 'rate_limit', 'auth', 'unavailable')) AS errors,"
                . " SUM(cached='1') AS cached, SUM(rating=1) AS up, SUM(rating=-1) AS down,"
                . ' SUM(prompt_tokens) AS prompt_tokens, SUM(completion_tokens) AS completion_tokens,'
                . " AVG(CASE WHEN state='answered' AND cached='' THEN duration END) AS avg_duration"
                . ' FROM ' . self::TABLE . ' WHERE ' . $where,
                $params,
            ) ?: [];
        } catch (\Throwable) {
            $row = [];
        }

        $totals = [];

        foreach (['requests', 'answered', 'no_answer', 'errors', 'cached', 'up', 'down', 'prompt_tokens', 'completion_tokens', 'avg_duration'] as $key) {
            $totals[$key] = (int)round((float)($row[$key] ?? 0));
        }

        return $totals;
    }

    /**
     * Requested answers since $since (package recommendation): requests, served from the cache, billed
     * (requests with tokens, incl. "no answer"), their tokens and the first entry.
     *
     * @return array{requests: int, cached: int, billed: int, prompt_tokens: int, completion_tokens: int, first: int}
     */
    public function usageSince(int $since): array
    {
        try {
            $row = $this->connection->fetchAssociative(
                "SELECT COUNT(*) AS requests, SUM(cached='1') AS cached, SUM(prompt_tokens>0) AS billed, SUM(prompt_tokens) AS prompt_tokens,"
                . ' SUM(completion_tokens) AS completion_tokens, MIN(tstamp) AS first FROM ' . self::TABLE . ' WHERE tstamp>=?',
                [$since],
            ) ?: [];
        } catch (\Throwable) {
            $row = [];
        }

        return [
            'requests' => (int)($row['requests'] ?? 0),
            'cached' => (int)($row['cached'] ?? 0),
            'billed' => (int)($row['billed'] ?? 0),
            'prompt_tokens' => (int)($row['prompt_tokens'] ?? 0),
            'completion_tokens' => (int)($row['completion_tokens'] ?? 0),
            'first' => (int)($row['first'] ?? 0),
        ];
    }

    /**
     * Search terms whose answers were rated with thumbs down (or up), most ratings first.
     *
     * @return list<array{keyword: string, ratings: int, up: int, down: int, last: int}>
     */
    public function ratedTerms(?int $start, int $end, int $rating = self::DOWN, int $limit = 10): array
    {
        [$where, $params] = $this->range($start, $end);

        try {
            $rows = $this->connection->fetchAllAssociative(
                'SELECT keyword, SUM(rating=?) AS ratings, SUM(rating=1) AS up, SUM(rating=-1) AS down, MAX(tstamp) AS last FROM ' . self::TABLE
                . ' WHERE ' . $where . ' AND rating<>0 GROUP BY keyword HAVING ratings>0 ORDER BY ratings DESC, last DESC LIMIT ' . max(1, min(100, $limit)),
                [$rating, ...$params],
            );
        } catch (\Throwable) {
            return [];
        }

        return array_map(static fn(array $row): array => ['keyword' => (string)$row['keyword'], 'ratings' => (int)$row['ratings'], 'up' => (int)$row['up'], 'down' => (int)$row['down'], 'last' => (int)$row['last']], $rows);
    }

    /**
     * Deletes rows older than the retention of the search statistics (0 = keep).
     */
    public function purge(?int $now = null): int
    {
        if ($this->retentionDays <= 0) {
            return 0;
        }

        try {
            return (int)$this->connection->executeStatement('DELETE FROM ' . self::TABLE . ' WHERE tstamp < ?', [($now ?? time()) - $this->retentionDays * 86400]);
        } catch (\Throwable) {
            return 0;
        }
    }

    /**
     * @return array{0: string, 1: list<int>}
     */
    private function range(?int $start, int $end): array
    {
        return null === $start ? ['tstamp < ?', [$end]] : ['tstamp >= ? AND tstamp < ?', [$start, $end]];
    }
}
