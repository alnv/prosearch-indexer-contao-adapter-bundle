<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Backend;

use Alnv\ProSearchIndexerContaoAdapterBundle\Controller\Backend\EmbeddingsController;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Contao\BackendModule;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Contao\System;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

final class WalletPage extends BackendModule
{
    protected $strTemplate = 'be_ps_embeddings';

    protected function compile(): void
    {
        if (!$this->hasAccess()) {
            throw new AccessDeniedException('Access to the ProSearch wallet requires the embeddings and the credentials module.');
        }

        $router = System::getContainer()->get('router');
        $credentialsUrl = $router->generate('contao_backend', ['do' => EmbeddingsController::CREDENTIALS_MODULE]);
        $id = $this->activeLicenceId();

        if (null === $id) {
            $this->Template->setData([
                'error' => $GLOBALS['TL_LANG']['MSC']['prosearchWalletNoLicence'] ?? 'There is no active license. Please save the credentials as a license first.',
                'credentialsUrl' => $credentialsUrl,
            ]);

            return;
        }

        $this->Template->setData(EmbeddingDashboardView::data($credentialsUrl, $id));
    }

    private function hasAccess(): bool
    {
        $security = System::getContainer()->get('security.helper');

        return $security->isGranted(ContaoCorePermissions::USER_CAN_ACCESS_MODULE, EmbeddingsController::CREDENTIALS_MODULE)
            && $security->isGranted(ContaoCorePermissions::USER_CAN_ACCESS_MODULE, EmbeddingsController::MODULE);
    }

    private function activeLicenceId(): ?int
    {
        $credentials = System::getContainer()->get(LicenseProvider::class)->getCredentials();

        if (!\is_array($credentials) || 'licence' !== ($credentials['type'] ?? null) || (int)($credentials['id'] ?? 0) < 1) {
            return null;
        }

        return (int)$credentials['id'];
    }

}