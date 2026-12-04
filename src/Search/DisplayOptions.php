<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Search;

use Contao\StringUtil;

/**
 * Which parts of the search results a front end module shows (tl_module, legend "display_legend").
 * Used for the server-side rendering and the AJAX results alike, so both look the same.
 *
 * Backwards compatible: the defaults (and the SQL defaults of the columns) reproduce the output before these
 * options existed. Elements are switched off with a "hide" list, so an empty field always means "as before".
 */
final class DisplayOptions
{
    public const array TEXTS = ['both', 'summary', 'description', 'none'];

    /** Elements of the "hide" list (psHideElements). "Load more" is always shown when there are more pages. */
    public const array HIDEABLE = ['url', 'status', 'didYouMean', 'categoryFilter', 'groupHeadings'];

    public const int DEFAULT_SUMMARY_LENGTH = 250;

    /**
     * @param list<string> $hidden
     * @param array{0?: string, 1?: string, 2?: string} $imageSize Contao image size (width, height, mode or size id)
     */
    public function __construct(
        public readonly bool $image = true,
        public readonly array $imageSize = [],
        public readonly string $text = 'both',
        public readonly int $summaryLength = self::DEFAULT_SUMMARY_LENGTH,
        public readonly bool $docType = false,
        public readonly array $hidden = [],
        public readonly int $groupHeadingLevel = 2,
    ) {
    }

    /**
     * @param object|null $module tl_module record (ModuleModel or a front end module); null = defaults
     */
    public static function fromModule(?object $module): self
    {
        if (null === $module) {
            return new self();
        }

        $text = (string) ($module->psResultText ?? '');
        $length = (int) ($module->psSummaryLength ?? 0);
        $size = StringUtil::deserialize($module->psImageSize ?? null, true);

        return new self(
            // column missing (contao:migrate not run yet) = shown, like before
            image: '' !== (string) ($module->psShowImage ?? '1'),
            imageSize: array_map('strval', array_slice(array_values($size), 0, 3)),
            text: \in_array($text, self::TEXTS, true) ? $text : 'both',
            summaryLength: $length > 0 ? min($length, 2000) : self::DEFAULT_SUMMARY_LENGTH,
            docType: '1' === (string) ($module->psShowDocType ?? ''),
            hidden: array_values(array_intersect(self::HIDEABLE, StringUtil::deserialize($module->psHideElements ?? null, true))),
            groupHeadingLevel: self::groupHeadingLevel($module->headline ?? null),
        );
    }

    /**
     * Level of the category headings: one below the module headline, h2 without one (as SearchModuleTrait).
     */
    public static function groupHeadingLevel(mixed $headline): int
    {
        $headline = StringUtil::deserialize($headline, true);

        if (!empty($headline['value']) && preg_match('/^h([1-6])$/', (string) ($headline['unit'] ?? ''), $match)) {
            return min(6, (int) $match[1] + 1);
        }

        return 2;
    }

    /**
     * Heading level of a hit title, so screen reader users can jump from hit to hit: one below the category
     * headings, or the category level itself when the results are one list.
     */
    public function hitHeadingLevel(bool $grouped): int
    {
        return $grouped && $this->shows('groupHeadings') ? min(6, $this->groupHeadingLevel + 1) : $this->groupHeadingLevel;
    }

    public function shows(string $element): bool
    {
        return !\in_array($element, $this->hidden, true);
    }

    /**
     * Data for the hit template (elasticsearch_result): a copy of the parsed hit. Switched-off image and texts are
     * emptied, so custom templates that check "if ($this->description)" follow the options as well. usedUrl is never
     * emptied (templates use it for the link); the URL line and the type badge use $this->display.
     *
     * @param array<string, mixed> $hit
     *
     * @return array<string, mixed>
     */
    public function templateData(array $hit, bool $grouped = false): array
    {
        if (!$this->image) {
            $hit['mainImage'] = [];
            $hit['images'] = [];
        }

        if ('summary' === $this->text || 'none' === $this->text) {
            $hit['description'] = '';
        }

        if ('description' === $this->text || 'none' === $this->text) {
            $hit['summary'] = '';
        }

        $hit['display'] = [
            'image' => $this->image,
            'imageTag' => $this->imageTag($hit['mainImage'] ?? []),
            'text' => $this->text,
            'url' => $this->shows('url'),
            'docType' => $this->docType,
            'docTypeLabel' => $this->docTypeLabel((string) ($hit['doc_type'] ?? ''), (string) ($hit['url'] ?? $hit['usedUrl'] ?? '')),
            'headingLevel' => $this->hitHeadingLevel($grouped),
        ];

        return $hit;
    }

    /**
     * Insert tag for the main image in the configured size; '' = the template's own output (as before).
     *
     * @param array<string, mixed> $image
     */
    public function imageTag(array $image): string
    {
        $path = (string) ($image['path'] ?? '');

        if ([] === array_filter($this->imageSize) || '' === $path || !empty($image['icon']) || str_contains($path, '}') || str_contains($path, '?')) {
            return '';
        }

        [$width, $height, $mode] = $this->imageSize + ['', '', ''];

        // predefined size (id of tl_image_size or "_name" of the config)
        if ('' !== $mode && (ctype_digit($mode) || str_starts_with($mode, '_'))) {
            return '{{picture::'.$path.'?size='.rawurlencode($mode).'&alt=}}';
        }

        $query = array_filter(['width' => (int) $width ?: null, 'height' => (int) $height ?: null, 'mode' => $mode ?: null]);

        return '{{image::'.$path.'?'.http_build_query($query + ['alt' => ''], '', '&').'}}';
    }

    /**
     * Badge text of a document: "PDF", "DOCX" … (pages have none). Documents indexed as "file" get the extension of
     * their URL.
     */
    public function docTypeLabel(string $docType, string $url = ''): string
    {
        $docType = strtolower(trim($docType));

        if ('file' === $docType) {
            $docType = strtolower(pathinfo((string) parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));
        }

        if (!$this->docType || \in_array($docType, ['page', 'file'], true)) {
            return '';
        }

        $docType = preg_replace('/[^a-z0-9]/', '', $docType) ?? '';

        return \strlen($docType) > 5 ? '' : strtoupper($docType);
    }
}
