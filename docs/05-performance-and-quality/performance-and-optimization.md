# ⚡ 05. Tối Ưu Hiệu Năng & Cache Strategy (Performance Guide)

Để đáp ứng hàng triệu lượt truy vấn mỗi ngày với độ trễ (latency) thấp nhất, **TechHub** áp dụng các giải pháp tối ưu hóa hiệu năng toàn diện từ tầng PHP Engine, Database đến Caching.

---

## ⚡ 1. Chiến Lược Caching Trên Production

Khi triển khai ứng dụng lên môi trường Production, bắt buộc phải chạy bộ lệnh tối ưu hóa bộ nhớ đệm (Cache) của Laravel:

```bash
# 1. Cache lại toàn bộ file cấu hình (config)
php artisan config:cache

# 2. Cache lại toàn bộ route (bỏ qua bước parse regex URL)
php artisan route:cache

# 3. Cache lại các file Blade template (nếu có)
php artisan view:cache

# 4. Cache danh sách Event và Listener
php artisan event:cache

# 5. Tối ưu autoloader của Composer
composer dump-autoload --optimize --no-dev --classmap-authoritative
```

> [!WARNING]
> Tuyệt đối KHÔNG chạy `php artisan config:cache` trên môi trường Local Development, vì bất kỳ sửa đổi nào trong `.env` sẽ không có tác dụng cho đến khi bạn xóa cache (`php artisan config:clear`).

---

## 🐘 2. Cấu Hình PHP OPcache & JIT

PHP 8.2+ kết hợp với **OPcache** và **JIT (Just-In-Time Compiler)** giúp tăng tốc độ xử lý mã nguồn lên 2x - 3x lần. Cấu hình khuyến nghị trong file `php.ini`:

```ini
[opcache]
opcache.enable=1
opcache.enable_cli=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=20000
opcache.validate_timestamps=0       ; Tắt kiểm tra file thay đổi trên Production
opcache.save_comments=1
opcache.jit_buffer_size=100M
opcache.jit=tracing
```

---

## 🗄️ 3. Tối Ưu Hóa Truy Vấn Cơ Sở Dữ Liệu

### 1. Tránh Tuyệt Đối N+1 Queries
Nhờ chế độ `Model::preventLazyLoading(!app()->isProduction())`, bạn sẽ được cảnh báo ngay lập tức nếu quên Eager Loading.

* ❌ **Sai (Gây ra N+1 queries)**:
  ```php
  $users = User::all();
  foreach ($users as $user) {
      echo $user->profile->avatar; // Gửi 1 câu query cho mỗi user!
  }
  ```
* ✅ **Đúng (Eager Loading)**:
  ```php
  $users = User::with('profile')->get(); // Chỉ gửi đúng 2 câu query
  ```

### 2. Sử Dụng `select()` Chỉ Lấy Các Cột Cần Thiết
Tránh dùng `SELECT *` đối với các bảng có cột lớn như `text`, `longtext`, `json`.
```php
// Tối ưu bộ nhớ RAM và băng thông network
$users = User::query()
    ->select(['id', 'name', 'email', 'created_at'])
    ->paginate(20);
```

### 3. Phân Trang (Pagination) Hiệu Quả
* Với danh sách thông thường: Sử dụng `paginate($perPage)`.
* Với danh sách dữ liệu rất lớn (hàng triệu bản ghi) hoặc infinite scroll: Sử dụng **`simplePaginate()`** hoặc **`cursorPaginate()`** để tránh phải chạy câu lệnh `SELECT COUNT(*)` đắt đỏ.

---

## 🏎️ 4. Sử Dụng Redis Caching & Queue Workers

### 1. Caching Dữ Liệu Hay Đọc (Read-Heavy)
Sử dụng mẫu **Cache-Aside (Remember pattern)**:
```php
use Illuminate\Support\Facades\Cache;

$categories = Cache::remember('categories:active', now()->addHours(6), function () {
    return Category::query()->where('is_active', true)->get();
});
```

