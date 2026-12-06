<?php

declare(strict_types=1);

namespace Domain\Telemetry\Jobs;
use Domain\Telemetry\Services\HashShardRouter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

final class RecordAccessLogJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly array $payload,
    ) {
        $this->onQueue((string) config('telemetry.queue', 'telemetry'));
    }


    public function handle(HashShardRouter $router): void
    {
        $ip = (string) ($this->payload['ip_address'] ?? '0.0.0.0');
        $shardId = $router->resolveShardId($ip);
        $connection = $router->connectionName($shardId);

        $logData = Arr::except($this->payload, ['search_keyword']);

        DB::connection($connection)->table('access_logs')->insert([
            ...$logData,
            'shard_id'   => $shardId,
            'created_at' => now(),
        ]);

        if (! empty($this->payload['search_keyword'])) {
            DB::connection($connection)->table('behavior_events')->insert([
                'ip_address'  => $ip,
                'user_id'     => $this->payload['user_id'] ?? null,
                'event_type'  => 'search',
                'target_slug' => $this->payload['path'] ?? null,
                'keyword'     => mb_substr((string) $this->payload['search_keyword'], 0, 150),
                'metadata'    => json_encode(['route' => $this->payload['route_name'] ?? null]),
                'shard_id'    => $shardId,
                'created_at'  => now(),
            ]);
        }

    }
}

