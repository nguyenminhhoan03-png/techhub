<?php

declare(strict_types=1);

namespace Domain\Telemetry\Http\Controllers;

use Domain\Telemetry\Services\HashShardRouter;
use Domain\Telemetry\Services\ScatterGatherQueryService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class AdminTelemetryController
{
    public function index(
        Request $request,
        ScatterGatherQueryService $queryService,
        HashShardRouter $router,
    ): View {
        $ip = trim((string) $request->query('ip', '')) ?: null;
        $status = $request->filled('status') ? (int) $request->query('status') : null;

        $shardStats = $queryService->shardStats();
        $logs = $queryService->latestAccessLogs($ip, $status, 60);
        $topKeywords = $queryService->topSearchKeywords(10);

        $totalRequests = array_sum(array_column($shardStats, 'total_logs'));
        $total4xx = array_sum(array_column($shardStats, 'errors_4xx'));
        $total5xx = array_sum(array_column($shardStats, 'errors_5xx'));

        return view('admin.telemetry.index', [
            'shardCount'    => $router->shardCount(),
            'shardStats'    => $shardStats,
            'logs'          => $logs,
            'topKeywords'   => $topKeywords,
            'totalRequests' => $totalRequests,
            'total4xx'      => $total4xx,
            'total5xx'      => $total5xx,
            'filterIp'      => $ip,
            'filterStatus'  => $status,
        ]);
    }
}
