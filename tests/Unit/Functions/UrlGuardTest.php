<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Functions;

use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\Exception\FunctionException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\HttpFunction;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class UrlGuardTest extends TestCase
{
    use FunctionTestTrait;

    public function testPublicHttpsAddressIsPinned(): void
    {
        $this->assertSame(['host' => 'api.example.org', 'ip' => '93.184.215.14'], $this->guard()->check('https://api.example.org/events'));
    }

    #[DataProvider('blocked')]
    public function testBlockedUrls(string $url, array $ips): void
    {
        $this->expectException(FunctionException::class);
        $this->guard(null, $ips)->check($url);
    }

    public static function blocked(): iterable
    {
        yield 'http' => ['http://api.example.org/', ['93.184.215.14']];
        yield 'localhost' => ['https://localhost/', ['127.0.0.1']];
        yield 'private network' => ['https://intranet.example/', ['10.0.0.5']];
        yield 'metadata service' => ['https://169.254.169.254/latest/meta-data', []];
        yield 'ipv6 loopback' => ['https://[::1]/', []];
        yield 'one private address' => ['https://mixed.example/', ['93.184.215.14', '192.168.1.10']];
        yield 'user info' => ['https://user:pass@api.example.org/', ['93.184.215.14']];
        yield 'not resolvable' => ['https://nowhere.invalid/', []];
    }

    public function testPrivateNetworksCanBeAllowed(): void
    {
        $this->assertSame('10.0.0.5', $this->guard($this->functionSettings(allowPrivate: true), ['10.0.0.5'])->check('https://intranet.example/')['ip']);
    }

    public function testPlaceholdersOnlyInPathAndQuery(): void
    {
        $this->assertTrue(HttpFunction::isValidTemplate('https://api.example.org/events/{id}?from={date}'));
        $this->assertFalse(HttpFunction::isValidTemplate('https://{tenant}.example.org/events'));
        $this->assertFalse(HttpFunction::isValidTemplate('https://user@api.example.org/'));
        $this->assertFalse(HttpFunction::isValidTemplate('/relative/{x}'));

        [$url, $rest] = HttpFunction::buildUrl('https://api.example.org/events/{keyword}', ['keyword' => '../admin?x=1#', 'date_from' => '2026-12-20']);
        $this->assertSame('https://api.example.org/events/..%2Fadmin%3Fx%3D1%23', $url);
        $this->assertSame(['date_from' => '2026-12-20'], $rest);
    }
}
