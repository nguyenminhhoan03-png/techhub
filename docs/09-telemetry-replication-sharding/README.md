# 09. Hệ Thống Telemetry (Activity & API Logging) với MySQL Replication & Sharding

> **Mục tiêu:** Ghi nhận toàn bộ thao tác người dùng trên TechHub (IP truy cập, trang/API đã gọi, từ khóa tìm kiếm, nút CTA đã bấm, mã lỗi `4xx/5xx`, độ trễ phản hồi) mà **không làm chậm web chính**, đồng thời áp dụng thực chiến kiến trúc **Async Queue + MySQL Replication (Read/Write Splitting) + Horizontal Sharding**.

---

## 1. Thiết Kế Domain (`src/Domain/Telemetry/`)

Tuân thủ kiến trúc **Domain-Driven Design (DDD)** hiện có của TechHub (`src/Domain/*`), toàn bộ logic theo dõi và định tuyến dữ liệu được cô lập trong một Domain độc lập:

```text
src/Domain/Telemetry/
├── Entities/
│   ├── AccessLog.php                  # Log kỹ thuật cho mọi HTTP/API Request
│   └── BehaviorEvent.php              # Event hành vi (tìm kiếm, xem SP, bấm Demo/Zalo)
├── DTOs/
│   ├── AccessLogPayload.php           # Dữ liệu bất biến truyền từ Middleware -> Queue
│   └── BehaviorEventPayload.php       # Dữ liệu event gửi từ Frontend/Controller -> Queue
├── Contracts/
│   ├── ShardRouterInterface.php       # Hợp đồng định tuyến Shard (resolveShard)
│   └── TelemetryRepositoryInterface.php
├── Services/
│   ├── HashShardRouter.php            # Chia tải ghi theo crc32(ip) % N shards
│   ├── TelemetryWriterService.php     # Ghi batch vào đúng Primary Shard
│   └── ScatterGatherQueryService.php  # Đọc song song từ các Replica & gộp kết quả cho Admin
├── Jobs/
│   └── PersistTelemetryBatchJob.php   # Worker tiêu thụ Redis Queue & Batch Insert
├── Http/
│   ├── Middleware/
│   │   └── CaptureAccessLogMiddleware.php   # Bắt mọi request sau khi trả response (terminate)
│   └── Controllers/
│       ├── TelemetryEventController.php     # Nhận event JS (click_demo, click_zalo, search)
│       └── AdminTelemetryController.php     # Dashboard Admin xem log, biểu đồ, trạng thái Shard/Replica
└── Providers/
    └── TelemetryServiceProvider.php
```

---

## 2. Luồng Hoạt Động Tổng Thể (End-to-End Architecture)

### 2.1. Sơ Đồ Kiến Trúc Tổng Quan

```mermaid
flowchart LR
    U["Người dùng (Browser / API Client)"] --> CF["Cloudflare Proxy (CF-Connecting-IP)"]
    CF --> APP["TechHub Laravel App"]

    subgraph WRITE_PATH ["1. Luồng Ghi Bất Đồng Bộ (Write Path)"]
        APP -->|"terminate() < 2ms"| RQ["Redis Queue (telemetry)"]
        RQ --> W["Laravel Queue Worker (Batch 50-100)"]
        W --> SR["HashShardRouter (crc32(ip) % 2)"]
        SR -->|"Shard 0"| P0[("MySQL Shard 0 - Primary (WRITE)")]
        SR -->|"Shard 1"| P1[("MySQL Shard 1 - Primary (WRITE)")]
    end

    subgraph REPL_PATH ["2. Đồng Bộ Replication (GTID Async)"]
        P0 -.->|"Binlog Replication"| R0[("MySQL Shard 0 - Replica (READ)")]
        P1 -.->|"Binlog Replication"| R1[("MySQL Shard 1 - Replica (READ)")]
    end

    subgraph READ_PATH ["3. Luồng Đọc Thống Kê (Read Path)"]
        ADM["Admin Dashboard (/admin/telemetry)"] --> SG["ScatterGatherQueryService"]
        SG -->|"SELECT"| R0
        SG -->|"SELECT"| R1
    end
```

