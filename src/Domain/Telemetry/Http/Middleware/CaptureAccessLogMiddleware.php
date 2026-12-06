<?php

declare(strict_types=1);

namespace Domain\Telemetry\Http\Middleware;

use Closure;
use Domain\Telemetry\Jobs\RecordAccessLogJob;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class CaptureAccessLogMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->attributes->set('_telemetry_start', microtime(true));

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! config('telemetry.enabled', true)) {
            return;
        }

        $path = ltrim($request->path(), '/');
        foreach ((array) config('telemetry.ignore_prefixes', []) as $prefix) {
            if (str_starts_with($path, (string) $prefix)) {
                return;
            }
        }

        try {
            $start = (float) $request->attributes->get('_telemetry_start', microtime(true));
            $latencyMs = (int) round((microtime(true) - $start) * 1000);

            $realIp = (string) ($request->header('CF-Connecting-IP') ?: $request->ip() ?: '0.0.0.0');
            $rawCountry = strtoupper(trim((string) $request->header('CF-IPCountry', '')));
            $countryCode = (strlen($rawCountry) === 2 && ! in_array($rawCountry, ['XX', 'T1'], true)) ? $rawCountry : null;
            $exception = property_exists($response, 'exception') ? $response->exception : null;

            $payload = [
                'request_id'     => (string) Str::ulid(),
                'ip_address'     => $realIp,
                'country_code'   => $countryCode,
                'user_id'        => $request->user()?->getAuthIdentifier(),
                'method'         => $request->method(),
                'path'           => '/' . $path,
                'route_name'     => $request->route()?->getName(),
                'query_string'   => $request->getQueryString(),
                'status_code'    => $response->getStatusCode(),
                'latency_ms'     => max(0, $latencyMs),
                'user_agent'     => mb_substr((string) $request->userAgent(), 0, 255),
                'referer'        => mb_substr((string) $request->headers->get('referer', ''), 0, 255) ?: null,
                'error_class'    => $exception ? get_class($exception) : null,
                'error_message'  => $exception ? mb_substr($exception->getMessage(), 0, 1000) : null,
                'search_keyword' => trim((string) $request->query('q', '')) ?: null,
            ];

            RecordAccessLogJob::dispatch($payload);
        } catch (Throwable) {
            // Fail-open: telemetry errors must never affect user requests
        }
    }
}
