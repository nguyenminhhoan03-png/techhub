<?php

declare(strict_types=1);

namespace Domain\Telemetry\Http\Controllers;

use Domain\Telemetry\Services\HashShardRouter;
use Domain\Telemetry\Services\ScatterGatherQueryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

final class AdminTelemetryController
{
    public function index(
        Request $request,
        ScatterGatherQueryService $queryService,
        HashShardRouter $router,
    ): View {
        $filters = [
            'ip'        => trim((string) $request->query('ip', '')) ?: null,
            'path'      => trim((string) $request->query('path', '')) ?: null,
            'method'    => trim((string) $request->query('method', '')) ?: null,
            'status'    => trim((string) $request->query('status', '')) ?: null,
            'traffic'   => trim((string) $request->query('traffic', '')) ?: null,
            'date_from' => trim((string) $request->query('date_from', '')) ?: null,
            'date_to'   => trim((string) $request->query('date_to', '')) ?: null,
        ];
        $limit = (int) $request->query('limit', 60);
        if (! in_array($limit, [50, 60, 100, 200], true)) {
            $limit = 60;
        }

        $shardStats = $queryService->shardStats();
        $logs = $queryService->latestAccessLogs($filters, $limit);
        $topKeywords = $queryService->topSearchKeywords(8);
        $topIps = $queryService->topIps(8);

        $totalRequests = array_sum(array_column($shardStats, 'total_logs'));
        $total4xx = array_sum(array_column($shardStats, 'errors_4xx'));
        $total5xx = array_sum(array_column($shardStats, 'errors_5xx'));

        return view('admin.telemetry.index', [
            'shardCount'    => $router->shardCount(),
            'shardStats'    => $shardStats,
            'logs'          => $logs,
            'topKeywords'   => $topKeywords,
            'topIps'        => $topIps,
            'totalRequests' => $totalRequests,
            'total4xx'      => $total4xx,
            'total5xx'      => $total5xx,
            'filters'       => $filters,
            'limit'         => $limit,
        ]);
    }

    public function geoLookup(string $ip): JsonResponse
    {
        if (! filter_var($ip, FILTER_VALIDATE_IP)) {
            return response()->json(['ok' => false, 'message' => 'IP không hợp lệ'], 422);
        }

        $data = Cache::remember("telemetry:geo:{$ip}", 86400, function () use ($ip): array {
            try {
                $resp = Http::timeout(4)->get("http://ip-api.com/json/{$ip}", [
                    'fields' => 'status,message,country,countryCode,regionName,city,isp,lat,lon',
                ]);

                if ($resp->ok() && ($resp->json('status') === 'success')) {
                    return [
                        'ok'          => true,
                        'ip'          => $ip,
                        'country'     => $resp->json('country'),
                        'countryCode' => $resp->json('countryCode'),
                        'region'      => $resp->json('regionName'),
                        'city'        => $resp->json('city'),
                        'isp'         => $resp->json('isp'),
                        'lat'         => $resp->json('lat'),
                        'lon'         => $resp->json('lon'),
                    ];
                }
            } catch (\Throwable) {
                // Fallback below
            }

            return [
                'ok'      => false,
                'ip'      => $ip,
                'message' => 'Không tra cứu được vị trí (có thể là IP nội bộ/private).',
            ];
        });

        return response()->json($data);
    }
}
