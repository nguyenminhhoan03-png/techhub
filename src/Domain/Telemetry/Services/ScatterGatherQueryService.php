<?php

declare(strict_types=1);

namespace Domain\Telemetry\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class ScatterGatherQueryService
{
    public function __construct(
        private readonly HashShardRouter $router,
    ) {}

    public function latestAccessLogs(?string $ip = null, ?int $statusCode = null, int $limit = 50): Collection
    {
        if ($ip !== null && trim($ip) !== '') {
            $shardId = $this->router->resolveShardId($ip);
            $conn = $this->router->connectionName($shardId);

            return DB::connection($conn)
                ->table('access_logs')
                ->where('ip_address', trim($ip))
                ->when($statusCode, fn ($q) => $q->where('status_code', $statusCode))
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->limit($limit)
                ->get();
        }

        $merged = collect();
        foreach ($this->router->allConnections() as $conn) {
            $rows = DB::connection($conn)
                ->table('access_logs')
                ->when($statusCode, fn ($q) => $q->where('status_code', $statusCode))
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->limit($limit)
                ->get();

            $merged = $merged->merge($rows);
        }

        return $merged->sortByDesc('created_at')->take($limit)->values();
    }

    public function topSearchKeywords(int $limit = 10): Collection
    {
        $counts = [];
        foreach ($this->router->allConnections() as $conn) {
            $rows = DB::connection($conn)
                ->table('behavior_events')
                ->selectRaw('keyword, COUNT(*) as total')
                ->where('event_type', 'search')
                ->whereNotNull('keyword')
                ->groupBy('keyword')
                ->orderByDesc('total')
                ->limit($limit)
                ->get();

            foreach ($rows as $row) {
                $kw = (string) $row->keyword;
                $counts[$kw] = ($counts[$kw] ?? 0) + (int) $row->total;
            }
        }

        arsort($counts);

        return collect($counts)
            ->take($limit)
            ->map(fn (int $total, string $keyword) => (object) ['keyword' => $keyword, 'total' => $total])
            ->values();
    }

    /**
     * @return array<int, array{shard: int, connection: string, total_logs: int, errors_4xx: int, errors_5xx: int}>
     */
    public function shardStats(): array
    {
        $stats = [];
        foreach ($this->router->allConnections() as $shardId => $conn) {
            $stats[] = [
                'shard'      => $shardId,
                'connection' => $conn,
                'total_logs' => DB::connection($conn)->table('access_logs')->count(),
                'errors_4xx' => DB::connection($conn)->table('access_logs')->whereBetween('status_code', [400, 499])->count(),
                'errors_5xx' => DB::connection($conn)->table('access_logs')->where('status_code', '>=', 500)->count(),
            ];
        }

        return $stats;
    }
}
