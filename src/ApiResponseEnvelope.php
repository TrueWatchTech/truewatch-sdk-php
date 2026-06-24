<?php

declare(strict_types=1);

namespace TrueWatch\OpenAPI;

final class ApiResponseEnvelope
{
    public function __construct(
        public readonly int $httpStatus,
        public readonly mixed $code,
        public readonly mixed $content,
        public readonly mixed $pageInfo,
        public readonly string $errorCode,
        public readonly string $message,
        public readonly bool $success,
        public readonly string $traceId,
        public readonly array $raw,
        public readonly string $rawBody,
    ) {
    }
}
