<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\EventListener\DataContainer;

use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Messages;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotAccount;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingSettings;
use Contao\DataContainer;
use Contao\Environment;
use Contao\Message;
use Contao\System;

/**
 * Options "Semantische Suche verwenden" and "KI-Antwort anzeigen" of the front end search modules: value
 * checks and hints if the embeddings of the credentials are not ready. A missing chat key is created with the
 * indexing key as soon as a module enables the AI answer.
 */
class ModuleAiListener
{
    public function __construct(
        private readonly EmbeddingSettings $embeddings,
        private readonly BluebotSettings   $bluebot,
        private readonly ?BluebotAccount   $account = null,
    )
    {
    }

    public function saveWeight(mixed $value): string
    {
        System::loadLanguageFile('tl_search_credentials');
        $value = str_replace(',', '.', trim((string)$value));

        if ('' === $value) {
            return '';
        }

        if (!is_numeric($value) || (float)$value < 0 || (float)$value > 1) {
            throw new \RuntimeException($GLOBALS['TL_LANG']['tl_search_credentials']['weightInvalid'] ?? 'Enter a value between 0 and 1, e.g. 0.7.');
        }

        return (string)round((float)$value, 2);
    }

    public function saveMinScore(mixed $value): string
    {
        System::loadLanguageFile('tl_search_credentials');
        $value = str_replace(',', '.', trim((string)$value));

        if ('' === $value) {
            return '';
        }

        if (!is_numeric($value) || (float)$value < 0 || (float)$value >= 1) {
            throw new \RuntimeException($GLOBALS['TL_LANG']['tl_search_credentials']['minScoreInvalid'] ?? 'Enter a value between 0 and 1 (e.g. 0.2) or leave the field empty.');
        }

        return (string)(float)$value;
    }

    public function onSubmit(DataContainer $dc): void
    {
        $record = $dc->activeRecord;

        if (null === $record || !\in_array((string)($record->type ?? ''), ['prosearch', 'prosearch_type_ahead'], true) || '1' !== (string)($record->psSemanticSearch ?? '')) {
            return;
        }

        if (!$this->embeddings->canSearch()) {
            Message::addInfo(Messages::get('semanticNotReady'));
        }

        if ('1' !== (string)($record->psAiAnswer ?? '') || $this->bluebot->hasChatKey() || !$this->bluebot->hasIndexingKey()) {
            return;
        }

        if (null === $this->account) {
            Message::addError(Messages::get('chatKeyMissing'));

            return;
        }

        try {
            $this->account->createChatKey((string)Environment::get('host'));
            Message::addConfirmation(Messages::get('chatKeyCreated'));
        } catch (BluebotException|\RuntimeException $e) {
            Message::addError(Messages::get('chatKeyFailed', $e->getMessage()));
        }
    }
}