### 2.2. Giải Thích Chi Tiết 3 Luồng

1. **Luồng Ghi (Write Path — Zero Latency Impact):**
   - Khi người dùng mở trang `/products?q=valenzo` hoặc gọi API, Laravel xử lý bình thường và **trả HTML/JSON về trình duyệt trước**.
   - Trong hàm `terminate($request, $response)` của `CaptureAccessLogMiddleware`, hệ thống thu thập: IP thật (`CF-Connecting-IP` → `X-Forwarded-For` → `$request->ip()`), URL, Route Name, HTTP Method, Status Code, Latency (ms), User ID, từ khóa tìm kiếm (`q`), và thông tin Exception (nếu lỗi `500`).
   - Dữ liệu được đẩy ngay vào **Redis Queue** (`telemetry`), hoàn toàn không đụng vào MySQL trong lúc người dùng đang chờ trang.
   - **Queue Worker** lấy dữ liệu ra, gọi `HashShardRouter::resolveShard($ip)` để xác định `shard_0` hay `shard_1`, rồi `INSERT` vào **Primary** của Shard tương ứng.

2. **Luồng Đồng Bộ (Replication Path — GTID Async):**
   - Mỗi Primary bật `log-bin` và `gtid_mode=ON`.
   - Mỗi Replica bật `read_only=ON`, tự động kéo Binlog từ Primary tương ứng về và áp dụng lại.
   - Độ trễ đồng bộ (*Replication Lag*) thường chỉ ~10–200ms — hoàn toàn lý tưởng cho hệ thống xem Log.

3. **Luồng Đọc (Read Path — Scatter-Gather trên Replica):**
   - Khi Admin mở `/admin/telemetry`, mọi câu query nặng (`COUNT`, `GROUP BY`, lọc theo IP, lọc lỗi `500`, thống kê từ khóa hot) đều **chỉ chạy trên Replica**.
   - **Tối ưu Point Lookup:** Nếu Admin tìm lịch sử của **1 IP cụ thể** (VD: `58.187.108.66`), `HashShardRouter` tính ngay IP đó nằm ở Shard nào và **chỉ query đúng 1 Replica**.
   - **Scatter-Gather:** Nếu Admin xem thống kê toàn hệ thống (VD: *Top 10 API lỗi 500 hôm nay*), `ScatterGatherQueryService` query cả 2 Replica rồi gộp (merge) & sắp xếp lại ở tầng PHP.

---

## 3. Thiết Kế Cơ Sở Dữ Liệu (Database Schema)

Mỗi Shard đều có cấu trúc bảng giống hệt nhau để đảm bảo tính đồng nhất khi định tuyến:

