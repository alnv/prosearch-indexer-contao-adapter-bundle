<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Stats;

use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionResult;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\HttpFunctionRepository;
use Doctrine\DBAL\Connection;

/**
 * Log of the data source requests (tl_search_function_log): decision of the model, result, duration and the
 * clicks on the result links. The arguments are only stored as hash (they may contain parts of the query).
 *
 * Clicks are counted with a signed token (id + HMAC) for CLICK_WINDOW seconds.
 */
class FunctionLogRepository
{
    public const string TABLE = 'tl_search_function_log';
    public const int CLICK_WINDOW = 86400;
    public const array ERROR_STATES = ['invalid_arguments', 'error', 'credit', 'rate_limit'];

    public function __construct(
        private readonly Connection $connection,
        private readonly string     $secret = '',
        private readonly int        $retentionDays = 0,
    )
    {
    }

    /**
     * @return int|null id, null without table
     */
    public function log(FunctionResult $result, int $module, int $root, string $keyword, int $duration, ?int $now = null): ?int
    {
        $state = $result->hasItems() ? 'called' : ($result->reason ?: 'empty');

        try {
            $this->connection->insert(self::TABLE, [
                'tstamp' => $now ?? time(),
                'module' => max(0, $module),
                'root' => max(0, $root),
                'keyword' => mb_substr($keyword, 0, 255),
                'function' => mb_substr($result->function, 0, 64),
                'state' => mb_substr($state, 0, 24),
                'args_hash' => '' !== $result->function ? hash('sha256', $result->function . "\0" . json_encode($result->arguments)) : '',
                'items' => min(65535, \count($result->items)),
                'cached' => $result->cached ? '1' : '',
                'duration' => max(0, $duration),
            ]);
        } catch (\Throwable) {
            return null;
        }

        return (int)$this->connection->lastInsertId();
    }

    public function clickToken(int $id): string
    {
        return $id . '.' . substr(hash_hmac('sha256', 'prosearch_function_' . $id, $this->secret), 0, 32);
    }

