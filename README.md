# TrueWatch OpenAPI PHP SDK

Generated PHP 8.1+ SDK for TrueWatch OpenAPI. The SDK uses Composer PSR-4 autoloading and only requires `ext-json` and `ext-curl`.

## Use locally

```bash
python3 tools/openapi_sdk/generate.py --source-root /Users/livesite/Desktop/front/cloudcare-forethought-backend --target php
cd ../truewatch-sdk-php
composer dump-autoload
```

## Create a client

```php
<?php

use TrueWatch\OpenAPI\Client;
use TrueWatch\OpenAPI\ApiException;

$client = new Client(
    baseUrl: 'https://openapi.truewatch.com',
    apiKey: 'YOUR_DF_API_KEY',
    timeoutSeconds: 30,
    headers: ['X-Source' => 'internal-tool'],
);
```

## Calls

```php
$response = $client->board->list([
    'query' => ['pageIndex' => 1, 'pageSize' => 10],
]);

$dashboard = $client->board->get([
    'path' => ['dashboard_uuid' => 'dsbd_xxxx32'],
]);

$updated = $client->workspace->modify([
    'body' => ['name' => 'demo workspace'],
]);
```

## Query data typed content

```php
$response = $client->queryData->queryDataV1([
    'body' => [
        'queries' => [[
            'qtype' => 'dql',
            'query' => [
                'q' => 'M::`cpu`:(avg(`usage_idle`))',
                'timeRange' => [1708911106000, 1708912906999],
                'interval' => 10,
                'maxPointCount' => 720,
                'tz' => 'Asia/Shanghai',
            ],
        ]],
        'fieldTagDescNeeded' => false,
    ],
]);

foreach ($response->content->data as $item) {
    foreach ($item->series as $series) {
        var_dump($series->columns, $series->values);
    }
}
```

## Error handling

```php
try {
    $client->board->list(['query' => ['pageIndex' => 1, 'pageSize' => 10]]);
} catch (ApiException $error) {
    echo $error->httpStatus . PHP_EOL;
    echo $error->errorCode . PHP_EOL;
    echo $error->traceId . PHP_EOL;
}
```