### 3.1. Bảng `access_logs` (Log Kỹ Thuật & Lỗi API)
| Cột | Kiểu dữ liệu | Ý nghĩa |
| :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED PK` | Khóa chính tự tăng (hoặc Snowflake/ULID để không trùng ID giữa các Shard) |
| `request_id` | `CHAR(26)` | ULID định danh duy nhất cho mỗi request |
| `ip_address` | `VARCHAR(45)` | IPv4/IPv6 thật của người dùng (**Shard Key**) |
| `user_id` | `BIGINT UNSIGNED NULL` | ID user nếu đã đăng nhập |
| `method` | `VARCHAR(10)` | `GET`, `POST`, `PUT`, `DELETE` |
| `path` | `VARCHAR(255)` | Đường dẫn truy cập (VD: `/products`, `/api/v1/tools/...`) |
| `route_name` | `VARCHAR(120) NULL` | Tên route Laravel (VD: `products.show`) |
| `query_string` | `TEXT NULL` | Tham số URL (VD: `type=website_template&q=valenzo`) |
| `status_code` | `SMALLINT UNSIGNED` | `200`, `302`, `404`, `422`, `429`, `500` |
| `latency_ms` | `INT UNSIGNED` | Thời gian xử lý request tính bằng mili-giây |
| `user_agent` | `VARCHAR(255) NULL` | Trình duyệt / Thiết bị / Bot |
| `referer` | `VARCHAR(255) NULL` | Nguồn truy cập (Google, Facebook, Direct...) |
| `error_class` | `VARCHAR(180) NULL` | Tên class lỗi nếu có Exception |
| `error_message` | `TEXT NULL` | Nội dung lỗi (cắt gọn 1000 ký tự, không chứa mật khẩu/token) |
| `shard_id` | `TINYINT UNSIGNED` | `0` hoặc `1` (để hiển thị trực quan trên Admin Dashboard) |
| `created_at` | `TIMESTAMP` | Thời điểm phát sinh request |

**Indexes bắt buộc:**
- `idx_created_status (created_at, status_code)` — Tối ưu lọc lỗi 4xx/5xx theo khoảng thời gian.
- `idx_ip_created (ip_address, created_at)` — Tối ưu tra cứu lịch sử 1 IP / phát hiện spam.
- `idx_path_created (path, created_at)` — Tối ưu thống kê trang/API được truy cập nhiều nhất.

### 3.2. Bảng `behavior_events` (Log Hành Vi Người Dùng)
| Cột | Kiểu dữ liệu | Ý nghĩa |
| :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED PK` | Khóa chính |
| `ip_address` | `VARCHAR(45)` | IP người dùng (**Shard Key** — cùng Shard với `access_logs`) |
| `user_id` | `BIGINT UNSIGNED NULL` | ID thành viên (nếu có) |
| `event_type` | `VARCHAR(50)` | `search`, `view_product`, `click_live_demo`, `click_zalo`, `click_telegram`, `submit_inquiry` |
| `target_slug` | `VARCHAR(150) NULL` | Slug sản phẩm/bài viết tương tác |
| `keyword` | `VARCHAR(150) NULL` | Từ khóa người dùng tìm kiếm |
| `metadata` | `JSON NULL` | Thông tin bổ sung (gói giá đang chọn, ngôn ngữ `vi`/`en`, thiết bị) |
| `shard_id` | `TINYINT UNSIGNED` | `0` hoặc `1` |
| `created_at` | `TIMESTAMP` | Thời điểm xảy ra sự kiện |

---

## 4. Cấu Hình Replication & Sharding Trong Laravel + Docker

### 4.1. Cấu hình `config/database.php` (Read/Write Splitting + 2 Shards)

Laravel hỗ trợ sẵn tách kết nối `read` và `write` trong cùng 1 connection name:

```php
'telemetry_shard_0' => [
    'driver' => 'mysql',
    'read' => [
        'host' => [env('TELEMETRY_SHARD_0_READ_HOST', 'mysql_log_s0_replica')],
    ],
    'write' => [
        'host' => [env('TELEMETRY_SHARD_0_WRITE_HOST', 'mysql_log_s0_primary')],
    ],
    'sticky'    => false, // Cho phép đọc ngay từ Replica để thấy rõ Read/Write Splitting
    'port'      => env('TELEMETRY_SHARD_0_PORT', 3306),
    'database'  => env('TELEMETRY_SHARD_0_DB', 'techhub_log_s0'),
    'username'  => env('TELEMETRY_DB_USER', 'telemetry'),
    'password'  => env('TELEMETRY_DB_PASS', 'secret'),
    'charset'   => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
],

'telemetry_shard_1' => [
    'driver' => 'mysql',
    'read' => [
        'host' => [env('TELEMETRY_SHARD_1_READ_HOST', 'mysql_log_s1_replica')],
    ],
    'write' => [
        'host' => [env('TELEMETRY_SHARD_1_WRITE_HOST', 'mysql_log_s1_primary')],
    ],
    'sticky'    => false,
    'port'      => env('TELEMETRY_SHARD_1_PORT', 3306),
    'database'  => env('TELEMETRY_SHARD_1_DB', 'techhub_log_s1'),
    'username'  => env('TELEMETRY_DB_USER', 'telemetry'),
    'password'  => env('TELEMETRY_DB_PASS', 'secret'),
    'charset'   => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
],
```

