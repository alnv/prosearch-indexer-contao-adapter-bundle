<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Functions;

use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\Exception\FunctionException;

/**
 * SSRF protection of the HTTP data sources: https only, no private or reserved addresses. The checked
 * address is pinned for the request (no second DNS lookup between check and request, "DNS rebinding").
 */
class UrlGuard
{
    /**
     * @var \Closure(string): list<string>
     */
    private readonly \Closure $resolver;

    /**
     * @param (callable(string): list<string>)|null $resolver host => IP addresses (tests)
     */
    public function __construct(
        private readonly FunctionSettings $settings,
        ?callable                         $resolver = null,
    )
    {
        $this->resolver = null !== $resolver ? $resolver(...) : self::resolve(...);
    }

    /**
     * @return array{host: string, ip: string} host and pinned address
     *
     * @throws FunctionException
     */
    public function check(string $url): array
    {
        $parts = parse_url($url);
        $scheme = strtolower((string)($parts['scheme'] ?? ''));
        $host = strtolower(trim((string)($parts['host'] ?? ''), '[]'));

        if ('https' !== $scheme && !('http' === $scheme && $this->settings->allowsHttp())) {
            throw new FunctionException('Only https URLs are allowed for data sources.');
        }

        if ('' === $host || isset($parts['user']) || isset($parts['pass'])) {
            throw new FunctionException('The URL of the data source is invalid.');
        }

        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : ($this->resolver)($host);

        if ([] === $ips) {
            throw new FunctionException(\sprintf('The host "%s" can not be resolved.', $host));
        }

        if (!$this->settings->allowsPrivateNetworks()) {
            foreach ($ips as $ip) {
                if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    throw new FunctionException(\sprintf('The host "%s" points to a private or reserved address.', $host));
                }
            }
        }

        return ['host' => $host, 'ip' => $ips[0]];
    }

    /**
     * @return list<string>
     */
    private static function resolve(string $host): array
    {
        $ips = [];

        foreach (@dns_get_record($host, DNS_A | DNS_AAAA) ?: [] as $record) {
            $ip = $record['ip'] ?? $record['ipv6'] ?? null;

            if (\is_string($ip)) {
                $ips[] = $ip;
            }
        }

        if ([] === $ips) {
            $ips = @gethostbynamel($host) ?: [];
        }

        return array_values(array_unique($ips));
    }
}
