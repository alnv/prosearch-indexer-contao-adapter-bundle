<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Functions;

/**
 * One entry of a function result (plain text values; the renderer escapes them).
 */
final readonly class FunctionResultItem
{
    /**
     * @param array<string, string> $meta further labelled values (e.g. "Ort" => "Großes Haus")
     */
    public function __construct(
        public string $title,
        public string $url = '',
        public string $text = '',
        public string $image = '',
        public string $date = '',
        public array  $meta = [],
    )
    {
    }

    /**
     * @return array{title: string, url: string, text: string, image: string, date: string, meta: array<string, string>}
     */
    public function toArray(): array
    {
        return ['title' => $this->title, 'url' => $this->url, 'text' => $this->text, 'image' => $this->image, 'date' => $this->date, 'meta' => $this->meta];
    }

    public static function fromArray(array $data): self
    {
        return new self((string)($data['title'] ?? ''), (string)($data['url'] ?? ''), (string)($data['text'] ?? ''), (string)($data['image'] ?? ''), (string)($data['date'] ?? ''), array_map('strval', (array)($data['meta'] ?? [])));
    }
}
