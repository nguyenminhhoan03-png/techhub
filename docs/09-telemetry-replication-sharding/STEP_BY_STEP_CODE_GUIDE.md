# Hướng Dẫn Tự Code Từng Bước — Module Telemetry (Phase 1 -> Phase 2)

> **Nguyên tắc vàng:** **Triển khai code chạy ngon trước trên 1 DB**, nhưng thiết kế sẵn `HashShardRouter` ngay từ đầu (`shard_count = 1`). Khi luồng ghi log + Queue + Admin Dashboard đã chạy mượt, bạn chỉ cần bật Docker **Replication + 2 Shards** và đổi cấu hình `.env` là hệ thống tự động chia tải mà **không phải đập đi viết lại code**!

---

## Bước 1: Tạo File Cấu Hình `config/telemetry.php`

Tạo file mới `config/telemetry.php` để quản lý công tắc bật/tắt, số lượng Shard, và danh sách đường dẫn bỏ qua:

```php
<?php

declare(strict_types=1);

return [
    'enabled'     => (bool) env('TELEMETRY_ENABLED', true),
    'queue'       => env('TELEMETRY_QUEUE', 'telemetry'),
    'shard_count' => (int) env('TELEMETRY_SHARD_COUNT', 1), // Phase 1 = 1, Phase 2 bật lên 2

    // Bỏ qua tài sản tĩnh & chính trang xem log để tránh vòng lặp vô hạn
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
```

---

## Bước 2: Tạo Migration cho 2 Bảng `access_logs` & `behavior_events`

Chạy lệnh tạo migration:
```bash
php artisan make:migration create_telemetry_tables
```

Code mẫu trong file migration:
```php
<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('access_logs', function (Blueprint $table): void {
            $table->id();
            $table->char('request_id', 26)->index();
            $table->string('ip_address', 45);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('method', 10);
            $table->string('path', 255);
            $table->string('route_name', 120)->nullable();
            $table->text('query_string')->nullable();
            $table->unsignedSmallInteger('status_code');
            $table->unsignedInteger('latency_ms')->default(0);
            $table->string('user_agent', 255)->nullable();
            $table->string('referer', 255)->nullable();
            $table->string('error_class', 180)->nullable();
            $table->text('error_message')->nullable();
            $table->unsignedTinyInteger('shard_id')->default(0);
            $table->timestamp('created_at')->useCurrent();

            // Composite Indexes tối ưu cho Admin Filter
            $table->index(['created_at', 'status_code'], 'idx_created_status');
            $table->index(['ip_address', 'created_at'], 'idx_ip_created');
            $table->index(['path', 'created_at'], 'idx_path_created');
        });

        Schema::create('behavior_events', function (Blueprint $table): void {
            $table->id();
            $table->string('ip_address', 45);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('event_type', 50); // search, view_product, click_demo, click_zalo...
            $table->string('target_slug', 150)->nullable();
            $table->string('keyword', 150)->nullable();
            $table->json('metadata')->nullable();
            $table->unsignedTinyInteger('shard_id')->default(0);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['event_type', 'created_at'], 'idx_event_created');
            $table->index(['ip_address', 'created_at'], 'idx_beh_ip_created');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('behavior_events');
        Schema::dropIfExists('access_logs');
    }
};
```

---

## Bước 3: Tạo `HashShardRouter` (`src/Domain/Telemetry/Services/HashShardRouter.php`)

Đây là trái tim giúp bạn **Phase 1 chạy trên 1 DB**, sang **Phase 2 bật 2 Shards không cần sửa code**:

```php
<?php

declare(strict_types=1);

namespace Domain\Telemetry\Services;

final class HashShardRouter
{
    public function shardCount(): int
    {
        return max(1, (int) config('telemetry.shard_count', 1));
    }

    /**
     * Tính Shard ID dựa trên IP (cùng 1 IP luôn rơi vào đúng 1 Shard).
     */
    public function resolveShardId(string $ipAddress): int
    {
        if ($this->shardCount() === 1) {
            return 0;
        }

        return abs(crc32(trim($ipAddress))) % $this->shardCount();
    }

    /**
     * Trả về tên connection trong config/database.php.
     * Phase 1 (shard_count = 1): dùng connection mặc định nếu chưa khai báo telemetry_shard_0.
     * Phase 2 (shard_count = 2): trả về 'telemetry_shard_0' hoặc 'telemetry_shard_1'.
     */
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
```

---

## Bước 4: Tạo Async Queue Job (`src/Domain/Telemetry/Jobs/RecordAccessLogJob.php`)

Job này chạy nền trong Queue Worker để **không làm chậm request của người dùng**:

```php
<?php

declare(strict_types=1);

namespace Domain\Telemetry\Jobs;

use Domain\Telemetry\Services\HashShardRouter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

final class RecordAccessLogJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** @param array<string, mixed> $payload */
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

        DB::connection($connection)->table('access_logs')->insert([
            ...$this->payload,
            'shard_id'   => $shardId,
            'created_at' => now(),
        ]);

        // Nếu người dùng có tìm kiếm (?q=...), tự động ghi thêm 1 behavior_event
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
```

