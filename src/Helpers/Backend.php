<?php

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Helpers;

use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Messages;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\Queue\IndexSynchronizer;
use Alnv\ProSearchIndexerContaoAdapterBundle\Models\IndicesModel;
use Contao\Controller;
use Contao\DC_Table;
use Contao\Message;
use Contao\System;

class Backend
{
    public function reIndexSite(DC_Table $objDataContainer): void
    {
        $objContainer = System::getContainer();
        $strBackUrl = 'contao?do=indices&rt=' . $objContainer->get('contao.csrf.token_manager')->getDefaultTokenValue();

        $objIndicesModel = IndicesModel::findByPk($objDataContainer->id);

        if (!$objIndicesModel) {
            Message::addError(Messages::get('documentNotFound'));
            Controller::redirect($strBackUrl);
        }

        $intId = (int)$objIndicesModel->id;
        $objContainer->get(IndicesRepository::class)->requeue([$intId]);
        $objReport = $objContainer->get(IndexSynchronizer::class)->run(ids: [$intId]);

        if ($objReport->indexed > 0) {
            Message::addConfirmation(Messages::get('documentTransferred'));
        } elseif ($objReport->deleted > 0) {
            Message::addConfirmation(Messages::get('documentRemoved'));
        } else {
            Message::addInfo(Messages::get('documentQueued') . ($objReport->errors ? ' ' . Messages::get('errors', implode(' | ', $objReport->errors)) : ''));
        }

        Controller::redirect($strBackUrl);
    }
}
