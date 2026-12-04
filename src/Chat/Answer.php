<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Chat;

/**
 * Result of AnswerService::answer(). Without answer, $reason names the cause:
 * "disabled", "query", "no_sources" or "no_answer" (the sources do not answer the query).
 */
final readonly class Answer
{
    /**
     * @param list<array{number: int, id: string, title: string, url: string}> $sources
     * @param list<int>                                                         $citations numbers of the cited sources
     * @param array{prompt_tokens: int, completion_tokens: int, total_tokens: int} $usage   empty for cached answers
     */
    public function __construct(
        public string $content,
        public array  $sources = [],
        public array  $citations = [],
        public string $reason = '',
        public bool   $cached = false,
        public array  $usage = ['prompt_tokens' => 0, 'completion_tokens' => 0, 'total_tokens' => 0],
        public string $model = '',
        public string $finishReason = '',
    )
    {
    }

    public static function none(string $reason, array $sources = []): self
    {
        return new self('', $sources, [], $reason);
    }

    public function hasAnswer(): bool
    {
        return '' !== $this->content;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'answer' => $this->hasAnswer() ? $this->content : null,
            'reason' => $this->reason,
            'sources' => $this->sources,
            'citations' => $this->citations,
            'cached' => $this->cached,
        ];
    }
}
