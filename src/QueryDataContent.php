<?php

declare(strict_types=1);

namespace TrueWatch\OpenAPI;

final class QueryDataContent
{
    /** @param QueryDataResult[] $data */
    public function __construct(
        public readonly array $data,
        public readonly array $declaration,
        public readonly array $raw,
    ) {
    }

    public static function fromArray(array $data): self
    {
        $items = [];
        foreach ($data['data'] ?? [] as $item) {
            if (is_array($item)) {
                $items[] = QueryDataResult::fromArray($item);
            }
        }
        return new self($items, is_array($data['declaration'] ?? null) ? $data['declaration'] : [], $data);
    }
}
