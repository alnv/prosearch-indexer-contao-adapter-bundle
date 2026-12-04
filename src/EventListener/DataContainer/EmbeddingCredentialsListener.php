<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\EventListener\DataContainer;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotAccount;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotConnection;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\AuthenticationException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\InsufficientCreditException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Controller\Backend\EmbeddingsController;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingBlocker;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingCache;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingPricing;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\IndexVectorInspector;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\EngineCapabilities;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Alnv\ProSearchIndexerContaoAdapterBundle\Search\IndexNameResolver;
use Alnv\ProSearchIndexerContaoAdapterBundle\Security\SecretBox;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\WalletService;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Contao\DataContainer;
use Contao\Environment;
use Contao\Message;
use Contao\StringUtil;
use Contao\System;
use Doctrine\DBAL\Connection;
use Symfony\Component\Routing\RouterInterface;

/**
 * Embedding fields of tl_search_credentials: encrypted API keys (the form never contains the stored
 * key), validation and the connection check after saving (like the proxy check).
 */
class EmbeddingCredentialsListener
{
    /**
     * Shown instead of a stored key; saving it unchanged keeps the stored key.
     */
    public const string MASK = '*****';

    public function __construct(
        private readonly SecretBox            $secretBox,
        private readonly EmbeddingSettings    $settings,
        private readonly BluebotSettings      $bluebot,
        private readonly BluebotClient        $client,
        private readonly WalletService        $walletService,
        private readonly EmbeddingBlocker     $blocker,
        private readonly EmbeddingPricing     $pricing,
        private readonly EmbeddingCache       $cache,
        private readonly IndicesRepository    $indices,
        private readonly IndexVectorInspector $vectorInspector,
        private readonly IndexNameResolver    $indexNames,
        private readonly EngineCapabilities   $engine,
        private readonly LicenseProvider      $licenseProvider,
        private readonly Connection           $connection,
        private readonly RouterInterface      $router,
        private readonly ?BluebotAccount      $account = null,
    )
    {
    }

    public function loadKey(mixed $value): string
    {
        return '' !== trim((string)$value) ? self::MASK : '';
    }

    public function saveKey(mixed $value, DataContainer $dc): string
    {
        $value = trim((string)$value);

        if (self::MASK === $value) {
            return (string)($dc->activeRecord->{$dc->field} ?? '');
        }

        if ('' === $value) {
            return '';
        }

        if (preg_match('/\s/', $value) || \strlen($value) < 16) {
            throw new \RuntimeException($GLOBALS['TL_LANG']['tl_search_credentials']['bluebotKeyInvalid'] ?? 'This is not a valid bluebot API key (sk_live_…).');
        }

        return $this->secretBox->encrypt($value);
    }

    public function saveUrl(mixed $value): string
    {
        $value = trim((string)$value);

        if ('' === $value) {
            return '';
        }

        try {
            $value = BluebotConnection::normalizeUrl($value);
        } catch (\InvalidArgumentException $e) {
            throw new \RuntimeException($e->getMessage());
        }

        if (BluebotConnection::isInsecure($value)) {
            Message::addInfo('Die bluebot-URL nutzt http: API-Keys, Seiteninhalte und Suchanfragen werden unverschlüsselt übertragen. Im Live-Betrieb https verwenden.');
        }

        return $value;
    }

