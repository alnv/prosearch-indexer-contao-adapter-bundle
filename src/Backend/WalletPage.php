<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Backend;

use Alnv\ProSearchIndexerContaoAdapterBundle\Controller\Backend\EmbeddingsController;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Contao\BackendModule;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Contao\System;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

/**
 * Back end module "prosearchwallet": wallet (credit, top-ups, invoices) of the active licence.
 *
 * The wallet endpoints of EmbeddingsController require access to both the embeddings and the
 * credentials module and only accept the id of the active licence row, so the page applies the same rules.
 */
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
                'error' => $GLOBALS['TL_LANG']['MSC']['prosearchWalletNoLicence']
                    ?? ('de' === $this->language() ? 'Es ist keine aktive Lizenz hinterlegt. Bitte zuerst die Zugangsdaten als Lizenz speichern.' : 'There is no active licence. Please save the credentials as a licence first.'),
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

    private function language(): string
    {
        return str_starts_with((string)($GLOBALS['TL_LANGUAGE'] ?? 'en'), 'de') ? 'de' : 'en';
    }
}
