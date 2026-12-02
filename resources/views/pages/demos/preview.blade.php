<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Live Demo: {{ $product?->name ?? \Illuminate\Support\Str::headline($slug) }} | TechHub</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; height: 100%; overflow: hidden; font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; background: #0f172a; color: #f8fafc; }
        .demo-shell { display: flex; flex-direction: column; height: 100vh; width: 100vw; }
        .demo-topbar {
            display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;
            padding: 0.55rem 1rem; background: #0f172a; border-bottom: 1px solid rgba(148, 163, 184, 0.22);
            flex-shrink: 0; min-height: 54px; flex-wrap: wrap;
        }
        .demo-left { display: flex; align-items: center; gap: 0.75rem; min-width: 0; }
        .demo-back {
            display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.38rem 0.75rem;
            border-radius: 8px; background: rgba(148, 163, 184, 0.14); color: #e2e8f0;
            text-decoration: none; font-size: 0.8rem; font-weight: 700; white-space: nowrap;
        }
        .demo-back:hover { background: rgba(148, 163, 184, 0.25); }
        .demo-title-wrap { min-width: 0; }
        .demo-title {
            font-size: 0.88rem; font-weight: 800; color: #ffffff;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 320px;
        }
        .demo-sub { font-size: 0.72rem; color: #94a3b8; }
        .demo-controls { display: flex; align-items: center; gap: 0.4rem; flex-wrap: wrap; }
        .demo-pill-group {
            display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.2rem;
            background: rgba(30, 41, 59, 0.9); border: 1px solid rgba(148, 163, 184, 0.22); border-radius: 10px;
        }
        .demo-btn {
            border: none; background: transparent; color: #cbd5e1; cursor: pointer;
            padding: 0.35rem 0.65rem; border-radius: 7px; font-size: 0.76rem; font-weight: 700;
            display: inline-flex; align-items: center; gap: 0.3rem; transition: all 0.15s ease;
        }
        .demo-btn:hover { color: #ffffff; background: rgba(148, 163, 184, 0.14); }
        .demo-btn.active { background: #2563eb; color: #ffffff; }
        .demo-actions { display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
        .demo-ext {
            display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.4rem 0.75rem;
            border-radius: 8px; border: 1px solid rgba(148, 163, 184, 0.28); color: #e2e8f0;
            text-decoration: none; font-size: 0.78rem; font-weight: 700; white-space: nowrap;
        }
        .demo-ext:hover { background: rgba(148, 163, 184, 0.14); }
        .demo-cta {
            display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.42rem 0.9rem;
            border-radius: 8px; background: #0068ff; color: #ffffff; text-decoration: none;
            font-size: 0.8rem; font-weight: 800; white-space: nowrap;
        }
        .demo-cta:hover { background: #0056d6; }
        .demo-stage {
            flex: 1; display: flex; align-items: stretch; justify-content: center;
            background: #1e293b; overflow: auto; padding: 0;
        }
        .demo-stage.device-framed { padding: 1rem; align-items: flex-start; }
        .demo-frame {
            width: 100%; height: 100%; border: none; background: #ffffff;
            transition: width 0.25s ease, height 0.25s ease;
        }
        .demo-stage.device-tablet .demo-frame {
            width: 768px; max-width: 100%; height: calc(100vh - 86px);
            border-radius: 14px; box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
            border: 8px solid #0f172a;
        }
        .demo-stage.device-mobile .demo-frame {
            width: 390px; max-width: 100%; height: calc(100vh - 86px);
            border-radius: 22px; box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
            border: 10px solid #0f172a;
        }
        @media (max-width: 768px) {
            .demo-controls { display: none; }
            .demo-title { max-width: 170px; }
        }
    </style>
</head>
<body>
<div class="demo-shell">
    <header class="demo-topbar">
        <div class="demo-left">
            <a href="{{ $product ? route('products.show', $product->slug) : route('products.index') }}" class="demo-back">
                ← Quay lại
            </a>
            <div class="demo-title-wrap">
                <div class="demo-title">{{ $product?->name ?? \Illuminate\Support\Str::headline($slug) }}</div>
                <div class="demo-sub">
                    TechHub Live Demo
                    @if($product && $product->price_from > 0)
                        • Giá tham khảo từ {{ $product->formatted_price_from }}
                    @endif
                </div>
            </div>
        </div>

        <div class="demo-controls">
            <div class="demo-pill-group" role="group" aria-label="Chọn thiết bị xem thử">
                <button type="button" class="demo-btn active" data-device="desktop" onclick="setDemoDevice('desktop', this)">🖥️ Desktop</button>
                <button type="button" class="demo-btn" data-device="tablet" onclick="setDemoDevice('tablet', this)">📱 Tablet</button>
                <button type="button" class="demo-btn" data-device="mobile" onclick="setDemoDevice('mobile', this)">📲 Mobile</button>
            </div>

            @if($hasAdminDemo)
                <div class="demo-pill-group" role="group" aria-label="Chuyển giao diện Demo">
                    <button type="button" class="demo-btn active" id="btn-mode-store" onclick="setDemoMode('index.html', this)">🛍️ Trang Khách</button>
                    <button type="button" class="demo-btn" id="btn-mode-admin" onclick="setDemoMode('admin.html', this)">⚙️ Admin Demo</button>
                </div>
            @endif
        </div>

        <div class="demo-actions">
            <a id="demo-open-direct" href="{{ url("/demos/{$slug}/index.html") }}" target="_blank" rel="noopener" class="demo-ext">
                Mở toàn màn hình ↗
            </a>
            <a href="{{ $product?->zalo_url ?? 'https://zalo.me/0866655803' }}" target="_blank" rel="noopener" class="demo-cta">
                💬 Zalo Mua Mẫu Này
            </a>
        </div>
    </header>

    <main id="demo-stage" class="demo-stage">
        <iframe id="demo-iframe" class="demo-frame" src="{{ url("/demos/{$slug}/index.html") }}" title="Live Demo Preview"></iframe>
    </main>
</div>

<script>
const DEMO_BASE_URL = @json(url("/demos/{$slug}"));

function setDemoDevice(device, btn) {
    const stage = document.getElementById('demo-stage');
    document.querySelectorAll('[data-device]').forEach(el => el.classList.remove('active'));
    btn.classList.add('active');

    stage.classList.remove('device-framed', 'device-tablet', 'device-mobile');
    if (device === 'tablet') {
        stage.classList.add('device-framed', 'device-tablet');
    } else if (device === 'mobile') {
        stage.classList.add('device-framed', 'device-mobile');
    }
}

function setDemoMode(file, btn) {
    const iframe = document.getElementById('demo-iframe');
    const direct = document.getElementById('demo-open-direct');
    const targetUrl = DEMO_BASE_URL + '/' + file;

    document.querySelectorAll('#btn-mode-store, #btn-mode-admin').forEach(el => el.classList.remove('active'));
    btn.classList.add('active');

    if (iframe) iframe.src = targetUrl;
    if (direct) direct.href = targetUrl;
}
</script>
</body>
</html>
