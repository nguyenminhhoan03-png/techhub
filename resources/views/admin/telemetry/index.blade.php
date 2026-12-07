@extends('admin.layouts.app')

@section('title', 'Telemetry & Shard Monitor')

@section('content')
<section style="padding: 0.25rem 0 2.5rem; width: 100%;">
    <div style="width: 100%;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.75rem;">
            <div>
                <h1 style="font-size: 1.7rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.25rem;">
                    📡 Telemetry, API Logs &amp; Shard Monitor
                </h1>
                <p style="font-size: 0.9rem; color: var(--text-sub); margin: 0;">
                    Theo dõi truy cập thời gian thực, từ khóa tìm kiếm, mã lỗi 4xx/5xx và phân bổ tải trên {{ $shardCount }} Shard.
                </p>
            </div>
            <a href="{{ url('/admin') }}" class="btn btn-secondary btn-sm">← Admin Dashboard</a>
        </div>

        {{-- Summary KPIs --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
            <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.15rem;">
                <div style="font-size: 0.76rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Tổng Request</div>
                <div style="font-size: 1.8rem; font-weight: 900; color: var(--text-main);">{{ number_format($totalRequests) }}</div>
            </div>
            <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.15rem;">
                <div style="font-size: 0.76rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Lỗi 4xx (Client)</div>
                <div style="font-size: 1.8rem; font-weight: 900; color: #d97706;">{{ number_format($total4xx) }}</div>
            </div>
            <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.15rem;">
                <div style="font-size: 0.76rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Lỗi 5xx (Server)</div>
                <div style="font-size: 1.8rem; font-weight: 900; color: #dc2626;">{{ number_format($total5xx) }}</div>
            </div>
            <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.15rem;">
                <div style="font-size: 0.76rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Số Shard Đang Chạy</div>
                <div style="font-size: 1.8rem; font-weight: 900; color: #059669;">{{ $shardCount }}</div>
            </div>
        </div>

        {{-- Shard Distribution, Top IPs & Top Search Keywords --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.25rem; margin-bottom: 1.5rem;">
            <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.25rem;">
                <h2 style="font-size: 1rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.85rem;">🗄️ Phân Bổ Dữ Liệu Theo Shard</h2>
                @foreach($shardStats as $st)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.55rem 0; border-bottom: 1px dashed var(--border-subtle); font-size: 0.86rem;">
                        <span><strong>Shard #{{ $st['shard'] }}</strong> <code style="font-size: 0.78rem; color: var(--text-muted);">({{ $st['connection'] }})</code></span>
                        <span style="font-weight: 700; color: #2563eb;">{{ number_format($st['total_logs']) }} logs</span>
                    </div>
                @endforeach
            </div>

            <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.25rem;">
                <h2 style="font-size: 1rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.85rem;">🔥 Top IP Truy Cập Nhiều Nhất</h2>
                @forelse($topIps as $item)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.42rem 0; border-bottom: 1px dashed var(--border-subtle); font-size: 0.84rem;">
                        <a href="{{ route('admin.telemetry.index', ['ip' => $item->ip_address]) }}" style="font-family: monospace; color: #2563eb; font-weight: 700; text-decoration: none;">
                            {{ $item->ip_address }}
                        </a>
                        <span style="font-weight: 700; color: var(--text-main);">{{ number_format($item->total) }} reqs</span>
                    </div>
                @empty
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0;">Chưa có dữ liệu IP.</p>
                @endforelse
            </div>

            <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.25rem;">
                <h2 style="font-size: 1rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.85rem;">🔍 Top Từ Khóa Người Dùng Tìm Kiếm</h2>
                @forelse($topKeywords as $kw)
                    <div style="display: flex; justify-content: space-between; padding: 0.42rem 0; border-bottom: 1px dashed var(--border-subtle); font-size: 0.84rem;">
                        <span>{{ $kw->keyword }}</span>
                        <span style="font-weight: 700; color: #059669;">{{ $kw->total }} lượt</span>
                    </div>
                @empty
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0;">Chưa có dữ liệu tìm kiếm.</p>
                @endforelse
            </div>
        </div>

        {{-- Quick Filter Chips + Advanced Filter Form --}}
        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.15rem; margin-bottom: 1.25rem;">
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center; margin-bottom: 0.9rem;">
                <span style="font-size: 0.78rem; font-weight: 700; color: var(--text-muted);">Lọc nhanh:</span>
                <a href="{{ route('admin.telemetry.index', ['traffic' => 'human']) }}" class="btn btn-primary btn-sm" style="font-size: 0.76rem;">👤 Chỉ người thật (Ẩn Bot)</a>
                <a href="{{ route('admin.telemetry.index', ['traffic' => 'bot']) }}" class="btn btn-secondary btn-sm" style="font-size: 0.76rem;">🤖 Chỉ Bot</a>
                <a href="{{ route('admin.telemetry.index', ['date_from' => now()->toDateString(), 'date_to' => now()->toDateString()]) }}" class="btn btn-secondary btn-sm" style="font-size: 0.76rem;">📅 Hôm nay</a>
                <a href="{{ route('admin.telemetry.index', ['date_from' => now()->subDays(6)->toDateString(), 'date_to' => now()->toDateString()]) }}" class="btn btn-secondary btn-sm" style="font-size: 0.76rem;">🗓️ 7 ngày qua</a>
                <a href="{{ route('admin.telemetry.index', ['status' => 'errors']) }}" class="btn btn-secondary btn-sm" style="font-size: 0.76rem; color: #d97706;">⚠️ Chỉ lỗi 4xx / 5xx</a>
                <a href="{{ route('admin.telemetry.index', ['status' => '5xx']) }}" class="btn btn-secondary btn-sm" style="font-size: 0.76rem; color: #dc2626;">🚨 Chỉ lỗi 5xx</a>
                <a href="{{ route('admin.telemetry.index', ['path' => '/products']) }}" class="btn btn-secondary btn-sm" style="font-size: 0.76rem;">🛒 Trang /products</a>
                <a href="{{ route('admin.telemetry.index', ['path' => '/api']) }}" class="btn btn-secondary btn-sm" style="font-size: 0.76rem;">🔌 API Calls</a>
            </div>

            <form method="GET" action="{{ route('admin.telemetry.index') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 0.65rem; align-items: end;">
                <div>
                    <label style="display: block; font-size: 0.74rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.25rem;">IP (Point Lookup)</label>
                    <input type="text" name="ip" value="{{ $filters['ip'] ?? '' }}" placeholder="VD: 1.52.187.157"
                           style="width: 100%; padding: 0.48rem 0.75rem; border: 1px solid var(--border-subtle); border-radius: 8px; background: var(--bg-surface-elevated); color: var(--text-main); font-size: 0.84rem;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.74rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.25rem;">Đường dẫn / URL</label>
                    <input type="text" name="path" value="{{ $filters['path'] ?? '' }}" placeholder="VD: /products, .json"
                           style="width: 100%; padding: 0.48rem 0.75rem; border: 1px solid var(--border-subtle); border-radius: 8px; background: var(--bg-surface-elevated); color: var(--text-main); font-size: 0.84rem;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.74rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.25rem;">Loại truy cập</label>
                    <select name="traffic" style="width: 100%; padding: 0.48rem 0.75rem; border: 1px solid var(--border-subtle); border-radius: 8px; background: var(--bg-surface-elevated); color: var(--text-main); font-size: 0.84rem;">
                        <option value="">Tất cả (Người + Bot)</option>
                        <option value="human" {{ ($filters['traffic'] ?? '') === 'human' ? 'selected' : '' }}>👤 Chỉ người thật</option>
                        <option value="bot" {{ ($filters['traffic'] ?? '') === 'bot' ? 'selected' : '' }}>🤖 Chỉ Bot / Crawler</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 0.74rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.25rem;">Method</label>
                    <select name="method" style="width: 100%; padding: 0.48rem 0.75rem; border: 1px solid var(--border-subtle); border-radius: 8px; background: var(--bg-surface-elevated); color: var(--text-main); font-size: 0.84rem;">
                        <option value="">Tất cả</option>
                        @foreach(['GET', 'POST', 'PUT', 'PATCH', 'DELETE'] as $m)
                            <option value="{{ $m }}" {{ ($filters['method'] ?? '') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 0.74rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.25rem;">Trạng thái (Status)</label>
                    <select name="status" style="width: 100%; padding: 0.48rem 0.75rem; border: 1px solid var(--border-subtle); border-radius: 8px; background: var(--bg-surface-elevated); color: var(--text-main); font-size: 0.84rem;">
                        <option value="">Tất cả</option>
                        <option value="2xx" {{ ($filters['status'] ?? '') === '2xx' ? 'selected' : '' }}>2xx (Thành công)</option>
                        <option value="3xx" {{ ($filters['status'] ?? '') === '3xx' ? 'selected' : '' }}>3xx (Chuyển hướng)</option>
                        <option value="4xx" {{ ($filters['status'] ?? '') === '4xx' ? 'selected' : '' }}>4xx (Lỗi Client / 404)</option>
                        <option value="5xx" {{ ($filters['status'] ?? '') === '5xx' ? 'selected' : '' }}>5xx (Lỗi Server)</option>
                        <option value="errors" {{ ($filters['status'] ?? '') === 'errors' ? 'selected' : '' }}>Tất cả lỗi (4xx + 5xx)</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 0.74rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.25rem;">Từ ngày</label>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}"
                           style="width: 100%; padding: 0.48rem 0.75rem; border: 1px solid var(--border-subtle); border-radius: 8px; background: var(--bg-surface-elevated); color: var(--text-main); font-size: 0.84rem;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.74rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.25rem;">Đến ngày</label>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}"
                           style="width: 100%; padding: 0.48rem 0.75rem; border: 1px solid var(--border-subtle); border-radius: 8px; background: var(--bg-surface-elevated); color: var(--text-main); font-size: 0.84rem;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.74rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.25rem;">Số dòng</label>
                    <select name="limit" style="width: 100%; padding: 0.48rem 0.75rem; border: 1px solid var(--border-subtle); border-radius: 8px; background: var(--bg-surface-elevated); color: var(--text-main); font-size: 0.84rem;">
                        @foreach([50, 100, 200] as $lim)
                            <option value="{{ $lim }}" {{ $limit === $lim ? 'selected' : '' }}>{{ $lim }} dòng</option>
                        @endforeach
                    </select>
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    <button type="submit" class="btn btn-primary btn-sm" style="flex: 1;">Lọc Log</button>
                    <a href="{{ route('admin.telemetry.index') }}" class="btn btn-secondary btn-sm">Xóa</a>
                </div>
            </form>
        </div>

        {{-- Access Logs Table --}}
        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 0.84rem;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-subtle); text-align: left; color: var(--text-muted);">
                        <th style="padding: 0.75rem;">Thời Gian</th>
                        <th style="padding: 0.75rem;">IP</th>
                        <th style="padding: 0.75rem;">Quốc Gia</th>
                        <th style="padding: 0.75rem;">Method / Path</th>
                        <th style="padding: 0.75rem;">Status</th>
                        <th style="padding: 0.75rem;">Latency</th>
                        <th style="padding: 0.75rem;">Shard</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr style="border-bottom: 1px solid var(--border-subtle);">
                            <td style="padding: 0.65rem 0.75rem; white-space: nowrap;">{{ $log->created_at }}</td>
                            <td style="padding: 0.65rem 0.75rem;">
                                <button type="button" onclick="inspectIpLocation('{{ $log->ip_address }}')"
                                        title="Bấm để xem vị trí IP trên bản đồ"
                                        style="background: rgba(37,99,235,0.08); border: 1px solid rgba(37,99,235,0.22); color: #2563eb; border-radius: 6px; padding: 0.2rem 0.5rem; font-family: monospace; font-size: 0.82rem; font-weight: 700; cursor: pointer;">
                                    📍 {{ $log->ip_address }}
                                </button>
                            </td>
                            <td style="padding: 0.65rem 0.75rem; white-space: nowrap;">
                                @php
                                    $cc = strtoupper((string) ($log->country_code ?? ''));
                                    $flag = strlen($cc) === 2
                                        ? mb_chr(ord($cc[0]) + 127397) . mb_chr(ord($cc[1]) + 127397)
                                        : '';
                                @endphp
                                @if($cc !== '')
                                    <span style="display: inline-flex; align-items: center; gap: 0.3rem; font-weight: 700; font-size: 0.82rem; color: var(--text-main);">
                                        <span>{{ $flag }}</span>
                                        <span>{{ $cc }}</span>
                                    </span>
                                @else
                                    <span style="color: var(--text-muted);">—</span>
                                @endif
                            </td>
                            <td style="padding: 0.65rem 0.75rem;">
                                @php $isBot = \Domain\Telemetry\Services\ScatterGatherQueryService::isBotUserAgent($log->user_agent ?? null); @endphp
                                <span style="font-size: 0.7rem; font-weight: 700; padding: 0.12rem 0.4rem; border-radius: 4px; margin-right: 0.35rem; background: {{ $isBot ? 'rgba(100,116,139,0.14)' : 'rgba(16,185,129,0.14)' }}; color: {{ $isBot ? '#64748b' : '#059669' }};">
                                    {{ $isBot ? '🤖 Bot' : '👤 User' }}
                                </span>
                                <strong>{{ $log->method }}</strong> {{ $log->path }}
                                @if($log->query_string)
                                    <span style="color: var(--text-muted);">?{{ \Illuminate\Support\Str::limit($log->query_string, 45) }}</span>
                                @endif
                            </td>
                            <td style="padding: 0.65rem 0.75rem; font-weight: 800; color: {{ $log->status_code >= 500 ? '#dc2626' : ($log->status_code >= 400 ? '#d97706' : '#059669') }};">
                                {{ $log->status_code }}
                            </td>
                            <td style="padding: 0.65rem 0.75rem;">{{ $log->latency_ms }} ms</td>
                            <td style="padding: 0.65rem 0.75rem;">#{{ $log->shard_id }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 1.5rem; text-align: center; color: var(--text-muted);">Chưa có log nào được ghi nhận.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- IP Geolocation Map Modal --}}
<div id="geo-modal" onclick="if(event.target===this) closeGeoModal()" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(15,23,42,0.75); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 1.5rem;">
    <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: 16px; width: 100%; max-width: 920px; overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,0.35);">
        <div style="padding: 1rem 1.25rem; border-bottom: 1px solid var(--border-subtle); display: flex; justify-content: space-between; align-items: center;">
            <strong id="geo-modal-title" style="font-size: 1rem; color: var(--text-main);">📍 Định vị IP</strong>
            <button type="button" onclick="closeGeoModal()" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: var(--text-muted);">✕</button>
        </div>
        <div id="geo-modal-body" style="padding: 1.25rem; font-size: 0.88rem; color: var(--text-sub);">
            Đang tra cứu vị trí...
        </div>
    </div>
</div>

<script>
async function inspectIpLocation(ip) {
    const modal = document.getElementById('geo-modal');
    const title = document.getElementById('geo-modal-title');
    const body = document.getElementById('geo-modal-body');
    title.textContent = '📍 Định vị IP: ' + ip;
    body.innerHTML = '<div style="padding: 1rem 0; text-align: center;">⏳ Đang tra cứu vị trí &amp; nhà mạng...</div>';
    modal.style.display = 'flex';

    try {
        const res = await fetch('/admin/telemetry/geo/' + encodeURIComponent(ip));
        const d = await res.json();
        if (!d.ok) {
            body.innerHTML = '<div style="color: #d97706; font-weight: 600;">⚠️ ' + (d.message || 'Không tra cứu được IP này.') + '</div>';
            return;
        }
        const mapsUrl = `https://www.google.com/maps?q=${d.lat},${d.lon}`;
        const mapEmbed = `https://maps.google.com/maps?q=${d.lat},${d.lon}&z=12&output=embed`;
        body.innerHTML = `
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.65rem; margin-bottom: 1rem;">
                <div><span style="color: var(--text-muted); font-size: 0.76rem; display: block;">Quốc gia</span><strong>${d.country} (${d.countryCode})</strong></div>
                <div><span style="color: var(--text-muted); font-size: 0.76rem; display: block;">Tỉnh / Thành phố</span><strong>${d.city || d.region || 'N/A'}</strong></div>
                <div style="grid-column: 1 / -1;"><span style="color: var(--text-muted); font-size: 0.76rem; display: block;">Nhà mạng (ISP)</span><strong>${d.isp || 'N/A'}</strong></div>
            </div>
            <iframe src="${mapEmbed}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" style="width: 100%; height: 460px; border: 1px solid var(--border-subtle); border-radius: 10px; margin-bottom: 0.9rem;"></iframe>
            <div style="display: flex; justify-content: flex-end; gap: 0.6rem;">
                <a href="${mapsUrl}" target="_blank" rel="noopener" class="btn btn-primary btn-sm">🗺️ Mở trên Google Maps ↗</a>
                <button type="button" onclick="closeGeoModal()" class="btn btn-secondary btn-sm">Đóng</button>
            </div>
        `;
    } catch (e) {
        body.innerHTML = '<div style="color: #dc2626;">❌ Lỗi kết nối khi tra cứu vị trí IP.</div>';
    }
}

function closeGeoModal() {
    document.getElementById('geo-modal').style.display = 'none';
}
</script>
@endsection
