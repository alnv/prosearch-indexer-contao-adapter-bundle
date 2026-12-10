<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Functions;

use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\HttpFunction;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\ResponseMapper;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\UrlGuard;
use Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Chat\ChatTestTrait;
use Symfony\Contracts\HttpClient\HttpClientInterface;

trait FunctionTestTrait
{
    use ChatTestTrait;

    private function functionSettings(array $credentials = [], bool $allowPrivate = false): FunctionSettings
    {
        $chat = $this->chatSettings($credentials);
        $bluebot = (new \ReflectionProperty($chat, 'bluebot'))->getValue($chat);

        return new FunctionSettings($bluebot, 400, 8.0, 3600, 3.0, 10, 1024 * 1024, 10, false, $allowPrivate);
    }

    private function guard(?FunctionSettings $settings = null, array $ips = ['93.184.215.14']): UrlGuard
    {
        return new UrlGuard($settings ?? $this->functionSettings(), static fn(string $host): array => $ips);
    }

    private function httpFunction(HttpClientInterface $client, string $url = 'https://api.example.org/events?from={date_from}', array $options = []): HttpFunction
    {
        $settings = $this->functionSettings();

        return new HttpFunction(
            $client,
            $this->guard($settings),
            new ResponseMapper(),
            $settings,
            $options['name'] ?? 'find_events',
            'Finds performances by date.',
            'Aus dem Spielplan',
            $options['method'] ?? 'GET',
            $url,
            ['type' => 'object', 'properties' => ['date_from' => ['type' => 'string', 'format' => 'date'], 'keyword' => ['type' => 'string']], 'required' => ['date_from']],
            $options['headers'] ?? [],
            $options['authType'] ?? 'none',
            $options['authName'] ?? '',
            $options['authSecret'] ?? '',
            $options['mapping'] ?? ['items' => 'data', 'title' => 'name', 'url' => 'link', 'text' => 'teaser', 'date' => 'start'],
            $options['maxItems'] ?? 0,
            0.0,
            3600,
            'v1',
        );
    }
}