    /**
     * Counts a click on a result link of a logged request.
     */
    public function click(string $token, ?int $now = null): bool
    {
        if (!preg_match('/^(\d+)\.([a-f0-9]{32})$/', $token, $match) || !hash_equals($this->clickToken((int)$match[1]), $token)) {
            return false;
        }

        try {
            return (bool)$this->connection->executeStatement(
                'UPDATE ' . self::TABLE . " SET clicks=LEAST(clicks+1, 65535) WHERE id=? AND state='called' AND tstamp>=?",
                [(int)$match[1], ($now ?? time()) - self::CLICK_WINDOW],
            );
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * @return array{requests: int, called: int, empty: int, no_function: int, errors: int, cached: int, clicks: int, clicked: int, avg_duration: int, first: int}
     */
    public function totals(?int $start, int $end): array
    {
        [$where, $params] = $this->range($start, $end);
        $errors = "'" . implode("', '", self::ERROR_STATES) . "'";

        try {
            $row = $this->connection->fetchAssociative(
                "SELECT COUNT(*) AS requests, SUM(state='called') AS called, SUM(state='empty') AS empty, SUM(state='no_function') AS no_function,"
                . " SUM(state IN ($errors)) AS errors, SUM(cached='1') AS cached, SUM(clicks) AS clicks, SUM(clicks>0) AS clicked,"
                . " AVG(CASE WHEN cached='' AND function<>'' THEN duration END) AS avg_duration, MIN(tstamp) AS first"
                . ' FROM ' . self::TABLE . ' WHERE ' . $where,
                $params,
            ) ?: [];
        } catch (\Throwable) {
            $row = [];
        }

        $totals = [];

        foreach (['requests', 'called', 'empty', 'no_function', 'errors', 'cached', 'clicks', 'clicked', 'avg_duration', 'first'] as $key) {
            $totals[$key] = (int)round((float)($row[$key] ?? 0));
        }

        return $totals;
    }

    /**
     * Per data source: calls, with results, empty, errors, clicks, average entries and duration.
     *
     * @return list<array{function: string, title: string, calls: int, called: int, empty: int, errors: int, cached: int, clicks: int, clicked: int, avg_items: float, avg_duration: int}>
     */
    public function byFunction(?int $start, int $end): array
    {
        [$where, $params] = $this->range($start, $end, 'l.');
        $errors = "'" . implode("', '", self::ERROR_STATES) . "'";

        try {
            $rows = $this->connection->fetchAllAssociative(
                "SELECT l.function, MAX(f.title) AS title, COUNT(*) AS calls, SUM(l.state='called') AS called, SUM(l.state='empty') AS empty,"
                . " SUM(l.state IN ($errors)) AS errors, SUM(l.cached='1') AS cached, SUM(l.clicks) AS clicks, SUM(l.clicks>0) AS clicked,"
                . " AVG(CASE WHEN l.state='called' THEN l.items END) AS avg_items, AVG(CASE WHEN l.cached='' THEN l.duration END) AS avg_duration"
                . ' FROM ' . self::TABLE . ' l LEFT JOIN ' . HttpFunctionRepository::TABLE . ' f ON f.name=l.function'
                . " WHERE $where AND l.function<>'' GROUP BY l.function ORDER BY calls DESC",
                $params,
            );
        } catch (\Throwable) {
            try {
                // tl_ps_function missing: same without titles
                $rows = $this->connection->fetchAllAssociative(
                    "SELECT l.function, '' AS title, COUNT(*) AS calls, SUM(l.state='called') AS called, SUM(l.state='empty') AS empty,"
                    . " SUM(l.state IN ($errors)) AS errors, SUM(l.cached='1') AS cached, SUM(l.clicks) AS clicks, SUM(l.clicks>0) AS clicked,"
                    . " AVG(CASE WHEN l.state='called' THEN l.items END) AS avg_items, AVG(CASE WHEN l.cached='' THEN l.duration END) AS avg_duration"
                    . ' FROM ' . self::TABLE . " l WHERE $where AND l.function<>'' GROUP BY l.function ORDER BY calls DESC",
                    $params,
                );
            } catch (\Throwable) {
                return [];
            }
        }

        return array_map(static fn(array $row): array => [
            'function' => (string)$row['function'],
            'title' => (string)($row['title'] ?? ''),
            'calls' => (int)$row['calls'],
            'called' => (int)$row['called'],
            'empty' => (int)$row['empty'],
            'errors' => (int)$row['errors'],
            'cached' => (int)$row['cached'],
            'clicks' => (int)$row['clicks'],
            'clicked' => (int)$row['clicked'],
            'avg_items' => round((float)($row['avg_items'] ?? 0), 1),
            'avg_duration' => (int)round((float)($row['avg_duration'] ?? 0)),
        ], $rows);
    }

    /**
     * Search terms that led to a data source call, most frequent first.
     *
     * @return list<array{keyword: string, function: string, calls: int, clicks: int}>
     */
    public function topTerms(?int $start, int $end, int $limit = 10): array
    {
        [$where, $params] = $this->range($start, $end);

        try {
            $rows = $this->connection->fetchAllAssociative(
                'SELECT keyword, function, COUNT(*) AS calls, SUM(clicks) AS clicks FROM ' . self::TABLE
                . " WHERE $where AND function<>'' GROUP BY keyword, function ORDER BY calls DESC, MAX(tstamp) DESC LIMIT " . max(1, min(100, $limit)),
                $params,
            );
        } catch (\Throwable) {
            return [];
        }

        return array_map(static fn(array $row): array => ['keyword' => (string)$row['keyword'], 'function' => (string)$row['function'], 'calls' => (int)$row['calls'], 'clicks' => (int)$row['clicks']], $rows);
    }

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
    private function range(?int $start, int $end, string $alias = ''): array
    {
        return null === $start ? [$alias . 'tstamp < ?', [$end]] : [$alias . 'tstamp >= ? AND ' . $alias . 'tstamp < ?', [$start, $end]];
    }
}
