<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Embedding;

/**
 * Recommends the smallest embedding package that covers the expected need for the planning horizon
 * (12 months; the credit itself does not expire):
 *
 *   one-time  = tokens of all chunk texts without cached vector × token factor
 *   monthly   = changed/new content (last 30 days) × token factor
 *             + searches per month × tokens per query × (1 − query cache hit rate)
 *   chat      = AI answers per month × (1 − answer cache rate) × cost per billed answer (own prices of the
 *               chat model, therefore added as amount, not as tokens)
 *   need      = (one-time + months × monthly) × price + months × chat − available credit
 *
 * The token factor converts the built-in tokenizer (an approximation) into billed tokens: measured
 * from the cache (billed tokens / estimated tokens) as soon as enough vectors exist, else 1.3.
 * Pure calculation, all inputs are passed in (see {@see BluebotAccount::recommendation()}).
 */
final class PackageRecommender
{
    public const float DEFAULT_TOKEN_FACTOR = 1.3;

    /**
     * The smallest package lasts "very long" if it covers the yearly need this many times.
     */
    private const int SMALL_NEED_FACTOR = 5;

    /**
     * @param array{
     *     packages: list<array{id: string, amount: float, credit?: float, validity_months?: int}>,
     *     price_per_million: float|null,
     *     available: float,
     *     missing_tokens: int,
     *     token_ratio?: float|null,
     *     monthly_content_tokens: int,
     *     monthly_searches: float,
     *     query_tokens: float,
     *     cache_hit_rate: float,
     *     months?: int,
     *     chat_monthly_answers?: float,
     *     chat_cache_rate?: float,
     *     chat_cost_per_answer?: float|null
     * } $input
     *
     * @return array<string, mixed>
     */
    public function recommend(array $input): array
    {
        $months = max(1, (int)($input['months'] ?? 12));
        $ratio = $input['token_ratio'] ?? null;
        $factor = null !== $ratio && $ratio > 0 ? (float)$ratio : self::DEFAULT_TOKEN_FACTOR;
        $hitRate = max(0.0, min(1.0, (float)$input['cache_hit_rate']));
        $price = $input['price_per_million'];
        $available = max(0.0, (float)$input['available']);

        $oneTime = (int)ceil(max(0, $input['missing_tokens']) * $factor);
        $monthlyContent = (int)ceil(max(0, $input['monthly_content_tokens']) * $factor);
        $monthlySearch = (int)ceil(max(0.0, $input['monthly_searches']) * max(0.0, $input['query_tokens']) * (1 - $hitRate));
        $monthly = $monthlyContent + $monthlySearch;
        $total = $oneTime + $months * $monthly;

        $chatAnswers = max(0.0, (float)($input['chat_monthly_answers'] ?? 0));
        $chatCacheRate = max(0.0, min(1.0, (float)($input['chat_cache_rate'] ?? 0)));
        $chatCostPerAnswer = isset($input['chat_cost_per_answer']) ? max(0.0, (float)$input['chat_cost_per_answer']) : null;
        $chatMonthly = null !== $chatCostPerAnswer ? $chatAnswers * (1 - $chatCacheRate) * $chatCostPerAnswer : 0.0;

        $packages = array_values(array_filter($input['packages'], static fn(array $p): bool => (float)$p['amount'] > 0));
        usort($packages, static fn(array $a, array $b): int => (float)$a['amount'] <=> (float)$b['amount']);

        $result = [
            'months' => $months,
            'token_factor' => round($factor, 3),
            'token_factor_measured' => null !== $ratio && $ratio > 0,
            'cache_hit_rate' => round($hitRate, 3),
            'one_time_tokens' => $oneTime,
            'monthly_content_tokens' => $monthlyContent,
            'monthly_search_tokens' => $monthlySearch,
            'monthly_tokens' => $monthly,
            'total_tokens' => $total,
            'price_per_million' => $price,
            'available' => round($available, 6),
            'total_cost' => null,
            'monthly_cost' => null,
            'need' => null,
            'recommended' => null,
            'covered' => false,
            'small_need' => false,
            'reach_months' => null,
            'searches_per_package' => [],
            'chat_monthly_answers' => round($chatAnswers, 1),
            'chat_cache_rate' => round($chatCacheRate, 3),
            'chat_cost_per_answer' => null === $chatCostPerAnswer ? null : round($chatCostPerAnswer, 6),
            'chat_monthly_cost' => round($chatMonthly, 6),
            'note' => '',
        ];

        if (null === $price || $price <= 0) {
            $result['note'] = 'price_unknown';

            return $result;
        }

        $totalCost = $total * $price / 1_000_000 + $months * $chatMonthly;
        $monthlyCost = $monthly * $price / 1_000_000 + $chatMonthly;
        $need = $totalCost - $available;
        $queryCost = max(0.0, $input['query_tokens']) * (1 - $hitRate) * $price / 1_000_000;

        // searches per package incl. the share of the AI answers per search
        $searches = max(0.0, (float)$input['monthly_searches']);
        $queryCost += $searches > 0 ? $chatMonthly / $searches : 0.0;

        $result['total_cost'] = round($totalCost, 6);
        $result['monthly_cost'] = round($monthlyCost, 6);
        $result['need'] = round(max(0.0, $need), 6);

        foreach ($packages as $package) {
            $credit = (float)($package['credit'] ?? $package['amount']);
            $result['searches_per_package'][$package['id']] = $queryCost > 0 ? (int)floor($credit / $queryCost) : null;
        }

        if ($need <= 0) {
            $result['covered'] = true;
            $result['note'] = 'covered';
            $result['reach_months'] = $monthlyCost > 0 ? round(($available - ($oneTime * $price / 1_000_000)) / $monthlyCost, 1) : null;

            return $result;
        }

        if ([] === $packages) {
            $result['note'] = 'no_packages';

            return $result;
        }

        $chosen = null;

        foreach ($packages as $package) {
            if ((float)($package['credit'] ?? $package['amount']) >= $need) {
                $chosen = $package;

                break;
            }
        }

        if (null === $chosen) {
            $chosen = end($packages);
            $result['note'] = 'exceeds_largest';
        }

        $credit = (float)($chosen['credit'] ?? $chosen['amount']);
        $result['recommended'] = $chosen['id'];
        $result['small_need'] = $chosen === $packages[0] && $credit >= self::SMALL_NEED_FACTOR * max($need, 0.000001);
        $remaining = $available + $credit - $oneTime * $price / 1_000_000;
        $result['reach_months'] = $monthlyCost > 0 ? round(max(0.0, $remaining) / $monthlyCost, 1) : null;

        if ('' === $result['note']) {
            $result['note'] = $result['small_need'] ? 'small_need' : 'recommended';
        }

        return $result;
    }
}