### 2. Xử Lý Tác Vụ Nặng Qua Hàng Đợi (Asynchronous Queues)
Các tác vụ tốn thời gian như:
* Gửi Email / Notification
* Xử lý hình ảnh / nén video
* Đồng bộ dữ liệu sang bên thứ ba (Webhooks, CRM)

Bắt buộc phải đẩy vào **Queue** thông qua `ShouldQueue` Interface và chạy ngầm bằng Supervisor:
```bash
php artisan queue:work redis --sleep=3 --tries=3 --timeout=90
```

---

## 🕒 5. Immutable Carbon Dates (`Date::use(CarbonImmutable::class)`)

Mặc định, `Carbon` trong PHP là mutable (dễ bị thay đổi giá trị gốc khi thao tác cộng trừ ngày tháng, dẫn đến các bug khó phát hiện).
Hệ thống đã kích hoạt `CarbonImmutable`:
```php
$date = now(); // Instance của CarbonImmutable
$nextWeek = $date->addWeek();

// $date vẫn giữ nguyên giá trị ban đầu, không bị thay đổi!
```

---

## ⚡ 6. Ép Xung Hiệu Năng 10X: Laravel Octane (RoadRunner Engine)

TechHub áp dụng **Laravel Octane** kết hợp cùng **RoadRunner (Go-based application server)** để chuyển dịch toàn bộ ứng dụng từ mô hình *Request-Lifecycle Chết (PHP-FPM)* sang mô hình *Tiến Trình Thường Trú Bộ Nhớ (In-Memory Persistent Process)*.

### 1. So Sánh Luồng Xử Lý (Lifecycle): PHP-FPM vs Laravel Octane

```
┌────────────────────────────────────────────────────────────────────────────────────────┐
│                               MÔ HÌNH TRUYỀN THỐNG: PHP-FPM                            │
├────────────────────────────────────────────────────────────────────────────────────────┤
│ Client Request                                                                         │
│   │                                                                                    │
│   ▼                                                                                    │
│ [Nginx] ──FastCGI Socket──> [PHP-FPM Master] ──> [Worker Pool]                         │
│                                                       │                                │
│                                                       ▼ (TỐN 25ms - 40ms)              │
│                                              1. Boot PHP Engine & OPcache              │
│                                              2. Nạp Composer Autoload (hàng nghìn file)│
│                                              3. Boot Laravel Framework Core            │
│                                              4. Nạp Config, Routes, ServiceProviders  │
│                                              5. Bắt tay tạo kết nối MySQL / Redis      │
│                                              6. Xử lý Request Controller (1ms - 2ms)   │
│                                              7. Render HTML / Trả JSON                 │
│                                              8. Huỷ toàn bộ RAM & Đóng kết nối DB      │
│                                                       │                                │
│                                                       ▼                                │
│                                            💀 Worker "CHẾT" / Reset hoàn toàn          │
│                                            (Request tiếp theo lặp lại từ bước 1!)      │
└────────────────────────────────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────────────────────────────────┐
│                            MÔ HÌNH HIỆN ĐẠI: LARAVEL OCTANE                            │
├────────────────────────────────────────────────────────────────────────────────────────┤
│ Khi Khởi Động Server (Boot 1 Lần Duy Nhất):                                           │
│   RoadRunner (rr.exe) ──> Khởi tạo Worker Pool (4 - 8 Workers nằm sẵn trong RAM)      │
│   Framework + Config + Routes + ToolRegistry + DB Pool nạp sẵn vào RAM vĩnh viễn      │
│                                                                                        │
│ Client Request                                                                         │
│   │                                                                                    │
│   ▼                                                                                    │
│ [RoadRunner (rr.exe)] (Xử lý hàng chục nghìn kết nối đồng thời qua Go Goroutines)      │
│   │                                                                                    │
│   ▼ (Giao tiếp siêu tốc qua IPC Pipes / Goridge Protocol)                              │
│ [PHP Worker trong RAM] (Đang ở trạng thái "Nóng" - Warm)                               │
│   1. Nhận Request Object                                                               │
│   2. Chạy Middleware & Controller (Lấy Service từ RAM có sẵn trong 0.05ms)             │
│   3. Trả Response về cho RoadRunner                                                    │
│   4. Kích hoạt Octane RequestTerminated Listener:                                      │
│      - Dọn dẹp Auth User, Session, Request Attributes                                  │
│      - Giữ nguyên Framework, Routes, Singletons trong RAM                              │
│   │                                                                                    │
│   ▼ (TỔNG THỜI GIAN CHỈ MẤT 1ms – 3ms!)                                                │
│ ⚡ Worker ngay lập tức sẵn sàng nhận Request tiếp theo mà KHÔNG cần boot lại!           │
└────────────────────────────────────────────────────────────────────────────────────────┘
```

