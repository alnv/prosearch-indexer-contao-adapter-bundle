<?php

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Modules;

use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Categories;
use Contao\BackendTemplate;
use Contao\Combiner;
use Contao\FrontendTemplate;
use Contao\Input;
use Contao\Module;
use Contao\PageModel;
use Contao\StringUtil;
use Contao\System;

class ElasticsearchModule extends Module
{

    protected $strTemplate = 'mod_elasticsearch';

    private static array $arrOutputCounter = [];

    private string $strOutputSuffix = '';

    public function generate(): string
    {

        if (System::getContainer()->get('request_stack')->getCurrentRequest()->get('_scope') == 'backend') {

            $objTemplate = new BackendTemplate('be_wildcard');
            $objTemplate->id = $this->id;
            $objTemplate->link = $this->name;
            $objTemplate->title = $this->headline;
            $objTemplate->href = 'contao?do=themes&amp;table=tl_module&amp;act=edit&amp;id=' . $this->id;
            $objTemplate->wildcard = '### ' . \strtoupper($GLOBALS['TL_LANG']['FMD']['elasticsearch'][0] ?? '') . ' ###';

            return $objTemplate->parse();
        }

        return parent::generate();
    }

    protected function compile()
    {
        global $objPage;

        $this->loadAssets();

        $this->strOutputSuffix = $this->getOutputSuffix();

        $this->Template->uniqueId = $this->id . $this->strOutputSuffix;
        $this->Template->rootPageId = $objPage->rootId;
        $this->Template->elementId = $this->getElementId();
        $this->Template->redirect = $this->getRedirectUrl();
        $this->Template->isResultPage = $this->isResultsPage();
        $this->Template->categoryOptions = (new Categories())->getTranslatedCategories();
        $this->Template->categories = StringUtil::deserialize($this->psSearchCategories, true);
        $this->Template->keywordLabel = $GLOBALS['TL_LANG']['MSC']['keywords'];
        $this->Template->search = StringUtil::specialchars($GLOBALS['TL_LANG']['MSC']['searchLabel']);
        $this->Template->keywords = $this->getKeywords();
        $this->Template->openAi = $this->psUseOpenAi && $this->psOpenAssistant;
        $this->Template->inputCategories = $this->getInputCategories();

        $objTemplate = new FrontendTemplate('j_elasticsearch');
        $objTemplate->setData($this->Template->getData());
        $this->Template->script = $objTemplate->parse();
    }

    protected function isResultsPage(): bool
    {

        global $objPage;

        return $objPage->id === $this->jumpTo;
    }

    protected function getRedirectUrl(): string
    {

        $strRedirect = '';

        if ($objPage = PageModel::findByPk($this->jumpTo)) {
            $strRedirect = $objPage->getFrontendUrl();
        }

        return $strRedirect;
    }

    protected function getInputCategories(): array
    {
        $varInputCategories = Input::get('categories') ?: null;

        if ($varInputCategories && \is_string($varInputCategories)) {
            $varInputCategories = [$varInputCategories];
        }

        if (!empty($varInputCategories) && \is_array($varInputCategories)) {
            return $varInputCategories;
        }

        return [];
    }

    protected function getElementId(): string
    {
        return 'id_search_' . $this->id . $this->strOutputSuffix;
    }

    protected function getKeywords(): string
    {
        return \trim(Input::get('q') ?: (Input::get('keywords') ?: ''));
    }

    protected function loadAssets(): void
    {
        $objCombiner = new Combiner();
        $objCombiner->add('bundles/alnvprosearchindexercontaoadapter/vue.min.js');
        $objCombiner->add('bundles/alnvprosearchindexercontaoadapter/vue-resource.min.js');
        $GLOBALS['TL_HEAD']['vue'] = '<script src="' . $objCombiner->getCombinedFile() . '"></script>';

        $objCombiner = new Combiner();
        $objCombiner->add('bundles/alnvprosearchindexercontaoadapter/autoComplete.min.js');
        $GLOBALS['TL_HEAD']['autoComplete'] = '<script src="' . $objCombiner->getCombinedFile() . '"></script>';

        if ($this->psPreventCssLoading) {
            return;
        }

        $objCombiner = new Combiner();
        $objCombiner->add('bundles/alnvprosearchindexercontaoadapter/default.scss');
        $objCombiner->add('bundles/alnvprosearchindexercontaoadapter/autoComplete.scss');
        $GLOBALS['TL_HEAD']['elasticsearch-default'] = '<link href="' . $objCombiner->getCombinedFile() . '" rel="stylesheet">';

        $objCombiner = new Combiner();
        $objCombiner->add('bundles/alnvprosearchindexercontaoadapter/elasticsearch.scss');
        $GLOBALS['TL_HEAD']['elasticsearch-custom'] = '<link href="' . $objCombiner->getCombinedFile() . '" rel="stylesheet">';
    }

    /**
     * Suffix that keeps IDs unique when the same module is rendered more than once
     * on a page (e.g. desktop and mobile). The first output keeps the plain IDs.
     */
    protected function getOutputSuffix(): string
    {
        $intId = (int) $this->id;
        self::$arrOutputCounter[$intId] = (self::$arrOutputCounter[$intId] ?? 0) + 1;

        return self::$arrOutputCounter[$intId] > 1 ? '_' . self::$arrOutputCounter[$intId] : '';
    }
}
