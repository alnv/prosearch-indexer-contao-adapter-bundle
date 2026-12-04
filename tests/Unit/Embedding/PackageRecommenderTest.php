<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Embedding;

use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\PackageRecommender;
use PHPUnit\Framework\TestCase;

final class PackageRecommenderTest extends TestCase
{
    private const PACKAGES = [
        ['id' => 'embedding_50', 'amount' => 50.0],
        ['id' => 'embedding_10', 'amount' => 10.0],
        ['id' => 'embedding_100', 'amount' => 100.0],
        ['id' => 'embedding_25', 'amount' => 25.0],
    ];

    public function testSmallNeedRecommendsTheSmallestPackageHonestly(): void
    {
        // theater-eisleben: ~94k tokens once, a few hundred searches a month
        $result = $this->recommend(['missing_tokens' => 93788, 'monthly_content_tokens' => 18758, 'monthly_searches' => 700, 'query_tokens' => 28, 'cache_hit_rate' => 0.7]);

        $this->assertSame('embedding_10', $result['recommended']);
        $this->assertSame('small_need', $result['note']);
        $this->assertTrue($result['small_need']);
        $this->assertSame(121925, $result['one_time_tokens'], 'factor 1.3 for the approximate tokenizer');
        $this->assertGreaterThan(12, $result['reach_months']);
    }

    public function testSmallestPackageThatCoversTheNeed(): void
    {
        // 150M tokens once = 22.50 € → 25 € package
        $result = $this->recommend(['missing_tokens' => 150_000_000, 'token_ratio' => 1.0]);

        $this->assertSame('embedding_25', $result['recommended']);
        $this->assertSame('recommended', $result['note']);
        $this->assertEqualsWithDelta(22.5, $result['need'], 1e-6);
    }

    public function testLargeMonthlySearchVolume(): void
    {
        // 2M searches/month × 30 tokens × (1 − 0.5) × 12 months = 360M tokens = 54 € → 100 € package
        $result = $this->recommend(['monthly_searches' => 2_000_000, 'query_tokens' => 30, 'cache_hit_rate' => 0.5]);

        $this->assertSame(30_000_000, $result['monthly_search_tokens']);
        $this->assertSame('embedding_100', $result['recommended']);
    }

    public function testAvailableCreditIsSubtracted(): void
    {
        $result = $this->recommend(['missing_tokens' => 150_000_000, 'token_ratio' => 1.0, 'available' => 15.0]);

        $this->assertEqualsWithDelta(7.5, $result['need'], 1e-6);
        $this->assertSame('embedding_10', $result['recommended']);
    }

    public function testCreditAlreadyCoversTheNeed(): void
    {
        $result = $this->recommend(['missing_tokens' => 1_000_000, 'available' => 5.0]);

        $this->assertTrue($result['covered']);
        $this->assertSame('covered', $result['note']);
        $this->assertNull($result['recommended']);
        $this->assertSame(0.0, $result['need']);
    }

    public function testNeedAboveTheLargestPackage(): void
    {
        $result = $this->recommend(['missing_tokens' => 2_000_000_000, 'token_ratio' => 1.0]);

        $this->assertSame('embedding_100', $result['recommended']);
        $this->assertSame('exceeds_largest', $result['note']);
    }

    public function testMeasuredTokenRatioReplacesTheDefaultFactor(): void
    {
        $result = $this->recommend(['missing_tokens' => 1000, 'token_ratio' => 1.09]);

        $this->assertSame(1090, $result['one_time_tokens']);
        $this->assertTrue($result['token_factor_measured']);
    }

    public function testUnknownPriceGivesNoRecommendation(): void
    {
        $result = $this->recommend(['missing_tokens' => 1000, 'price_per_million' => null]);

        $this->assertSame('price_unknown', $result['note']);
        $this->assertNull($result['recommended']);
    }

    public function testNothingToEmbedAndNoSearches(): void
    {
        $result = $this->recommend([]);

        $this->assertSame(0, $result['total_tokens']);
        $this->assertSame('covered', $result['note']);
    }

    public function testAiAnswersAreAddedAsAmount(): void
    {
        // 2,000 answers/month × (1 − 0.25 cache) × 0.002 € = 3 €/month → 36 € in 12 months → 50 € package
        $result = $this->recommend(['monthly_searches' => 4000, 'query_tokens' => 30, 'chat_monthly_answers' => 2000, 'chat_cache_rate' => 0.25, 'chat_cost_per_answer' => 0.002]);

        $this->assertEqualsWithDelta(3.0, $result['chat_monthly_cost'], 1e-9);
        $this->assertSame(120_000, $result['monthly_tokens'], 'tokens stay embedding tokens');
        $this->assertEqualsWithDelta(3.0 + 120_000 * 0.15 / 1_000_000, $result['monthly_cost'], 1e-9);
        $this->assertEqualsWithDelta(12 * (3.0 + 0.018), $result['need'], 1e-6);
        $this->assertSame('embedding_50', $result['recommended']);
        // per search: 30 tokens × 0.15 €/1M + 3 € / 4000 searches = 0.0007545 € → 10 € ≈ 13,253 searches
        $this->assertSame(13253, $result['searches_per_package']['embedding_10']);
    }

    public function testUnknownChatPriceIsIgnored(): void
    {
        $result = $this->recommend(['missing_tokens' => 1_000_000, 'chat_monthly_answers' => 2000, 'chat_cost_per_answer' => null]);

        $this->assertSame(0.0, $result['chat_monthly_cost']);
        $this->assertNull($result['chat_cost_per_answer']);
        $this->assertEqualsWithDelta(0.195, $result['need'], 1e-6);
    }

    public function testCoveredCreditReachIncludesTheAiAnswers(): void
    {
        $result = $this->recommend(['available' => 10.0, 'chat_monthly_answers' => 1000, 'chat_cost_per_answer' => 0.001]);

        // 12 × 1 € AI answers − 10 € credit = 2 € need: the 10 € package covers it five times
        $this->assertEqualsWithDelta(2.0, $result['need'], 1e-6);
        $this->assertSame('small_need', $result['note']);
        $this->assertSame('embedding_10', $result['recommended']);
        $this->assertEqualsWithDelta(20.0, $result['reach_months'], 1e-6);
    }

    private function recommend(array $input): array
    {
        return (new PackageRecommender())->recommend($input + [
            'packages' => self::PACKAGES,
            'price_per_million' => 0.15,
            'available' => 0.0,
            'missing_tokens' => 0,
            'monthly_content_tokens' => 0,
            'monthly_searches' => 0.0,
            'query_tokens' => 0.0,
            'cache_hit_rate' => 0.0,
        ]);
    }
}
