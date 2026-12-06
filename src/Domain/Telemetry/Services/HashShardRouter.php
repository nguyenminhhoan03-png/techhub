<?php

declare(strict_types=1);

namespace Domain\Telemetry\Services;

final class HashShardRouter
{
    public function shardCount(): int
    {
        return max(1, (int) config('telemetry.shard_count', 1));
    }

    public function resolveShardId(string $ipAddress): int
    {
        if ($this->shardCount() === 1) {
            return 0;
        }

        return abs(crc32(trim($ipAddress))) % $this->shardCount();
    }

    public function connectionName(int $shardId): string
    {
        $named = "telemetry_shard_{$shardId}";

        if (config("database.connections.{$named}")) {
            return $named;
        }

        return (string) config('database.default');
    }

    /** @return array<int, string> */
    public function allConnections(): array
    {
        $connections = [];
        for ($i = 0; $i < $this->shardCount(); $i++) {
            $connections[$i] = $this->connectionName($i);
        }

        return $connections;
    }
}
