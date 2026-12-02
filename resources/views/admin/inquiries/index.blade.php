@extends('admin.layouts.app')

@section('title', 'Yêu Cầu Tư Vấn Khách Hàng')

@section('content')
<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.75rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="font-size: 1.6rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.35rem;">
            📩 Yêu Cầu Tư Vấn &amp; Báo Giá
        </h1>
        <p style="color: var(--text-sub); font-size: 0.9rem;">
            Danh sách khách hàng để lại thông tin tư vấn từ mục Showcase Website &amp; Tool.
        </p>
    </div>
    <form action="{{ route('admin.inquiries.index') }}" method="GET" style="display: flex; gap: 0.5rem;">
        <select name="status" onchange="this.form.submit()" style="padding: 0.5rem 0.8rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-card);">
            <option value="">-- Tất cả trạng thái --</option>
            @foreach($statuses as $stKey => $stLabel)
                <option value="{{ $stKey }}" {{ request('status') === $stKey ? 'selected' : '' }}>{{ $stLabel }}</option>
            @endforeach
        </select>
    </form>
</div>

<div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); overflow: hidden;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.86rem;">
            <thead>
                <tr style="background: var(--bg-surface-elevated); border-bottom: 1px solid var(--border-subtle); color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                    <th style="padding: 0.85rem 1rem;">Khách Hàng</th>
                    <th style="padding: 0.85rem 1rem;">Sản Phẩm / Gói</th>
                    <th style="padding: 0.85rem 1rem;">Nhu Cầu</th>
                    <th style="padding: 0.85rem 1rem;">Trạng Thái &amp; Ghi Chú</th>
                    <th style="padding: 0.85rem 1rem; text-align: right;">Xóa</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inquiries as $inq)
                    <tr style="border-bottom: 1px solid var(--border-subtle); vertical-align: top;">
                        <td style="padding: 0.9rem 1rem;">
                            <div style="font-weight: 700; color: var(--text-main);">{{ $inq->customer_name }}</div>
                            <div style="font-size: 0.8rem; color: #2563eb; font-weight: 600;">
                                {{ $channels[$inq->contact_channel] ?? $inq->contact_channel }}: {{ $inq->contact_value }}
                            </div>
                            <div style="font-size: 0.74rem; color: var(--text-muted); margin-top: 0.2rem;">
                                {{ $inq->created_at?->format('d/m/Y H:i') }}
                            </div>
                        </td>
                        <td style="padding: 0.9rem 1rem;">
                            <div style="font-weight: 600; color: var(--text-main);">{{ $inq->product_name ?: 'Tư vấn chung' }}</div>
                            @if($inq->selected_package)
                                <div style="font-size: 0.78rem; color: var(--accent-emerald); font-weight: 600;">Gói: {{ $inq->selected_package }}</div>
                            @endif
                            @if($inq->budget_range)
                                <div style="font-size: 0.76rem; color: var(--text-muted);">Ngân sách: {{ $inq->budget_range }}</div>
                            @endif
                        </td>
                        <td style="padding: 0.9rem 1rem; max-width: 320px;">
                            <div style="white-space: pre-wrap; color: var(--text-sub); line-height: 1.5;">{{ $inq->message }}</div>
                        </td>
                        <td style="padding: 0.9rem 1rem;">
                            <form action="{{ route('admin.inquiries.update', $inq->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 0.45rem; min-width: 210px;">
                                @csrf
                                @method('PUT')
                                <select name="status" style="padding: 0.4rem 0.6rem; border: 1px solid var(--border-subtle); border-radius: 4px; background: var(--bg-surface-elevated); font-size: 0.82rem;">
                                    @foreach($statuses as $stKey => $stLabel)
                                        <option value="{{ $stKey }}" {{ $inq->status === $stKey ? 'selected' : '' }}>{{ $stLabel }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="admin_note" value="{{ $inq->admin_note }}" placeholder="Ghi chú nội bộ..."
                                       style="padding: 0.4rem 0.6rem; border: 1px solid var(--border-subtle); border-radius: 4px; background: var(--bg-surface-elevated); font-size: 0.8rem;">
                                <button type="submit" class="btn btn-secondary btn-sm" style="align-self: flex-start; font-size: 0.76rem;">Lưu trạng thái</button>
                            </form>
                        </td>
                        <td style="padding: 0.9rem 1rem; text-align: right;">
                            <form action="{{ route('admin.inquiries.destroy', $inq->id) }}" method="POST" onsubmit="return confirm('Xóa yêu cầu này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 2rem; text-align: center; color: var(--text-muted);">
                            Chưa có yêu cầu tư vấn nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($inquiries->hasPages())
        <div style="padding: 1rem;">{{ $inquiries->links() }}</div>
    @endif
</div>
@endsection
