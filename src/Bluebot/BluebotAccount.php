<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\ChatPricing;
use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\ChatSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingBlocker;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingCache;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingPricing;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingRecovery;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\PackageRecommender;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Alnv\ProSearchIndexerContaoAdapterBundle\Security\SecretBox;
use Alnv\ProSearchIndexerContaoAdapterBundle\Stats\AnswerLogRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Stats\SearchStatsRepository;
use Doctrine\DBAL\Connection;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class BluebotAccount
{
    public const int CACHE_TTL = 60;
    public const string WALLET = 'embedding';
    public const array PERIODS = ['7d', '30d', 'month', '12m'];

    public function __construct(
        private readonly EmbeddingSettings  $settings,
        private readonly BluebotSettings    $bluebot,
        private readonly BluebotClient      $client,
        private readonly WalletService      $wallet,
        private readonly EmbeddingCache     $embeddingCache,
        private readonly EmbeddingPricing   $pricing,
        private readonly PackageRecommender $recommender,
        private readonly EmbeddingRecovery  $recovery,
        private readonly EmbeddingBlocker   $blocker,
        private readonly IndicesRepository  $indices,
        private readonly LicenseProvider    $licenseProvider,
        private readonly SecretBox          $secretBox,
        private readonly Connection         $connection,
        private readonly ?CacheInterface    $cache = null,
        private readonly ?AnswerLogRepository $answerLog = null,
        private readonly ?ChatPricing       $chatPricing = null,
        private readonly ?ChatSettings      $chatSettings = null,
    )
    {
    }

    public function hasAccount(): bool
    {
        return '' !== $this->bluebot->getIndexingKey();
    }

    public function overview(bool $refresh = false): array
    {
        $connection = $this->bluebot->indexingConnection();
        $local = $this->localStatistics();
        $data = [
            'account' => $this->hasAccount(),
            'enabled' => $this->settings->isEnabled(),
            'search_key' => '' !== $this->bluebot->getSearchKey(),
            'separate_keys' => '' !== $this->bluebot->getSearchKey() && $this->bluebot->getSearchKey() !== $this->bluebot->getIndexingKey(),
            'unreadable_key' => $this->bluebot->hasUnreadableKey(),
            'blocked' => $this->settings->getBlockedReason(),
            'blocked_message' => $this->settings->getBlockedMessage(),
            'blocked_at' => $this->settings->getBlockedAt() ?: null,
            'model' => $this->settings->getModel(),
            'dimensions' => $this->settings->getDimensions(),
            'api_url' => $this->bluebot->getApiUrl(),
            'local' => $local,
            'errors' => [],
        ];

        if (!$this->hasAccount()) {
            return $data;
        }

        $data = array_replace($data, $this->wallet->overview($connection, $refresh));

        if ($refresh) {
            $this->pricing->forget();
        }

        $data['price'] = ['per_million' => $this->pricing->getPricePerMillion(), 'currency' => $this->pricing->getCurrency()];
        $data['recommendation'] = $this->recommendation($data['packages'], (float)($data['wallet']['available'] ?? 0), $local, $refresh);

        return $data;
    }
    
    public function usage(string $period, bool $refresh = false): array
    {
        if (!\in_array($period, self::PERIODS, true)) {
            throw new \InvalidArgumentException('Unknown period.');
        }

        $tz = new \DateTimeZone('UTC');
        $to = new \DateTimeImmutable('tomorrow', $tz);
        $from = match ($period) {
            '7d' => new \DateTimeImmutable('-6 days midnight', $tz),
            '30d' => new \DateTimeImmutable('-29 days midnight', $tz),
            'month' => new \DateTimeImmutable('first day of this month midnight', $tz),
            '12m' => new \DateTimeImmutable('first day of -11 months midnight', $tz),
        };

        $query = ['model' => $this->settings->getModel(), 'from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')];
        $connection = $this->bluebot->indexingConnection();
        // 12 months are shown per month: bluebot keeps single usage records only for the last months and
        // archives older ones as monthly totals, which group_by=month includes.
        $monthly = '12m' === $period;
        $rows = $this->cached('usage_' . ($monthly ? 'month' : 'day') . '_' . $period, $refresh, function () use ($connection, $query, $monthly): array {
            if (!$monthly) {
                return $this->client->usage($connection, $query + ['group_by' => 'day']);
            }

            try {
                return $this->client->usage($connection, $query + ['group_by' => 'month']);
            } catch (BluebotException $e) {
                if ('invalid_group_by' !== $e->getErrorCode()) {
                    throw $e;
                }

                // Older bluebot versions without group_by=month: sum the days per month.
                $byMonth = [];
                foreach ((array)($this->client->usage($connection, $query + ['group_by' => 'day'])['data'] ?? []) as $row) {
                    $month = substr((string)($row['day'] ?? ''), 0, 7);
                    $byMonth[$month] ??= ['month' => $month, 'requests' => 0, 'total_tokens' => 0, 'cost' => 0.0];
                    $byMonth[$month]['requests'] += (int)($row['requests'] ?? 0);
                    $byMonth[$month]['total_tokens'] += (int)($row['total_tokens'] ?? 0);
                    $byMonth[$month]['cost'] += (float)($row['cost'] ?? 0);
                }

                return ['data' => array_values($byMonth)];
            }
        });
        $keys = $this->cached('usage_key_' . $period, $refresh, fn(): array => $this->client->usage($connection, $query + ['group_by' => 'api_key']));

        $byBucket = [];

        foreach ((array)($rows['data'] ?? []) as $row) {
            $byBucket[(string)($row[$monthly ? 'month' : 'day'] ?? '')] = $row;
        }

        $series = [];
        $totals = ['requests' => 0, 'tokens' => 0, 'cost' => 0.0];

        for ($day = $from; $day < $to; $day = $day->modify($monthly ? '+1 month' : '+1 day')) {
            $row = $byBucket[$day->format($monthly ? 'Y-m' : 'Y-m-d')] ?? [];
            $series[] = ['day' => $day->format('Y-m-d'), 'requests' => (int)($row['requests'] ?? 0), 'tokens' => (int)($row['total_tokens'] ?? 0), 'cost' => (float)($row['cost'] ?? 0)];
            $totals['requests'] += (int)($row['requests'] ?? 0);
            $totals['tokens'] += (int)($row['total_tokens'] ?? 0);
            $totals['cost'] += (float)($row['cost'] ?? 0);
        }

        $ids = $this->keyIds();
        $split = ['indexing' => null, 'search' => null, 'other' => null];

        foreach ((array)($keys['data'] ?? []) as $row) {
            $id = (string)($row['api_key'] ?? $row['api_key_id'] ?? '');
            $part = match (true) {
                '' !== $ids['indexing'] && $id === $ids['indexing'] => 'indexing',
                '' !== $ids['search'] && $id === $ids['search'] => 'search',
                default => 'other',
            };
            $split[$part] ??= ['requests' => 0, 'tokens' => 0, 'cost' => 0.0];
            $split[$part]['requests'] += (int)($row['requests'] ?? 0);
            $split[$part]['tokens'] += (int)($row['total_tokens'] ?? 0);
            $split[$part]['cost'] += (float)($row['cost'] ?? 0);
        }

        $totals['cost'] = round($totals['cost'], 6);

        return [
            'period' => $period,
            'from' => $from->format('Y-m-d'),
            'to' => $to->modify('-1 day')->format('Y-m-d'),
            'granularity' => $monthly ? 'month' : 'day',
            'series' => $series,
            'totals' => $totals,
            'split' => $split,
            'split_available' => '' !== $ids['indexing'] || '' !== $ids['search'],
        ];
    }

    public function topups(?string $cursor = null, bool $refresh = false): array
    {
        return $this->wallet->topups($this->bluebot->indexingConnection(), $cursor, $refresh);
    }

    public function ledger(?string $cursor = null, bool $refresh = false): array
    {
        return $this->wallet->ledger($this->bluebot->indexingConnection(), $cursor, $refresh);
    }

    public function invoice(string $id): array
    {
        return $this->wallet->invoice($this->bluebot->indexingConnection(), $id);
    }

    public function createTopup(string $packageId, string $idempotencyKey): array
    {
        return $this->wallet->createTopup($this->bluebot->indexingConnection(), $packageId, $idempotencyKey);
    }

    /**
     * Status of a top-up; after "completed" the credit is refreshed and pending embeddings are queued again.
     */
    public function topupStatus(string $id): array
    {
        $topup = $this->wallet->topupStatus($this->bluebot->indexingConnection(), $id);

        if ('completed' === ($topup['status'] ?? '')) {
            if (EmbeddingSettings::BLOCKED_CREDIT === $this->settings->getBlockedReason()) {
                $this->blocker->clear();
            }

            $topup['catch_up'] = $this->recovery->run(true);
        }

        return $topup;
    }

    public function updateNotifications(array $settings): array
    {
        return $this->wallet->updateNotifications($this->bluebot->indexingConnection(), $settings);
    }

    public function register(array $profile): array
    {
        return $this->wallet->register($this->bluebot->anonymousConnection(), $profile);
    }

    public function resendVerification(string $email): array
    {
        return $this->wallet->resendVerification($this->bluebot->anonymousConnection(), $email);
    }

    /**
     * Verifies the registration code, stores the returned key (indexing/billing) encrypted, creates the
     * separate search key (scope inference:embedding) and enables embeddings.
     *
     * @return array{customer: array<string, mixed>, search_key: bool, message: string}
     */
    public function verify(#[\SensitiveParameter] string $token, string $host = ''): array
    {
        $result = $this->wallet->verify($this->bluebot->anonymousConnection(), $token);

        return ['customer' => (array)($result['customer'] ?? [])] + $this->connectKey((array)($result['api_key'] ?? []), $host);
    }

    /**
     * Existing account: bluebot sends a recovery code to the e-mail address.
     */
    public function recover(string $email): array
    {
        return $this->wallet->recover($this->bluebot->anonymousConnection(), $email);
    }

    /**
     * Exchanges the recovery code for a new API key of the existing account and stores it like after a
     * registration (encrypted indexing key, separate search key, embeddings enabled).
     *
     * @return array{search_key: bool, message: string}
     */
    public function confirmRecover(#[\SensitiveParameter] string $token, string $host = ''): array
    {
        $name = 'ProSearch' . ('' !== $host ? ' (' . mb_substr($host, 0, 80) . ')' : '');
        $result = $this->wallet->confirmRecover($this->bluebot->anonymousConnection(), $token, $name);

        return $this->connectKey((array)($result['api_key'] ?? []), $host);
    }

    /**
     * @param array<string, mixed> $apiKey
     *
     * @return array{search_key: bool, message: string}
     */
    private function connectKey(#[\SensitiveParameter] array $apiKey, string $host): array
    {
        $plain = (string)($apiKey['key'] ?? '');

        if ('' === $plain) {
            throw new BluebotException('bluebot did not return an API key.', 502, 'invalid_response');
        }

        $this->storeKeys(['bluebotApiKey' => $this->secretBox->encrypt($plain), 'bluebotApiKeyId' => (string)($apiKey['id'] ?? ''), 'embeddingsEnabled' => '1']);
        $message = '';

        try {
            $this->createSearchKey($host);
        } catch (BluebotException $e) {
            $message = $e->getMessage();
        }

        return ['search_key' => '' !== $this->bluebot->getSearchKey(), 'message' => $message];
    }

    /**
     * Creates the key of the front end search with the indexing key (scope keys:manage).
     */
    public function createSearchKey(string $host = ''): void
    {
        $this->createKey('bluebotSearchApiKey', 'ProSearch Suche', ['inference:embedding'], $host);
    }

    /**
     * Creates the key of the AI answers with the indexing key (scope keys:manage).
     */
    public function createChatKey(string $host = ''): void
    {
        $this->createKey('bluebotChatApiKey', 'ProSearch KI-Antwort', ['inference:text'], $host);
    }

    /**
     * @param list<string> $scopes
     */
    private function createKey(string $field, string $name, array $scopes, string $host): void
    {
        $key = $this->client->createKey($this->bluebot->indexingConnection(), $name . ('' !== $host ? ' (' . mb_substr($host, 0, 80) . ')' : ''), $scopes);
        $plain = (string)($key['key'] ?? '');

        if ('' === $plain) {
            throw new BluebotException('bluebot did not return the new API key.', 502, 'invalid_response');
        }

        $this->storeKeys([$field => $this->secretBox->encrypt($plain), $field . 'Id' => (string)($key['id'] ?? '')]);
    }

    /**
     * Ids of the stored keys at bluebot (for the usage split); resolved by key prefix if unknown
     * (needs scope keys:manage).
     *
     * @return array{indexing: string, search: string}
     */
    public function keyIds(bool $resolve = true): array
    {
        $ids = ['indexing' => $this->bluebot->getIndexingKeyId(), 'search' => $this->bluebot->getSearchKeyId()];

        if (!$resolve || ('' !== $ids['indexing'] && ('' !== $ids['search'] || '' === $this->bluebot->getSearchKey()))) {
            return $ids;
        }

        try {
            $keys = $this->cached('keys', false, fn(): array => $this->client->keys($this->bluebot->indexingConnection()));
        } catch (BluebotException) {
            return $ids;
        }

        $update = [];

        foreach ((array)($keys['data'] ?? []) as $key) {
            $prefix = (string)($key['prefix'] ?? '');

            if ('' === $prefix || null !== ($key['revoked_at'] ?? null)) {
                continue;
            }

            if ('' === $ids['indexing'] && str_starts_with($this->bluebot->getIndexingKey(), $prefix)) {
                $ids['indexing'] = $update['bluebotApiKeyId'] = (string)$key['id'];
            } elseif ('' === $ids['search'] && '' !== $this->bluebot->getSearchKey() && str_starts_with($this->bluebot->getSearchKey(), $prefix)) {
                $ids['search'] = $update['bluebotSearchApiKeyId'] = (string)$key['id'];
            }
        }

        if ([] !== $update) {
            $this->storeKeys($update);
        }

        return $ids;
    }

    /**
     * @return array<string, mixed>
     */
    public function localStatistics(): array
    {
        $stats = ['chunks' => 0, 'chunk_tokens' => 0, 'embedded' => 0, 'missing' => 0, 'missing_tokens' => 0, 'cached' => 0, 'cached_tokens' => 0, 'token_ratio' => null];

        try {
            $stats = $this->embeddingCache->statistics($this->settings->getModel(), $this->settings->getDimensions());
            $stats['pending_documents'] = $this->indices->countPendingEmbeddings();
        } catch (\Throwable $e) {
            $stats['error'] = 'database_update_required';
        }

        $stats['searches'] = $this->searchStatistics();
        $stats['monthly_content_tokens'] = $this->monthlyContentTokens($stats);

        return $stats;
    }

    /**
     * Searches of the last 30 days (scaled if the log is younger) and the query cache hit rate.
     *
     * @return array<string, mixed>
     */
    private function searchStatistics(): array
    {
        $since = time() - 30 * 86400;
        $table = SearchStatsRepository::LOG_TABLE;

        try {
            $row = $this->connection->fetchAssociative("SELECT COUNT(*) AS searches, COUNT(DISTINCT keyword) AS keywords, AVG(CHAR_LENGTH(keyword)) AS chars, MIN(tstamp) AS first FROM $table WHERE tstamp>=? AND legacy=''", [$since]) ?: [];
        } catch (\Throwable) {
            return ['monthly' => 0.0, 'avg_chars' => 0.0, 'hit_rate' => 0.0, 'hit_rate_source' => 'none', 'hybrid' => null];
        }

        $searches = (int)($row['searches'] ?? 0);
        $first = (int)($row['first'] ?? 0);
        $coveredDays = $first > 0 ? max(1.0, (time() - max($first, $since)) / 86400) : 30.0;
        $monthly = $searches > 0 ? $searches / min(30.0, $coveredDays) * 30 : 0.0;

        $hybrid = null;

        try {
            $modes = $this->connection->fetchAllKeyValue("SELECT mode, COUNT(*) FROM $table WHERE tstamp>=? AND mode<>'' GROUP BY mode", [$since]);
            $embedded = (int)($modes['hybrid'] ?? 0) + (int)($modes['hybrid_cached'] ?? 0);
            $hybrid = ['hybrid' => (int)($modes['hybrid'] ?? 0), 'cached' => (int)($modes['hybrid_cached'] ?? 0), 'fallback' => (int)($modes['fallback'] ?? 0), 'hit_rate' => $embedded > 0 ? round((int)($modes['hybrid_cached'] ?? 0) / $embedded, 3) : null];
        } catch (\Throwable) {
            // column "mode" not created yet
        }

        if (null !== $hybrid && $hybrid['hybrid'] + $hybrid['cached'] >= 20) {
            $hitRate = (float)$hybrid['hit_rate'];
            $source = 'measured';
        } else {
            // repeated search terms within the cache lifetime are served from the query cache
            $hitRate = $searches > 0 ? max(0.0, 1 - (int)($row['keywords'] ?? 0) / $searches) : 0.0;
            $source = 'estimated';
        }

        return ['last_30_days' => $searches, 'monthly' => round($monthly, 1), 'avg_chars' => round((float)($row['chars'] ?? 0), 1), 'hit_rate' => round($hitRate, 3), 'hit_rate_source' => $source, 'hybrid' => $hybrid];
    }

    /**
     * Tokens (built-in tokenizer) of chunks changed in the last 30 days. Installations younger than 30
     * days would count their first indexing: then 20 % of all chunk tokens per month are assumed.
     */
    private function monthlyContentTokens(array $stats): array
    {
        try {
            $row = $this->connection->fetchAssociative(
                'SELECT COALESCE(SUM(t.tokens), 0) AS tokens, (SELECT MIN(tstamp) FROM ' . IndicesRepository::CHUNK_TABLE . ' WHERE tstamp>0) AS first'
                . ' FROM (SELECT c.hash, MAX(c.token_count) AS tokens FROM ' . IndicesRepository::CHUNK_TABLE . ' c INNER JOIN ' . IndicesRepository::TABLE . " i ON i.id=c.pid AND i.state='active' WHERE c.tstamp>=? GROUP BY c.hash) t",
                [time() - 30 * 86400],
            ) ?: [];
        } catch (\Throwable) {
            return ['tokens' => 0, 'assumed' => false];
        }

        if ((int)($row['first'] ?? 0) > time() - 30 * 86400) {
            return ['tokens' => (int)round((int)($stats['chunk_tokens'] ?? 0) * 0.2), 'assumed' => true];
        }

        return ['tokens' => (int)($row['tokens'] ?? 0), 'assumed' => false];
    }

    /**
     * @param list<array<string, mixed>> $packages
     */
    private function recommendation(array $packages, float $available, array $local, bool $refresh): array
    {
        $queryTokens = null;
        $queryTokensSource = 'estimated';

        // billed tokens per search request of the search key (last 30 days)
        try {
            $ids = $this->keyIds();

            if ('' !== $ids['search']) {
                $usage = $this->cached('usage_search_30d', $refresh, fn(): array => $this->client->usage($this->bluebot->indexingConnection(), [
                    'model' => $this->settings->getModel(), 'group_by' => 'api_key', 'api_key_id' => $ids['search'], 'from' => (new \DateTimeImmutable('-30 days'))->format('Y-m-d'),
                ]));
                $row = (array)($usage['data'][0] ?? []);

                if ((int)($row['requests'] ?? 0) >= 10) {
                    $queryTokens = (int)$row['total_tokens'] / (int)$row['requests'];
                    $queryTokensSource = 'measured';
                }
            }
        } catch (BluebotException) {
            // estimate below
        }

        if (null === $queryTokens) {
            $instruction = $this->settings->getQueryInstruction();
            $queryTokens = ceil(max(1.0, (float)($local['searches']['avg_chars'] ?? 0)) / 3.5) + ('' !== $instruction ? ceil(mb_strlen('Instruct: ' . $instruction . "\nQuery: ") / 4) : 0) + 2;
        }

        $recommendation = $this->recommender->recommend([
            'packages' => array_map(static fn(array $p): array => ['id' => (string)$p['id'], 'amount' => (float)$p['amount'], 'credit' => (float)($p['credit'] ?? $p['amount']), 'validity_months' => (int)($p['validity_months'] ?? 12)], $packages),
            'price_per_million' => $this->pricing->getPricePerMillion(),
            'available' => $available,
            'missing_tokens' => (int)($local['missing_tokens'] ?? 0),
            'token_ratio' => $local['token_ratio'] ?? null,
            'monthly_content_tokens' => (int)($local['monthly_content_tokens']['tokens'] ?? 0),
            'monthly_searches' => (float)($local['searches']['monthly'] ?? 0),
            'query_tokens' => (float)$queryTokens,
            'cache_hit_rate' => (float)($local['searches']['hit_rate'] ?? 0),
            'months' => (int)($packages[0]['validity_months'] ?? 12),
        ] + ($chat = $this->chatInput($local)));

        $recommendation['query_tokens'] = round((float)$queryTokens, 1);
        $recommendation['query_tokens_source'] = $queryTokensSource;
        $recommendation['monthly_content_assumed'] = (bool)($local['monthly_content_tokens']['assumed'] ?? false);
        $recommendation['monthly_searches'] = (float)($local['searches']['monthly'] ?? 0);
        $recommendation['hit_rate_source'] = (string)($local['searches']['hit_rate_source'] ?? 'estimated');
        $recommendation['chat_source'] = $chat['chat_source'] ?? null;

        return $recommendation;
    }

    /**
     * AI answers per month for the package recommendation: measured from tl_search_answer_log (last 30 days,
     * scaled if the log is younger), otherwise estimated while a module shows AI answers (one answer per
     * search, query cache rate of the search, context budget + 500 prompt tokens and 600 completion tokens).
     *
     * @return array{chat_monthly_answers?: float, chat_cache_rate?: float, chat_cost_per_answer?: float|null, chat_source?: string}
     */
    private function chatInput(array $local): array
    {
        if (null === $this->answerLog || null === $this->chatPricing) {
            return [];
        }

        $since = time() - 30 * 86400;
        $usage = $this->answerLog->usageSince($since);

        try {
            $modules = (int)$this->connection->fetchOne("SELECT COUNT(*) FROM tl_module WHERE type IN ('prosearch', 'prosearch_type_ahead') AND psSemanticSearch='1' AND psAiAnswer='1'");
        } catch (\Throwable) {
            $modules = 0;
        }

        if (0 === $modules && 0 === $usage['requests']) {
            return [];
        }

        if ($usage['requests'] >= 20) {
            $coveredDays = max(1.0, (time() - max($usage['first'], $since)) / 86400);
            $answers = $usage['requests'] / min(30.0, $coveredDays) * 30;
            $cacheRate = 1 - $usage['billed'] / $usage['requests'];
            $source = 'measured';
        } else {
            $answers = (float)($local['searches']['monthly'] ?? 0);
            $cacheRate = (float)($local['searches']['hit_rate'] ?? 0);
            $source = 'estimated';
        }

        $cost = $usage['billed'] >= 10
            ? $this->chatPricing->costOf($usage['prompt_tokens'], $usage['completion_tokens'])
            : $this->chatPricing->costOf(($this->chatSettings?->getContextTokens() ?? 3000) + 500, 600);

        return [
            'chat_monthly_answers' => $answers,
            'chat_cache_rate' => $cacheRate,
            'chat_cost_per_answer' => null === $cost ? null : ($usage['billed'] >= 10 ? $cost / $usage['billed'] : $cost),
            'chat_source' => $source,
        ];
    }

    private function storeKeys(array $data): void
    {
        $credentials = $this->licenseProvider->getCredentials();

        if (!\is_array($credentials) || !isset($credentials['id'])) {
            throw new \RuntimeException('Save the ProSearch credentials ("Zugangsdaten") first.');
        }

        $this->connection->update('tl_search_credentials', $data + ['tstamp' => time()], ['id' => (int)$credentials['id']]);
        $this->licenseProvider->reset();
        $this->pricing->forget();
    }

    private function cached(string $name, bool $refresh, callable $load): array
    {
        if (null === $this->cache) {
            return $load();
        }

        $key = $this->cacheKey($name);

        if ($refresh) {
            $this->cache->delete($key);
        }

        return $this->cache->get($key, static function (ItemInterface $item) use ($load): array {
            $item->expiresAfter(self::CACHE_TTL);

            return $load();
        });
    }

    private function cacheKey(string $name): string
    {
        // per account (key): switching the key never shows data of the previous account
        return 'prosearch_bluebot_' . $name . '_' . substr(hash('sha256', $this->bluebot->getApiUrl() . '|' . $this->bluebot->getIndexingKey()), 0, 16);
    }
}
