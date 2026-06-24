<?php

declare(strict_types=1);

namespace TrueWatch\OpenAPI;

use BadMethodCallException;

final class ModuleClient
{
    private array $endpoints = [];

    public function __construct(private readonly Client $client, public readonly string $module, array $endpoints)
    {
        foreach ($endpoints as $endpoint) {
            $this->endpoints[$endpoint['phpAction']] = $endpoint;
        }
    }

    public function __call(string $name, array $arguments): ApiResponseEnvelope
    {
        if (!array_key_exists($name, $this->endpoints)) {
            throw new BadMethodCallException("Unknown OpenAPI operation {$this->module}.{$name}");
        }
        $request = $arguments[0] ?? [];
        if (!is_array($request)) {
            throw new BadMethodCallException('OpenAPI request options must be an array');
        }
        return $this->client->request($this->endpoints[$name], $request);
    }
}
