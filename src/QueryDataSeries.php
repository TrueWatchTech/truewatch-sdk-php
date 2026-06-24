<?php

declare(strict_types=1);

namespace TrueWatch\OpenAPI;

final class QueryDataSeries
{
    public function __construct(
        public readonly array $columns,
        public readonly array $values,
        public readonly ?string $name,
        public readonly array $units,
        public readonly array $raw,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            columns: is_array($data['columns'] ?? null) ? $data['columns'] : [],
            values: is_array($data['values'] ?? null) ? $data['values'] : [],
            name: isset($data['name']) ? (string) $data['name'] : null,
            units: is_array($data['units'] ?? null) ? $data['units'] : [],
            raw: $data,
        );
    }
}