    /**
     * Connection check after saving: model and price, wallet, scopes of both keys, engine and indices.
     */
    public function onSubmit(DataContainer $dc): void
    {
        $this->licenseProvider->reset();
        $this->pricing->forget();

        if (!$this->settings->isEnabled()) {
            return;
        }

        // the credentials changed: try again (a rejected key blocks again below)
        if (EmbeddingSettings::BLOCKED_AUTH === $this->settings->getBlockedReason()) {
            $this->blocker->clear();
        }

        $this->resetKeyIds();

        if ($this->bluebot->hasUnreadableKey()) {
            Message::addError('Ein gespeicherter bluebot-API-Key kann nicht entschlüsselt werden (PROSEARCH_SECRET_KEY bzw. kernel.secret geändert?). Bitte die Keys neu eintragen.');
        }

        $indexingKey = $this->bluebot->getIndexingKey();
        $searchKey = $this->bluebot->getSearchKey();

        if ('' === $indexingKey) {
            Message::addError('Embeddings: Es ist kein bluebot-API-Key für die Indexierung hinterlegt. Key eintragen oder im Modul „Embeddings“ ein Konto anlegen.');

            return;
        }

        if ('' === $searchKey) {
            Message::addError('Embeddings: Für die Suche ist ein eigener bluebot-API-Key nötig (Scope inference:embedding). Ohne ihn bleibt die Suche reine Volltextsuche. Den Such-Key kannst du unter „Zugangsdaten → ProSearch Wallet“ erzeugen.');
        } elseif ($searchKey === $indexingKey) {
            Message::addError('Embeddings: Indexierung und Suche müssen getrennte API-Keys verwenden, damit eine laufende Indexierung das Rate-Limit der Suche nicht aufbraucht. Die hybride Suche bleibt bis dahin aus.');
        }

        $connection = $this->bluebot->indexingConnection();

        try {
            $price = null;

            foreach ((array)($this->client->models($connection)['data'] ?? []) as $model) {
                if (($model['id'] ?? null) === $this->settings->getModel()) {
                    $price = (string)($model['pricing']['input'] ?? '');
                }
            }

            if (null === $price) {
                Message::addError(\sprintf('bluebot (%s) bietet das Modell „%s“ nicht an.', $connection->url, $this->settings->getModel()));

                return;
            }

            Message::addConfirmation(\sprintf('Verbindung zu bluebot AI Cloud (%s) hergestellt: %s, %d Dimensionen, %s € netto pro 1 Mio. Tokens.', $connection->url, $this->settings->getModel(), $this->settings->getDimensions(), $price));
        } catch (BluebotException $e) {
            $this->reportKeyError($e, 'Indexierung');

            return;
        }

        try {
            $wallet = $this->walletService->balance($connection, true);

            if (($wallet['blocked'] ?? false) || (int)($wallet['available_micro'] ?? 0) <= 0) {
                Message::addInfo('Das ProSearch Wallet ist leer. Dokumente werden ohne Vektoren übertragen, bis das Wallet unter „Zugangsdaten“ aufgeladen wurde.');
            } else {
                Message::addInfo(\sprintf('Verfügbares Guthaben im ProSearch Wallet: %s € netto.', number_format((float)$wallet['available'], 2, ',', '.')));

                if (EmbeddingSettings::BLOCKED_CREDIT === $this->settings->getBlockedReason()) {
                    $this->blocker->clear();
                }
            }
        } catch (BluebotException $e) {
            $this->reportKeyError($e, 'Indexierung');
        }

        $this->checkScopes($indexingKey, $searchKey);
        $this->checkChatKey();
        $this->checkEngineAndIndices();
    }

    /**
     * A front end module shows AI answers but the chat key is missing: create it with the indexing key
     * (scope keys:manage).
     */
    private function checkChatKey(): void
    {
        if ($this->bluebot->hasChatKey()) {
            return;
        }

        try {
            $modules = (int)$this->connection->fetchOne("SELECT COUNT(*) FROM tl_module WHERE type IN ('prosearch', 'prosearch_type_ahead') AND psSemanticSearch='1' AND psAiAnswer='1'");
        } catch (\Throwable) {
            return; // columns not created yet
        }

        if (0 === $modules) {
            return;
        }

        if (null === $this->account) {
            Message::addError('KI-Antwort: Es ist kein bluebot-API-Key mit der Berechtigung inference:text hinterlegt.');

            return;
        }

        try {
            $this->account->createChatKey((string)Environment::get('host'));
            Message::addConfirmation('KI-Antwort: Der API-Key für die KI-Antworten (Scope inference:text) wurde erzeugt und verschlüsselt gespeichert.');
        } catch (BluebotException|\RuntimeException $e) {
            Message::addError('KI-Antwort: Der API-Key konnte nicht erzeugt werden (Berechtigung keys:manage des Indexierungs-Keys nötig) – bitte einen Key mit Scope inference:text eintragen. ' . $e->getMessage());
        }
    }