### 2. Bảng So Sánh Chỉ Số Kỹ Thuật

| Tiêu chí | PHP-FPM Truyền Thống | Laravel Octane + RoadRunner | Cải thiện |
| :--- | :--- | :--- | :--- |
| **Thời gian khởi tạo mỗi request** | ~20ms – 35ms (Boot framework) | **0.00ms** (Đã nằm sẵn trong RAM) | **Triệt tiêu 100% chi phí boot** |
| **Độ trễ phản hồi (Response Latency)** | 30ms – 60ms | **1ms – 3ms** | **Nhanh gấp 10 – 20 lần** |
| **Throughput (Requests/Second)** | ~200 – 400 req/s | **2,500 – 5,000+ req/s** | **Chịu tải gấp 5 – 10 lần** |
| **Tiêu hao CPU** | Cao (Liên tục nạp file & parse code) | Cực thấp (Chỉ tính toán logic thuần) | **Tiết kiệm 60% – 80% CPU** |
| **Kết nối Database** | Mở/Đóng liên tục theo từng request | Persistent Connection Pool trong RAM | **Giảm tải áp lực I/O lên MySQL** |

---

### 3. Quy Tắc "Sống Còn" Chống Rò Rỉ Bộ Nhớ (Memory Leak)

Vì mã nguồn nằm vĩnh viễn trong RAM, việc quản lý trạng thái (State Management) cần tuân thủ các quy tắc nghiêm ngặt:

1. **Không lưu trữ User / Request vào biến `static` hoặc Singleton:**
   * ❌ **Tuyệt đối cấm:**
     ```php
     class UserService {
         public static ?User $currentUser = null; // Nguy cơ user A đọc nhầm data user B!
     }
     ```
   * ✅ **Chuẩn mực:** Luôn lấy user từ Request context trong từng method:
     ```php
     public function handle(Request $request) {
         $user = $request->user();
     }
     ```
2. **Cấu hình Tự Động Tái Sinh Worker (`max_requests`):**
   Trong `config/octane.php`:
   ```php
   'max_requests' => 500, // Cứ sau 500 request, RoadRunner tự làm mới worker ngầm
   ```
   Cơ chế này đảm bảo RAM của worker luôn được làm sạch định kỳ, triệt tiêu 100% rủi ro tích tụ bộ nhớ.
3. **Nạp sẵn các Service Stateless vào RAM (`warm`):**
   ```php
   'warm' => [
       ...Octane::defaultServicesToWarm(),
       \Domain\Tool\Contracts\ToolRegistryContract::class,
   ],
   ```

---

### 4. Vận Hành & Khởi Động Octane

```bash
# 1. Chế độ Lập trình (Dev) - Tự reload khi sửa code (yêu cầu npm i -D chokidar):
php artisan octane:start --port=9022 --workers=4 --watch

# 2. Chế độ Production (VPS Linux / Docker):
php artisan octane:start --port=9022 --workers=8

# 3. Quản lý tiến trình:
php artisan octane:status   # Kiểm tra trạng thái
php artisan octane:reload   # Nạp lại RAM sau khi deploy code mới
php artisan octane:stop     # Dừng server Octane
```

