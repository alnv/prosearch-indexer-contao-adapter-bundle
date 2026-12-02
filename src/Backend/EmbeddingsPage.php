<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Backend;

use Alnv\ProSearchIndexerContaoAdapterBundle\Controller\Backend\EmbeddingsController;
use Contao\BackendModule;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Contao\System;


class EmbeddingsPage extends BackendModule
{
    protected $strTemplate = 'be_ps_embeddings';

    protected function compile(): void
    {
        $container = System::getContainer();
        $credentialsUrl = $container->get('security.helper')->isGranted(ContaoCorePermissions::USER_CAN_ACCESS_MODULE, EmbeddingsController::CREDENTIALS_MODULE)
            ? $container->get('router')->generate('contao_backend', ['do' => EmbeddingsController::CREDENTIALS_MODULE])
            : null;

        $this->Template->setData(EmbeddingDashboardView::data($credentialsUrl));
    }
}
