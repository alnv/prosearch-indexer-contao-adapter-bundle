<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Search;

use Alnv\ProSearchIndexerContaoAdapterBundle\Search\DisplayOptions;
use PHPUnit\Framework\TestCase;

final class DisplayOptionsTest extends TestCase
{
    public function testDefaultsWithoutModuleOrColumns(): void
    {
        foreach ([null, new \stdClass()] as $module) {
            $options = DisplayOptions::fromModule($module);

            $this->assertTrue($options->image);
            $this->assertSame([], $options->imageSize);
            $this->assertSame('both', $options->text);
            $this->assertSame(250, $options->summaryLength);
            $this->assertFalse($options->docType);
            $this->assertSame([], $options->hidden);

            foreach (DisplayOptions::HIDEABLE as $element) {
                $this->assertTrue($options->shows($element));
            }
        }
    }

    public function testValuesFromTheModule(): void
    {
        $options = DisplayOptions::fromModule((object) [
            'psShowImage' => '',
            'psImageSize' => serialize(['200', '100', 'crop']),
            'psResultText' => 'summary',
            'psSummaryLength' => '120',
            'psShowDocType' => '1',
            'psHideElements' => serialize(['url', 'groupHeadings', 'unknown']),
        ]);

        $this->assertFalse($options->image);
        $this->assertSame(['200', '100', 'crop'], $options->imageSize);
        $this->assertSame('summary', $options->text);
        $this->assertSame(120, $options->summaryLength);
        $this->assertTrue($options->docType);
        $this->assertSame(['url', 'groupHeadings'], $options->hidden);
        $this->assertFalse($options->shows('url'));
        $this->assertTrue($options->shows('status'));
    }

    public function testInvalidValuesFallBackToDefaults(): void
    {
        $options = DisplayOptions::fromModule((object) ['psResultText' => 'all', 'psSummaryLength' => '0', 'psHideElements' => 'garbage']);

        $this->assertSame('both', $options->text);
        $this->assertSame(250, $options->summaryLength);
        $this->assertSame([], $options->hidden);
        $this->assertSame(2000, DisplayOptions::fromModule((object) ['psSummaryLength' => '99999'])->summaryLength);
    }

    public function testTemplateDataWithDefaultsKeepsTheHit(): void
    {
        $hit = $this->hit();
        $data = (new DisplayOptions())->templateData($hit);

        $display = $data['display'];
        unset($data['display']);

        $this->assertSame($hit, $data);
        $this->assertSame(['image' => true, 'imageTag' => '', 'text' => 'both', 'url' => true, 'docType' => false, 'docTypeLabel' => '', 'headingLevel' => 2], $display);
        $this->assertSame('PDF', (new DisplayOptions(docType: true))->templateData(['doc_type' => 'file', 'url' => '/files/plan.pdf'] + $hit)['display']['docTypeLabel']);
    }

    public function testTemplateDataBlanksSwitchedOffParts(): void
    {
        $data = (new DisplayOptions(image: false, text: 'none', hidden: ['url']))->templateData($this->hit());

        $this->assertSame([], $data['mainImage']);
        $this->assertSame([], $data['images']);
        $this->assertSame('', $data['description']);
        $this->assertSame('', $data['summary']);
        // the link target is never removed, only the visible URL line
        $this->assertSame('/files/plan.pdf', $data['usedUrl']);
        $this->assertFalse($data['display']['url']);

        $this->assertSame('', (new DisplayOptions(text: 'summary'))->templateData($this->hit())['description']);
        $this->assertSame('Zusammenfassung', (new DisplayOptions(text: 'summary'))->templateData($this->hit())['summary']);
        $this->assertSame('', (new DisplayOptions(text: 'description'))->templateData($this->hit())['summary']);
        $this->assertSame('Beschreibung', (new DisplayOptions(text: 'description'))->templateData($this->hit())['description']);
    }