### 4.2. Thuật Toán Định Tuyến Shard (`HashShardRouter`)

```php
public function resolveShardId(string $ipAddress): int
{
    $shardCount = max(1, (int) config('telemetry.shard_count', 2));

    // crc32 luôn trả về số nguyên ổn định cho cùng 1 IP
    return abs(crc32(trim($ipAddress))) % $shardCount;
}

public function connectionName(int $shardId): string
{
    return "telemetry_shard_{$shardId}";
}
```

### 4.3. Cấu Hình MySQL GTID Replication (Docker)
- **Primary (`my.cnf`):**
  ```ini
  [mysqld]
  server-id=101
  log-bin=mysql-bin
  binlog_format=ROW
  gtid_mode=ON
  enforce_gtid_consistency=ON
  ```
- **Replica (`my.cnf`):**
  ```ini
  [mysqld]
  server-id=102
  read_only=ON
  super_read_only=ON
  gtid_mode=ON
  enforce_gtid_consistency=ON
  ```

---

## 5. Bảo Mật, Hiệu Năng & Quản Lý Dung Lượng (Retention)

1. **Lọc dữ liệu nhạy cảm (PII / Secret Redaction):**
   - Tuyệt đối không log `password`, `token`, `cookie`, `csrf_token`, `Authorization` header.
   - Bỏ qua các route tài sản tĩnh (`/css/*`, `/js/*`, `/images/*`, `/favicon.ico`) và `/admin/telemetry/*` (tránh vòng lặp tự log chính mình).
2. **Bảo vệ dung lượng ổ đĩa (Auto-Pruning):**
   - Tạo Scheduled Command `php artisan telemetry:prune --days=30` chạy hàng đêm để xóa log quá 30 ngày trên từng Shard.
3. **Chịu lỗi (Fault Tolerance):**
   - Nếu Redis hoặc DB Log gặp sự cố, `CaptureAccessLogMiddleware` bắt `Throwable` và bỏ qua im lặng (fail-open) — **tuyệt đối không bao giờ làm lỗi 500 trang web chính của khách**.

---

## 6. Lộ Trình Triển Khai 4 Phase (Từ Local Đến VPS)

| Phase | Nội dung | Kết quả kiểm chứng |
| :--- | :--- | :--- |
| **Phase 1: Domain & Async Logging** | Tạo `src/Domain/Telemetry/`, migrations, `CaptureAccessLogMiddleware`, `PersistTelemetryBatchJob`, `HashShardRouter`. | Chạy local với SQLite/MySQL, test PHPUnit xác nhận bắt đủ IP, URL, từ khóa `q`, lỗi `404/500`. |
| **Phase 2: Docker Replication + 2 Shards** | Viết `docker-compose.telemetry.yml` gồm 2 Primary + 2 Replica (có script tự động `CHANGE REPLICATION SOURCE TO`). | Bắn 1.000 request giả lập → thấy ~500 dòng vào `Shard 0` và ~500 dòng vào `Shard 1`, cả 2 Replica tự đồng bộ 100%. |
| **Phase 3: Admin Telemetry Dashboard** | Trang `/admin/telemetry`: Tổng quan Request/Lỗi 500, Top IP, Top Từ khóa tìm kiếm, Top Sản phẩm được xem/bấm Demo, và **bảng Realtime trạng thái từng Shard & Replica Lag (`Seconds_Behind_Source`)**. | Nhìn tận mắt dữ liệu đang đọc từ Replica nào, ghi vào Shard nào, và test kịch bản tắt 1 Replica. |
| **Phase 4: Triển khai VPS (Tối ưu RAM)** | Đẩy lên VPS với cấu hình `innodb_buffer_pool_size` tối ưu cho VPS RAM nhỏ, bật auto-prune 30 ngày. | Chạy thực tế trên `https://muabanwebsite.io.vn/admin/telemetry`. |
