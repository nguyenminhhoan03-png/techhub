@extends('layouts.app')

@section('meta_title', 'Telemetry & Shard Monitor | TechHub Admin')

@section('content')
<section style="padding: 2rem 0 4rem;">
    <div class="container">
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

        {{-- Shard Distribution & Top Search Keywords --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.25rem; margin-bottom: 1.75rem;">
            <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.25rem;">
                <h2 style="font-size: 1rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.85rem;">🗄️ Phân Bổ Dữ Liệu Theo Shard</h2>
                @foreach($shardStats as $st)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.6rem 0; border-bottom: 1px dashed var(--border-subtle); font-size: 0.86rem;">
                        <span><strong>Shard #{{ $st['shard'] }}</strong> <code style="font-size: 0.78rem; color: var(--text-muted);">({{ $st['connection'] }})</code></span>
                        <span style="font-weight: 700; color: #2563eb;">{{ number_format($st['total_logs']) }} logs</span>
                    </div>
                @endforeach
            </div>

            <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.25rem;">
                <h2 style="font-size: 1rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.85rem;">🔍 Top Từ Khóa Người Dùng Tìm Kiếm</h2>
                @forelse($topKeywords as $kw)
                    <div style="display: flex; justify-content: space-between; padding: 0.45rem 0; border-bottom: 1px dashed var(--border-subtle); font-size: 0.86rem;">
                        <span>{{ $kw->keyword }}</span>
                        <span style="font-weight: 700; color: #059669;">{{ $kw->total }} lượt</span>
                    </div>
                @empty
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0;">Chưa có dữ liệu tìm kiếm.</p>
                @endforelse
            </div>
        </div>

        {{-- Filter Form --}}
        <form method="GET" action="{{ route('admin.telemetry.index') }}" style="display: flex; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 1.25rem;">
            <input type="text" name="ip" value="{{ $filterIp }}" placeholder="Lọc theo IP (Point Lookup)..."
                   style="padding: 0.5rem 0.85rem; border: 1px solid var(--border-subtle); border-radius: 8px; background: var(--bg-card); color: var(--text-main); font-size: 0.86rem;">
            <input type="number" name="status" value="{{ $filterStatus }}" placeholder="Status (VD: 404, 500)"
                   style="width: 180px; padding: 0.5rem 0.85rem; border: 1px solid var(--border-subtle); border-radius: 8px; background: var(--bg-card); color: var(--text-main); font-size: 0.86rem;">
            <button type="submit" class="btn btn-primary btn-sm">Lọc Log</button>
            <a href="{{ route('admin.telemetry.index') }}" class="btn btn-secondary btn-sm">Xóa Lọc</a>
        </form>

        {{-- Access Logs Table --}}
        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 0.84rem;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-subtle); text-align: left; color: var(--text-muted);">
                        <th style="padding: 0.75rem;">Thời Gian</th>
                        <th style="padding: 0.75rem;">IP</th>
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
                            <td style="padding: 0.65rem 0.75rem;"><code>{{ $log->ip_address }}</code></td>
                            <td style="padding: 0.65rem 0.75rem;">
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
                            <td colspan="6" style="padding: 1.5rem; text-align: center; color: var(--text-muted);">Chưa có log nào được ghi nhận.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
