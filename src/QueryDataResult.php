<?php

declare(strict_types=1);

namespace TrueWatch\OpenAPI;

final class QueryDataResult
{
    /** @param QueryDataSeries[] $series */
    public function __construct(
        public readonly array $series,
        public readonly array $raw,
        public readonly string $asyncId = '',
        public readonly array $columnNames = [],
        public readonly bool $complete = false,
        public readonly string $cost = '',
        public readonly ?int $interval = null,
        public readonly ?float $nextCursorTime = null,
        public readonly ?int $totalHits = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        $series = [];
        foreach ($data['series'] ?? [] as $item) {
            if (is_array($item)) {
                $series[] = QueryDataSeries::fromArray($item);
            }
        }
        return new self(
            series: $series,
            raw: $data,
            asyncId: (string) ($data['async_id'] ?? ''),
            columnNames: is_array($data['column_names'] ?? null) ? $data['column_names'] : [],
            complete: (bool) ($data['complete'] ?? false),
            cost: (string) ($data['cost'] ?? ''),
            interval: isset($data['interval']) ? (int) $data['interval'] : null,
            nextCursorTime: isset($data['next_cursor_time']) ? (float) $data['next_cursor_time'] : null,
            totalHits: isset($data['total_hits']) ? (int) $data['total_hits'] : null,
        );
    }
}
