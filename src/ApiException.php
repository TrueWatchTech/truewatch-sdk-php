<?php

declare(strict_types=1);

namespace TrueWatch\OpenAPI;

use RuntimeException;

final class ApiException extends RuntimeException
{
    public readonly int $httpStatus;
    public readonly string $errorCode;
    public readonly string $traceId;

    public function __construct(public readonly ApiResponseEnvelope $envelope)
    {
        parent::__construct($envelope->message !== '' ? $envelope->message : 'OpenAPI request failed');
        $this->httpStatus = $envelope->httpStatus;
        $this->errorCode = $envelope->errorCode;
        $this->traceId = $envelope->traceId;
    }
}