    /**
     * Status block at the top of the embedding settings.
     */
    public function renderStatus(DataContainer $dc): string
    {
        System::loadLanguageFile('tl_search_credentials');
        $lang = $GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsStatusLabels'] ?? [];
        $label = static fn(string $key, string $fallback): string => StringUtil::specialchars((string)($lang[$key] ?? $fallback));
        $engine = $this->engine->get();
        $rows = [];

        $state = match (true) {
            !$this->settings->isEnabled() => $label('off', 'aus (nur Volltextsuche)'),
            EmbeddingSettings::BLOCKED_AUTH === $this->settings->getBlockedReason() => '<span class="tl_red">' . $label('auth', 'pausiert: API-Key abgelehnt') . '</span>',
            EmbeddingSettings::BLOCKED_CREDIT === $this->settings->getBlockedReason() => '<span class="tl_red">' . $label('credit', 'pausiert: kein Guthaben') . '</span>',
            !$this->settings->canSearch() => '<span class="tl_gray">' . $label('indexOnly', 'Indexierung aktiv, hybride Suche aus (Such-Key fehlt)') . '</span>',
            default => '<span class="tl_green">' . $label('active', 'aktiv') . '</span>',
        };

        $rows[] = [$label('state', 'Status'), $state];
        $rows[] = [$label('model', 'Modell'), StringUtil::specialchars($this->settings->getModel() . ' · ' . $this->settings->getDimensions() . ' Dimensionen')];
        $rows[] = [$label('engine', 'Vektorsuche (Suchserver)'), $engine->supportsVectors ? ($engine->supportsHybrid ? $label('yesHybrid', 'ja, hybride Suche verfügbar') : $label('noHybrid', 'k-NN ja, hybride Suche nein (Proxy aktualisieren)')) : $label('no', 'nein')];

        if ($this->settings->isEnabled()) {
            try {
                $stats = $this->cache->statistics($this->settings->getModel(), $this->settings->getDimensions());
                $rows[] = [$label('vectors', 'Chunks mit Vektor'), \sprintf('%d / %d', $stats['embedded'], $stats['embedded'] + $stats['missing'])];
                $rows[] = [$label('pending', 'Dokumente mit ausstehenden Embeddings'), (string)$this->indices->countPendingEmbeddings()];
            } catch (\Throwable) {
                $rows[] = [$label('pending', 'Dokumente mit ausstehenden Embeddings'), $label('dbUpdate', 'Datenbank-Update ausstehend')];
            }

            if ('' !== $this->settings->getBlockedMessage()) {
                $rows[] = [$label('message', 'Letzter Fehler'), StringUtil::specialchars($this->settings->getBlockedMessage())];
            }
        }

        $html = '<div class="widget clr ps-embeddings-status"><table class="tl_show"><tbody>';

        foreach ($rows as $i => [$name, $value]) {
            $html .= '<tr><td' . (0 === $i % 2 ? ' class="tl_bg"' : '') . '><span class="tl_label">' . $name . '</span></td><td' . (0 === $i % 2 ? ' class="tl_bg"' : '') . '>' . $value . '</td></tr>';
        }

        $html .= '</tbody></table>';

        if (System::getContainer()->get('security.helper')->isGranted(ContaoCorePermissions::USER_CAN_ACCESS_MODULE, EmbeddingsController::MODULE)) {
            $html .= '<p class="tl_help tl_tip"><a href="' . StringUtil::specialchars($this->router->generate('contao_backend', ['do' => EmbeddingsController::MODULE])) . '">' . $label('module', 'Open embedding statistics and queue') . '</a></p>';
        }

        return $html . '</div>';
    }

