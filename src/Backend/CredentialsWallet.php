<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Backend;

use Alnv\ProSearchIndexerContaoAdapterBundle\Controller\Backend\EmbeddingsController;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Messages;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Contao\BackendTemplate;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Contao\System;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

/**
 * Credit of the AI cloud as part of the module "Zugangsdaten" (do=searchcredentials&key=wallet), linked in the
 * palette "Semantische Suche und KI": account, credit, top-ups and invoices of the active license. Shown only
 * when the semantic search is enabled; the wallet endpoints of EmbeddingsController apply the same module rule.
 */
class CredentialsWallet
{
    public const string KEY = 'wallet';

    /**
     * Key callback of the back end module "searchcredentials".
     */
    public function render(): string
    {
        $template = new BackendTemplate('be_ps_credentials_wallet');
        $id = self::activeLicenceId();
        // back to the palette "Semantische Suche und KI" of the active license (the list without one)
        $template->backUrl = System::getContainer()->get('router')->generate('contao_backend', ['do' => EmbeddingsController::CREDENTIALS_MODULE] + (null === $id ? [] : ['act' => 'edit', 'id' => $id]));
        $template->backLabel = $GLOBALS['TL_LANG']['MSC']['backBT'] ?? 'Back';
        $template->backTitle = $GLOBALS['TL_LANG']['MSC']['backBTTitle'] ?? 'Back';

        $view = new BackendTemplate('be_ps_embeddings');
        $view->setData(self::viewData());
        $template->content = $view->parse();

        return $template->parse();
    }

    /**
     * Data of the wallet view (be_ps_embeddings): the wallet of the active license or an error with a link
     * back to the credentials.
     *
     * @return array<string, mixed>
     */
    public static function viewData(): array
    {
        $container = System::getContainer();

        if (!$container->get('security.helper')->isGranted(ContaoCorePermissions::USER_CAN_ACCESS_MODULE, EmbeddingsController::CREDENTIALS_MODULE)) {
            throw new AccessDeniedException('Access to the credit requires the credentials module.');
        }

        $credentialsUrl = $container->get('router')->generate('contao_backend', ['do' => EmbeddingsController::CREDENTIALS_MODULE]);

        if (!self::isAvailable()) {
            return ['error' => Messages::get('walletNeedsSemanticSearch'), 'credentialsUrl' => $credentialsUrl];
        }

        $id = self::activeLicenceId();

        if (null === $id) {
            return [
                'error' => $GLOBALS['TL_LANG']['MSC']['prosearchWalletNoLicence'] ?? 'There is no active license. Please save the credentials as a license first.',
                'credentialsUrl' => $credentialsUrl,
            ];
        }

        return EmbeddingDashboardView::data($credentialsUrl, $id);
    }

    /**
     * The credit is offered once the semantic search is enabled in the credentials.
     */
    public static function isAvailable(): bool
    {
        try {
            return System::getContainer()->get(EmbeddingSettings::class)->isEnabled();
        } catch (\Throwable) {
            return false;
        }
    }

    private static function activeLicenceId(): ?int
    {
        $credentials = System::getContainer()->get(LicenseProvider::class)->getCredentials();

        if (!\is_array($credentials) || 'licence' !== ($credentials['type'] ?? null) || (int)($credentials['id'] ?? 0) < 1) {
            return null;
        }

        return (int)$credentials['id'];
    }
}
