<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Backend;

use Alnv\ProSearchIndexerContaoAdapterBundle\Controller\Backend\EmbeddingsController;
use Alnv\ProSearchIndexerContaoAdapterBundle\Controller\Backend\SearchStatsController;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Messages;
use Contao\BackendModule;
use Contao\BackendTemplate;
use Contao\BackendUser;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Contao\Environment;
use Contao\Input;
use Contao\System;

/**
 * Back end module "Analyse" (searchanalytics): search analytics (AI answers, data sources) and the status,
 * usage and queue of the semantic search as tabs of one page. Only the active tab is rendered, so each tab
 * loads its own script.
 */
class AnalyticsPage extends BackendModule
{
    public const string MODULE = 'searchanalytics';
    public const string TAB_SEARCH = 'search';
    public const string TAB_SEMANTIC = 'semantic';

    private const string ASSET_DIR = 'bundles/alnvprosearchindexercontaoadapter/';

    protected $strTemplate = 'be_ps_analytics';

    protected function compile(): void
    {
        $tab = self::TAB_SEMANTIC === Input::get('tab') ? self::TAB_SEMANTIC : self::TAB_SEARCH;
        $router = System::getContainer()->get('router');
        $tabs = [];

        foreach ([self::TAB_SEARCH, self::TAB_SEMANTIC] as $key) {
            $tabs[] = [
                'key' => $key,
                'label' => Messages::get('analyticsTab_' . $key),
                'url' => $router->generate('contao_backend', ['do' => self::MODULE] + (self::TAB_SEARCH === $key ? [] : ['tab' => $key])),
                'active' => $key === $tab,
            ];
        }

        $content = self::TAB_SEMANTIC === $tab ? $this->semantic() : $this->search();

        $this->Template->analyticsCss = self::assetUrl('analytics.css');
        $this->Template->tabs = $tabs;
        $this->Template->tabsLabel = Messages::get('analyticsTabs');
        $this->Template->content = $content->parse();
    }

    private function search(): BackendTemplate
    {
        $router = System::getContainer()->get('router');
        $template = new BackendTemplate('be_ps_search_dashboard');
        $template->config = [
            'endpoints' => [
                'overview' => $router->generate('prosearch_search_stats_overview'),
                'terms' => $router->generate('prosearch_search_stats_terms'),
                'term' => $router->generate('prosearch_search_stats_term'),
                'export' => $router->generate('prosearch_search_stats_export'),
            ],
            'logUrl' => BackendUser::getInstance()->hasAccess('stats', 'modules') ? $router->generate('contao_backend', ['do' => 'stats']) : null,
            'language' => Messages::language(),
            'timezone' => date_default_timezone_get(),
            'module' => SearchStatsController::MODULE,
        ];
        $template->noscript = Messages::get('noscript');
        $template->chartJs = self::assetUrl('chart.umd.min.js');
        $template->dashboardJs = self::assetUrl('search-dashboard.js');
        $template->dashboardCss = self::assetUrl('search-dashboard.css');

        return $template;
    }

    private function semantic(): BackendTemplate
    {
        $container = System::getContainer();
        $credentialsUrl = $container->get('security.helper')->isGranted(ContaoCorePermissions::USER_CAN_ACCESS_MODULE, EmbeddingsController::CREDENTIALS_MODULE)
            ? $container->get('router')->generate('contao_backend', ['do' => EmbeddingsController::CREDENTIALS_MODULE])
            : null;

        $template = new BackendTemplate('be_ps_embeddings');
        $template->setData(EmbeddingDashboardView::data($credentialsUrl));

        return $template;
    }

    public static function assetUrl(string $file): string
    {
        $container = System::getContainer();
        $projectDir = $container->getParameter('kernel.project_dir');
        $webDir = $container->hasParameter('contao.web_dir') ? (string)$container->getParameter('contao.web_dir') : $projectDir . '/public';
        $mtime = @filemtime($webDir . '/' . self::ASSET_DIR . $file) ?: @filemtime(__DIR__ . '/../Resources/public/' . $file) ?: 0;

        return Environment::get('path') . '/' . self::ASSET_DIR . $file . '?v=' . $mtime;
    }
}
