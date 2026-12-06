<?php

declare(strict_types=1);

return [
    'enabled'     => (bool) env('TELEMETRY_ENABLED', true),
    'queue'       => env('TELEMETRY_QUEUE', 'telemetry'),
    'shard_count' => (int) env('TELEMETRY_SHARD_COUNT', 1),

    'ignore_prefixes' => [
        'css/',
        'js/',
        'images/',
        'build/',
        'favicon',
        'admin/telemetry',
        '_debugbar',
    ],
];