---

## Bước 5: Tạo Middleware Bắt Mọi Request (`src/Domain/Telemetry/Http/Middleware/CaptureAccessLogMiddleware.php`)

Dùng **Terminable Middleware** (`terminate()`) để chạy **SAU KHI** đã trả response về cho trình duyệt + bọc `try/catch` để không bao giờ làm lỗi web chính:

```php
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
            if (str_starts_with($path, $prefix)) {
                return;
            }
        }

        try {
            $start = (float) $request->attributes->get('_telemetry_start', microtime(true));
            $latencyMs = (int) round((microtime(true) - $start) * 1000);

            // Lấy IP thật sau Cloudflare Proxy
            $realIp = (string) ($request->header('CF-Connecting-IP') ?: $request->ip() ?: '0.0.0.0');

            // Bắt thông tin lỗi nếu có Exception
            $exception = property_exists($response, 'exception') ? $response->exception : null;

            $payload = [
                'request_id'     => (string) Str::ulid(),
                'ip_address'     => $realIp,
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
            // Fail-open: lỗi logging tuyệt đối không được ảnh hưởng người dùng
        }
    }
}
```

> **Đăng ký Middleware** trong `bootstrap/app.php`:
> ```php
> $middleware->append(\Domain\Telemetry\Http\Middleware\CaptureAccessLogMiddleware::class);
> ```

---

## Bước 6: Service Đọc Dữ Liệu Kiểu Scatter-Gather (`src/Domain/Telemetry/Services/ScatterGatherQueryService.php`)

Chuẩn bị sẵn cho trang Admin Dashboard — khi chạy 1 DB thì query 1 lần, khi lên 2 Shards + Replica thì tự động query song song các Replica và gộp kết quả:

```php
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

    /**
     * Lấy danh sách log mới nhất (nếu lọc theo IP -> chỉ hỏi đúng 1 Shard!).
     */
    public function latestAccessLogs(?string $ip = null, ?int $statusCode = null, int $limit = 50): Collection
    {
        // Point Lookup: có IP thì biết chính xác Shard nào
        if ($ip) {
            $shardId = $this->router->resolveShardId($ip);
            $conn = $this->router->connectionName($shardId);

            return DB::connection($conn)
                ->table('access_logs')
                ->where('ip_address', $ip)
                ->when($statusCode, fn ($q) => $q->where('status_code', $statusCode))
                ->orderByDesc('created_at')
                ->limit($limit)
                ->get();
        }

        // Scatter-Gather: hỏi tất cả Shard (tự động đọc từ Replica nếu cấu hình read/write)
        $merged = collect();
        foreach ($this->router->allConnections() as $conn) {
            $rows = DB::connection($conn)
                ->table('access_logs')
                ->when($statusCode, fn ($q) => $q->where('status_code', $statusCode))
                ->orderByDesc('created_at')
                ->limit($limit)
                ->get();

            $merged = $merged->merge($rows);
        }

        return $merged->sortByDesc('created_at')->take($limit)->values();
    }

    /**
     * Đếm số dòng trên từng Shard để hiển thị phân bổ tải trên Admin Dashboard.
     *
     * @return array<int, array{shard: int, connection: string, total_logs: int, errors_5xx: int}>
     */
    public function shardStats(): array
    {
        $stats = [];
        foreach ($this->router->allConnections() as $shardId => $conn) {
            $stats[] = [
                'shard'      => $shardId,
                'connection' => $conn,
                'total_logs' => DB::connection($conn)->table('access_logs')->count(),
                'errors_5xx' => DB::connection($conn)->table('access_logs')->where('status_code', '>=', 500)->count(),
            ];
        }

        return $stats;
    }
}
```

---

## Bước 7: Test Local Trước Khi Lên Replication & Sharding

1. Chạy migrate trên local:
   ```bash
   php artisan migrate
   ```
2. Chạy Queue Worker để xử lý queue `telemetry`:
   ```bash
   php artisan queue:work --queue=telemetry,default
   ```
3. Mở trình duyệt lướt vài trang (`/products`, `/products?q=valenzo`, một URL sai `/khong-ton-tai-404`).
4. Kiểm tra trong DB bảng `access_logs` và `behavior_events` → thấy đủ IP, đường dẫn, status `200/404`, `latency_ms`, từ khóa `valenzo` là **Phase 1 thành công 100%**!

> Khi bạn code xong Phase 1 và chạy mượt trên local, nhắn mình — mình sẽ đưa tiếp file `docker-compose.telemetry.yml` (2 Primary + 2 Replica có GTID tự động sync) để bạn **chuyển `.env` sang `TELEMETRY_SHARD_COUNT=2`** và test thực tế Replication Lag + Sharding!
