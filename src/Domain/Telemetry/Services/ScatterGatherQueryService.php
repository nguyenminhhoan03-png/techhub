<?php

declare(strict_types=1);

namespace Domain\Telemetry\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class ScatterGatherQueryService
{
    public function __construct(
        private readonly HashShardRouter $router,
    ) {}

    /**
     * @param array{
     *   ip?: string|null,
     *   path?: string|null,
     *   method?: string|null,
     *   status?: string|null,
     *   date_from?: string|null,
     *   date_to?: string|null,
     * } $filters
     */
    public function latestAccessLogs(array $filters = [], int $limit = 60): Collection
    {
        $ip = trim((string) ($filters['ip'] ?? ''));

        if ($ip !== '') {
            $shardId = $this->router->resolveShardId($ip);
            $conn = $this->router->connectionName($shardId);

            return $this->applyFilters(DB::connection($conn)->table('access_logs'), $filters)
                ->where('ip_address', $ip)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->limit($limit)
                ->get();
        }

        $merged = collect();
        foreach ($this->router->allConnections() as $conn) {
            $rows = $this->applyFilters(DB::connection($conn)->table('access_logs'), $filters)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->limit($limit)
                ->get();

            $merged = $merged->merge($rows);
        }

        return $merged->sortByDesc('created_at')->take($limit)->values();
    }

    public function topIps(int $limit = 8): Collection
    {
        $counts = [];
        foreach ($this->router->allConnections() as $conn) {
            $rows = DB::connection($conn)
                ->table('access_logs')
                ->selectRaw('ip_address, COUNT(*) as total')
                ->groupBy('ip_address')
                ->orderByDesc('total')
                ->limit($limit)
                ->get();

            foreach ($rows as $row) {
                $ip = (string) $row->ip_address;
                $counts[$ip] = ($counts[$ip] ?? 0) + (int) $row->total;
            }
        }

        arsort($counts);

        return collect($counts)
            ->take($limit)
            ->map(fn (int $total, string $ip) => (object) ['ip_address' => $ip, 'total' => $total])
            ->values();
    }

    public function topSearchKeywords(int $limit = 8): Collection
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

    private const BOT_PATTERNS = [
        'bot', 'crawl', 'spider', 'slurp', 'semrush', 'ahrefs', 'mj12bot',
        'dotbot', 'bingpreview', 'facebookexternalhit', 'meta-externalagent',
        'bytespider', 'gptbot', 'claudebot', 'petalbot', 'yandex', 'baidu',
        'duckduckbot', 'applebot', 'twitterbot', 'linkedinbot', 'whatsapp',
        'telegrambot', 'discordbot', 'curl/', 'wget/', 'python-requests',
        'go-http-client', 'httpclient', 'headlesschrome', 'lighthouse',
        'uptimerobot', 'pingdom', 'datadog', 'postman', 'insomnia',
    ];

    public static function isBotUserAgent(?string $userAgent): bool
    {
        $ua = strtolower(trim((string) $userAgent));
        if ($ua === '') {
            return true;
        }

        foreach (self::BOT_PATTERNS as $pattern) {
            if (str_contains($ua, $pattern)) {
                return true;
            }
        }

        return false;
    }

    /** @param array<string, mixed> $filters */
    private function applyFilters(Builder $query, array $filters): Builder
    {
        $traffic = trim((string) ($filters['traffic'] ?? ''));
        if ($traffic === 'human') {
            $query->whereNotNull('user_agent')->where('user_agent', '!=', '');
            foreach (self::BOT_PATTERNS as $pattern) {
                $query->whereRaw('LOWER(user_agent) NOT LIKE ?', ['%' . $pattern . '%']);
            }
        } elseif ($traffic === 'bot') {
            $query->where(function (Builder $q): void {
                $q->whereNull('user_agent')->orWhere('user_agent', '');
                foreach (self::BOT_PATTERNS as $pattern) {
                    $q->orWhereRaw('LOWER(user_agent) LIKE ?', ['%' . $pattern . '%']);
                }
            });
        }

        $path = trim((string) ($filters['path'] ?? ''));
        if ($path !== '') {
            $query->where('path', 'like', '%' . $path . '%');
        }

        $method = strtoupper(trim((string) ($filters['method'] ?? '')));
        if (in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            $query->where('method', $method);
        }

        $status = trim((string) ($filters['status'] ?? ''));
        if ($status === '2xx') {
            $query->whereBetween('status_code', [200, 299]);
        } elseif ($status === '3xx') {
            $query->whereBetween('status_code', [300, 399]);
        } elseif ($status === '4xx') {
            $query->whereBetween('status_code', [400, 499]);
        } elseif ($status === '5xx') {
            $query->where('status_code', '>=', 500);
        } elseif ($status === 'errors') {
            $query->where('status_code', '>=', 400);
        } elseif (ctype_digit($status)) {
            $query->where('status_code', (int) $status);
        }

        $dateFrom = trim((string) ($filters['date_from'] ?? ''));
        if ($dateFrom !== '') {
            $query->where('created_at', '>=', $dateFrom . ' 00:00:00');
        }

        $dateTo = trim((string) ($filters['date_to'] ?? ''));
        if ($dateTo !== '') {
            $query->where('created_at', '<=', $dateTo . ' 23:59:59');
        }

        return $query;
    }
}
