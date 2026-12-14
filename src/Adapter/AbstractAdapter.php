<?php

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Adapter;

use Alnv\ProSearchIndexerContaoAdapterBundle\Models\IndicesModel;
use Alnv\ProSearchIndexerContaoAdapterBundle\Models\MicrodataModel;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;
use Contao\PageModel;
use Contao\System;

/**
 *
 */
abstract class AbstractAdapter
{

    protected $objClient = null;

    /**
     * @var string
     */
    protected string $strLicense = "";

    /**
     * @var array
     */
    protected array $arrOptions = [];

    /**
     * @param array $arrOptions
     */
    public function __construct(array $arrOptions)
    {
        $this->arrOptions = $arrOptions;
    }

    /**
     * @return void
     */
    abstract public function connect(): void;

    /**
     * @return mixed
     */
    abstract public function getClient(): mixed;

    /**
     * @param array $arrKeywords
     * @param string $strIndexName
     * @param int $intTryCounts
     * @return array
     */
    abstract public function search(array $arrKeywords, string $strIndexName, int $intTryCounts): array;

    abstract public function deleteIndex($strIndicesId, bool $onlyMarked = false): bool;

    abstract public function indexDocuments($strIndicesId): bool;

    /**
     * @return void
     */
    abstract public function deleteDatabases(): void;

    protected function acknowledgeIndex(IndicesModel $record): void
    {
        // A crawler/backend edit may have saved a newer revision during the HTTP request.
        System::getContainer()->get('database_connection')->executeStatement(
            'UPDATE tl_indices SET last_indexed = ? WHERE id = ? AND state = ? AND tstamp = ? AND document <=> ?',
            [max(time(), (int) $record->tstamp), $record->id, States::ACTIVE, $record->tstamp, $record->document],
        );
    }

    protected function acknowledgeDeletion(IndicesModel $record): void
    {
        $connection = System::getContainer()->get('database_connection');
        $connection->transactional(static function ($db) use ($record): void {
            $current = $db->fetchAssociative('SELECT state, tstamp, document FROM tl_indices WHERE id = ? FOR UPDATE', [$record->id]);
            if ($current === false) {
                return;
            }
            if ($current['state'] !== $record->state || (int) $current['tstamp'] !== (int) $record->tstamp || $current['document'] !== $record->document) {
                if ($current['state'] === States::ACTIVE) {
                    // The remote delete already happened. Keep the newer local version and re-upload it.
                    $db->update('tl_indices', ['last_indexed' => 0], ['id' => $record->id]);
                }

                return;
            }

            if ($microdata = MicrodataModel::findByPid($record->id)) {
                while ($microdata->next()) {
                    $microdata->delete();
                }
            }
            $record->delete();
        });
    }

    protected function getDeleteIndexName(IndicesModel $record, bool $onlyMarked): string
    {
        $root = $this->getRootIdentifierFromIndicesId($record->id);
        if ($onlyMarked && $root === '' && empty($this->arrCredentials['singleDocument'])) {
            throw new \RuntimeException('Cannot determine the root of the search index for deletion.');
        }

        return $this->getIndexName($root);
    }

    protected function getRootIdentifierFromIndicesId($strIndicesId): string
    {
        $objIndicesModel = IndicesModel::findByPk($strIndicesId);
        if (!$objIndicesModel) {
            return '';
        }

        if (!$objIndicesModel->pageId) {
            return '';
        }

        $objPage = PageModel::findByPk($objIndicesModel->pageId);
        if (!$objPage) {
            return '';
        }

        $objPage->loadDetails();

        return (string) $objPage->rootId;
    }

    public function getIndexName($strRootIdentifier): string
    {
        $blnUseSingleDocument = (bool)($this->arrCredentials['singleDocument'] ?? false);
        if ($blnUseSingleDocument) {
            $strRootIdentifier = 'single';
        }

        return Elasticsearch::INDEX . '_' . $this->strSignature . ($strRootIdentifier ? '_' . $strRootIdentifier : '');
    }
}