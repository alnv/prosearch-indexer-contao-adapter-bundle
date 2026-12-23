<?php

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Search;

use Alnv\ProSearchIndexerContaoAdapterBundle\Adapter\Adapter;
use Alnv\ProSearchIndexerContaoAdapterBundle\Adapter\Options;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Logger;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Text;
use Alnv\ProSearchIndexerContaoAdapterBundle\Models\IndicesModel;
use Contao\CoreBundle\Monolog\ContaoContext;
use Contao\CoreBundle\Search\Document;
use Contao\File;
use Contao\FilesModel;
use Contao\Frontend;
use Contao\PageModel;
use Contao\StringUtil;
use Contao\System;
use Psr\Log\LogLevel;
use Smalot\PdfParser\Parser;
use Symfony\Component\DomCrawler\Crawler;

class PDFIndices extends Searcher
{

    public function __construct(Document $document, array $meta = [])
    {

        try {
            $strLanguage = $document->getContentCrawler()->filterXPath('//html[@lang]')->first()->attr('lang');
        } catch (\Exception $e) {
            $strLanguage = 'en';
        }

        $_strUrl = $document->getUri()->__toString();
        $arrDomain = parse_url($_strUrl);
        $strDomain = ($arrDomain['scheme'] ?? '')
            . '://'
            . ($arrDomain['host'] ?? '')
            . (isset($arrDomain['port']) && $arrDomain['port'] ? ':' . $arrDomain['port'] : '');

        $strHtml = $document->getBody();
        $this->objCrawler = new Crawler($strHtml);
        $objLinks = $this->objCrawler->filterXPath("//a");

        foreach ($objLinks as $objLink) {
            $strHref = $objLink->getAttribute('href');
            if (!$strHref || !$this->isPdf($strHref)) continue;

            $arrUrl = \parse_url($strHref);
            $strFile = '';

            if (\stripos(($arrUrl['path'] ?? ''), '.pdf') !== false) {
                $strFile = \ltrim($arrUrl['path'], '/');
            } elseif (isset($arrUrl['query'])) {
                \parse_str($arrUrl['query'], $params);
                if (\is_string($params['p'] ?? null) && \stripos($params['p'], '.pdf') !== false) {
                    $strFile = 'files/' . $params['p'];
                }
            }

            if (!$strFile) {
                continue;
            }

            $objFile = FilesModel::findByPath($strFile);
            if (!$objFile) {
                $objFile = FilesModel::findByPath(rawurldecode($strFile));
            }

            if (!$objFile) continue;

            $_File = new File($objFile->path);
            if (!$_File->exists() || !$_File->isUnprotected()) {
                $objProtected = IndicesModel::findByUrl($strDomain . '/' . $objFile->path);
                if ($objProtected) {
                    $objProtected->state = States::DELETE;
                    $objProtected->save();
                }

                continue;
            }

            if (($_File->filesize / 1000001) > 5) {
                System::getContainer()
                    ->get('monolog.logger.contao')
                    ->log(LogLevel::ERROR, 'PDF Parser (' . $objFile->path . '): MAX 5MB allowed!', ['contao' => new ContaoContext(__CLASS__ . '::' . __FUNCTION__)]);

                continue;
            }

            $arrMeta = Frontend::getMetaData(StringUtil::deserialize($objFile->meta), $strLanguage);

            $strNodeContent = Text::tokenize($objLink->textContent);
            $strTitleAttr = $objLink->getAttribute('title');
            $strMetaDescription = $arrMeta['caption'] ?? '';
            $strMetaTitle = $arrMeta['title'] ?? '';
            $strMetaAlt = $arrMeta['alt'] ?? '';
            $strFilename = StringUtil::specialchars($_File->basename);

            try {
                $objParser = new Parser();
                $strRootDir = System::getContainer()->getParameter('kernel.project_dir');
                $objPdf = $objParser->parseFile($strRootDir . '/' . $objFile->path);

                $arrText = [$strNodeContent, $strTitleAttr, $strMetaDescription, $strMetaTitle, $strMetaAlt, $strFilename];
                $arrText = array_filter($arrText);

                $arrDocument = [
                    'text' => $arrText,
                    'document' => [Text::tokenize(Text::toValidUtf8($objPdf->getText()))],
                    'strong' => [],
                    'h1' => [],
                    'h2' => [],
                    'h3' => [],
                    'h4' => [],
                    'h5' => [],
                    'h6' => []
                ];

                if ($strNodeContent) {
                    $arrDocument['strong'][] = $strNodeContent;
                }

                $strUrl = $strDomain . '/' . $objFile->path;

                $objIndicesModel = IndicesModel::findByUrl($strUrl);
                if (!$objIndicesModel) {
                    $objIndicesModel = new IndicesModel();
                }

                $arrSettings = StringUtil::deserialize($objIndicesModel->settings, true);

                if (in_array('preventIndex', $arrSettings)) {
                    continue;
                }

                $objPage = PageModel::findByPk($meta['pageId']);
                $objPage->loadDetails();

                if (!in_array('preventIndexMetadata', $arrSettings)) {
                    $objIndicesModel->images = ['assets/contao/images/pdf.svg'];
                    $objIndicesModel->title = (($strMetaTitle ?: ($strTitleAttr ?: $strNodeContent)) ?: $strFilename);
                    $objIndicesModel->description = ($strMetaDescription ?: $strMetaAlt);
                }

                $objIndicesModel->markContentChanged();
                $objIndicesModel->url = $strUrl;
                $objIndicesModel->origin_url = $_strUrl;
                $objIndicesModel->state = States::ACTIVE;
                $objIndicesModel->language = $strLanguage;
                $objIndicesModel->types = ['pdf'];
                $objIndicesModel->pageId = $objPage->id;
                $objIndicesModel->document = serialize($arrDocument);
                $objIndicesModel->domain = $document->getUri()->getHost();
                $objIndicesModel->doc_type = 'file';
                $objIndicesModel->save();

                if ($objIndicesModel->last_indexed && strtotime('+3 hours', $objIndicesModel->last_indexed) > time()) {
                    continue;
                }

                $objOptions = new Options();
                $objOptions->setLanguage($strLanguage);
                $objOptions->setRootPageId($objPage->rootId);

                (new Adapter())->getInstance($objOptions->getOptions())->indexDocuments($objIndicesModel->id);

            } catch (\Exception $exception) {
                Logger::set($exception->getMessage(), LogLevel::ERROR, __CLASS__ . '::' . __FUNCTION__);
            }
        }
    }

    protected function isPdf(string $url): bool
    {

        $arrUrl = \parse_url($url) ?: [];
        \parse_str($arrUrl['query'] ?? '', $arrParams);

        $strParam = $arrParams['p'] ?? '';

        return \str_ends_with(\strtolower($arrUrl['path'] ?? ''), '.pdf')
            || (\is_string($strParam) && \str_ends_with(\strtolower($strParam), '.pdf'));
    }
}