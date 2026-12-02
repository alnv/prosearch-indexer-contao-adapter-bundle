<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Backend;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotSettings;
use Contao\Environment;
use Contao\System;

final class EmbeddingDashboardView
{
    private const string ASSET_DIR = 'bundles/alnvprosearchindexercontaoadapter/';

    public static function data(?string $credentialsUrl, ?int $credentialId = null): array
    {
        $container = System::getContainer();
        $router = $container->get('router');
        $wallet = null !== $credentialId;
        $endpoints = [];
        $config = [];

        if ($wallet) {
            $params = ['credentialId' => $credentialId];
            foreach (['overview', 'topups', 'ledger', 'buy', 'notifications', 'register', 'verify', 'resend', 'recover', 'recover_confirm', 'search_key'] as $route) {
                $endpoints[$route] = $router->generate('prosearch_wallet_' . $route, $params);
            }
            foreach (['topup', 'invoice'] as $route) {
                $endpoints[$route] = $router->generate('prosearch_wallet_' . $route, $params + ['id' => '__ID__']);
            }

            $settings = $container->get(BluebotSettings::class);
            $config['termsUrl'] = $settings->getTermsUrl();
            $config['privacyUrl'] = $settings->getPrivacyUrl();
        } else {
            $endpoints['overview'] = $router->generate('prosearch_embeddings_status');
            foreach (['usage', 'catch_up'] as $route) {
                $endpoints[$route] = $router->generate('prosearch_embeddings_' . $route);
            }
        }

        $language = str_starts_with((string)($GLOBALS['TL_LANGUAGE'] ?? 'en'), 'de') ? 'de' : 'en';

        return [
            'config' => $config + [
                'view' => $wallet ? 'wallet' : 'embeddings',
                'endpoints' => $endpoints,
                'token' => $container->get('contao.csrf.token_manager')->getDefaultTokenValue(),
                'credentialsUrl' => $credentialsUrl,
                'language' => $language,
            ],
            'noscript' => 'de' === $language ? 'Diese Ansicht benötigt JavaScript.' : 'This view requires JavaScript.',
            'chartJs' => $wallet ? null : self::assetUrl('chart.umd.min.js'),
            'moduleJs' => self::assetUrl('embeddings.js'),
            'moduleCss' => self::assetUrl('embeddings.css'),
        ];
    }

    private static function assetUrl(string $file): string
    {
        $mtime = @filemtime(__DIR__ . '/../Resources/public/' . $file) ?: 0;

        return Environment::get('path') . '/' . self::ASSET_DIR . $file . '?v=' . $mtime;
    }
}