    private function checkScopes(#[\SensitiveParameter] string $indexingKey, #[\SensitiveParameter] string $searchKey): void
    {
        try {
            $keys = (array)($this->client->keys($this->bluebot->indexingConnection())['data'] ?? []);
        } catch (AuthenticationException) {
            // no keys:manage: check the search key with a minimal request (costs a fraction of a cent)
            if ('' !== $searchKey && $searchKey !== $indexingKey) {
                try {
                    $this->client->embeddings($this->bluebot->searchConnection(), $this->settings->getModel(), ['test'], $this->settings->getDimensions(), 10.0);
                } catch (InsufficientCreditException) {
                    // valid key, no credit (reported above)
                } catch (BluebotException $e) {
                    $this->reportKeyError($e, 'Suche');
                }
            }

            return;
        } catch (BluebotException $e) {
            Message::addInfo('Die Berechtigungen der bluebot-Keys konnten nicht geprüft werden: ' . $e->getMessage());

            return;
        }

        $ids = [];

        foreach ($keys as $key) {
            $prefix = (string)($key['prefix'] ?? '');
            $scopes = (array)($key['scopes'] ?? []);

            if ('' === $prefix || null !== ($key['revoked_at'] ?? null)) {
                continue;
            }

            if (str_starts_with($indexingKey, $prefix)) {
                $ids['bluebotApiKeyId'] = (string)$key['id'];
                $missing = array_diff(['inference:embedding', 'billing:read'], $scopes);

                if ([] !== $missing) {
                    Message::addError('Dem bluebot-Key für die Indexierung fehlen die Berechtigungen: ' . implode(', ', $missing) . '.');
                }

                if (!\in_array('billing:write', $scopes, true)) {
                    Message::addInfo('Der bluebot-Key für die Indexierung hat keine Berechtigung billing:write: Guthaben kann im Modul „Embeddings“ nicht gekauft werden.');
                }
            } elseif ('' !== ($chatKey = $this->bluebot->getChatKey()) && str_starts_with($chatKey, $prefix)) {
                $ids['bluebotChatApiKeyId'] = (string)$key['id'];

                if (!\in_array('inference:text', $scopes, true)) {
                    Message::addError('Dem bluebot-Key für die KI-Antwort fehlt die Berechtigung inference:text.');
                } elseif ([] !== array_diff($scopes, ['inference:text'])) {
                    Message::addInfo('Der bluebot-Key für die KI-Antwort hat mehr Berechtigungen als nötig (' . implode(', ', $scopes) . '). Empfohlen: nur inference:text.');
                }
            } elseif ('' !== $searchKey && str_starts_with($searchKey, $prefix)) {
                $ids['bluebotSearchApiKeyId'] = (string)$key['id'];

                if (!\in_array('inference:embedding', $scopes, true)) {
                    Message::addError('Dem bluebot-Key für die Suche fehlt die Berechtigung inference:embedding.');
                } elseif ([] !== array_diff($scopes, ['inference:embedding'])) {
                    Message::addInfo('Der bluebot-Key für die Suche hat mehr Berechtigungen als nötig (' . implode(', ', $scopes) . '). Empfohlen: nur inference:embedding.');
                }
            }
        }

        if ([] !== $ids) {
            $this->updateCredentials($ids);
        }
    }

    private function checkEngineAndIndices(): void
    {
        $engine = $this->engine->get();

        if (!$engine->supportsVectors) {
            Message::addInfo('Der Suchserver unterstützt keine Vektorsuche (OpenSearch 3 mit k-NN-Plugin nötig). Es werden keine Embeddings erzeugt.');

            return;
        }

        if (!$engine->supportsHybrid) {
            Message::addInfo('Der ProSearch-Proxy meldet keine hybride Suche (Neural-Search-Plugin oder neuere Proxy-Version nötig). Die Chunks erhalten Vektoren, die Suche bleibt reine Volltextsuche.');
        }

        $roots = $this->connection->fetchFirstColumn("SELECT id FROM tl_page WHERE type='root' AND published='1'");
        $seen = [];

        foreach ($roots as $root) {
            $index = $this->indexNames->getIndexName((int)$root);

            if (isset($seen[$index])) {
                continue;
            }

            $seen[$index] = true;
            $this->vectorInspector->forget($index);
            $state = $this->vectorInspector->inspect($this->licenseProvider->getLicenseIdentifier(), $index);

            if (IndexVectorInspector::STATE_MISMATCH === $state['state']) {
                Message::addError('Index ' . $index . ': ' . $state['message']);
            } elseif (IndexVectorInspector::STATE_MISSING === $state['state']) {
                Message::addInfo('Index ' . $index . ': Das Vektorfeld wird bei der nächsten Übertragung ergänzt. Bestehende Dokumente erhalten ihre Vektoren mit „prosearch:embeddings:backfill“ (vorher mit --dry-run die Kosten prüfen).');
            }
        }
    }

    private function reportKeyError(BluebotException $e, string $purpose): void
    {
        if ($e instanceof AuthenticationException) {
            $scope = $e->getMissingScope();
            Message::addError(\sprintf('bluebot lehnt den API-Key für die %s ab%s: %s', $purpose, null !== $scope ? ' (fehlende Berechtigung ' . $scope . ')' : '', $e->getMessage()));

            if ('Indexierung' === $purpose && null === $scope) {
                $this->blocker->block(EmbeddingSettings::BLOCKED_AUTH, $e->getMessage());
            }

            return;
        }

        if ($e instanceof InsufficientCreditException) {
            Message::addInfo('Kein Embedding-Guthaben vorhanden.');

            return;
        }

        Message::addError(\sprintf('Keine Verbindung zu bluebot AI Cloud (%s): %s', $this->bluebot->getApiUrl(), $e->getMessage()));
    }

    private function resetKeyIds(): void
    {
        $this->updateCredentials(['bluebotApiKeyId' => '', 'bluebotSearchApiKeyId' => '', 'bluebotChatApiKeyId' => '']);
    }

    private function updateCredentials(array $data): void
    {
        $credentials = $this->licenseProvider->getCredentials();

        if (\is_array($credentials) && isset($credentials['id'])) {
            $this->connection->update('tl_search_credentials', $data, ['id' => (int)$credentials['id']]);
            $this->licenseProvider->reset();
        }
    }
}