    public function testImageTag(): void
    {
        $image = ['path' => 'files/a.jpg'];

        $this->assertSame('', (new DisplayOptions())->imageTag($image));
        $this->assertSame('{{image::files/a.jpg?width=200&height=100&mode=crop&alt=}}', (new DisplayOptions(imageSize: ['200', '100', 'crop']))->imageTag($image));
        $this->assertSame('{{image::files/a.jpg?width=300&alt=}}', (new DisplayOptions(imageSize: ['300', '', '']))->imageTag($image));
        $this->assertSame('{{picture::files/a.jpg?size=5&alt=}}', (new DisplayOptions(imageSize: ['', '', '5']))->imageTag($image));
        $this->assertSame('{{picture::files/a.jpg?size=_teaser&alt=}}', (new DisplayOptions(imageSize: ['', '', '_teaser']))->imageTag($image));

        // icons, missing paths and paths that would break the insert tag keep the template's own output
        $sized = new DisplayOptions(imageSize: ['200', '100', 'crop']);
        $this->assertSame('', $sized->imageTag(['path' => 'files/a.svg', 'icon' => true]));
        $this->assertSame('', $sized->imageTag([]));
        $this->assertSame('', $sized->imageTag(['path' => 'files/a}}.jpg']));
        $this->assertSame('', $sized->imageTag(['path' => 'files/a.jpg?x=1']));
    }

    public function testDocTypeLabel(): void
    {
        $options = new DisplayOptions(docType: true);

        $this->assertSame('PDF', $options->docTypeLabel('pdf'));
        $this->assertSame('DOCX', $options->docTypeLabel(' docx '));
        $this->assertSame('XSS', $options->docTypeLabel('<x>s"s'));
        $this->assertSame('', $options->docTypeLabel('page'));
        $this->assertSame('', $options->docTypeLabel(''));
        $this->assertSame('PDF', $options->docTypeLabel('file', 'https://example.org/files/Mappe.PDF?x=1'));
        $this->assertSame('', $options->docTypeLabel('file', '/download'));
        $this->assertSame('', $options->docTypeLabel('file', '/files/a.verylongext'));
        $this->assertSame('', (new DisplayOptions())->docTypeLabel('pdf'));
    }

    public function testHeadingLevels(): void
    {
        $this->assertSame(2, DisplayOptions::groupHeadingLevel(null));
        $this->assertSame(2, DisplayOptions::groupHeadingLevel(serialize(['unit' => 'h1', 'value' => ''])));
        $this->assertSame(3, DisplayOptions::groupHeadingLevel(serialize(['unit' => 'h2', 'value' => 'Suche'])));
        $this->assertSame(6, DisplayOptions::groupHeadingLevel(serialize(['unit' => 'h6', 'value' => 'Suche'])));

        $options = DisplayOptions::fromModule((object) ['headline' => serialize(['unit' => 'h1', 'value' => 'Suche'])]);
        $this->assertSame(2, $options->groupHeadingLevel);
        // hit titles one below the category headings, on the category level in one flat list
        $this->assertSame(3, $options->hitHeadingLevel(true));
        $this->assertSame(2, $options->hitHeadingLevel(false));
        $this->assertSame(2, (new DisplayOptions(hidden: ['groupHeadings']))->hitHeadingLevel(true));
        $this->assertSame(6, (new DisplayOptions(groupHeadingLevel: 6))->hitHeadingLevel(true));
        $this->assertSame(3, (new DisplayOptions())->templateData($this->hit(), true)['display']['headingLevel']);
    }

    private function hit(): array
    {
        return [
            'title' => 'Plan',
            'description' => 'Beschreibung',
            'summary' => 'Zusammenfassung',
            'usedUrl' => '/files/plan.pdf',
            'mainImage' => ['path' => 'files/a.jpg'],
            'images' => [['path' => 'files/a.jpg']],
            'doc_type' => 'pdf',
        ];
    }
}
