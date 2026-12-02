@extends('admin.layouts.app')

@section('title', 'Quản Lý Showcase Website & Tool')

@section('content')
<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="font-size: 1.6rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.35rem;">
            💼 Quản Lý Showcase Website &amp; Tool
        </h1>
        <p style="color: var(--text-sub); font-size: 0.9rem;">
            Quản lý các mẫu website, source code và phần mềm tiện ích giới thiệu trên TechHub.
        </p>
    </div>

    <div style="display: flex; gap: 0.75rem;">
        <a href="{{ route('products.index') }}" target="_blank" class="btn btn-secondary btn-sm">
            🌐 Xem Showcase ↗
        </a>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
            ➕ Thêm Sản Phẩm Mới
        </a>
    </div>
</div>

{{-- Filter Bar --}}
<div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1.1rem 1.25rem; margin-bottom: 1.5rem;">
    <form action="{{ route('admin.products.index') }}" method="GET" style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Tìm tên sản phẩm, slug..."
               style="flex: 1; min-width: 240px; padding: 0.55rem 0.85rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); color: var(--text-main); font-size: 0.88rem;">
        <select name="type" onchange="this.form.submit()"
                style="min-width: 220px; padding: 0.55rem 0.85rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); color: var(--text-main); font-size: 0.88rem;">
            <option value="">-- Tất cả phân loại --</option>
            @foreach($types as $key => $label)
                <option value="{{ $key }}" {{ request('type') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-secondary btn-sm">Lọc</button>
    </form>
</div>

{{-- Table --}}
<div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); overflow: hidden;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.88rem;">
            <thead>
                <tr style="background: var(--bg-surface-elevated); border-bottom: 1px solid var(--border-subtle); color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                    <th style="padding: 0.85rem 1rem;">Sản Phẩm</th>
                    <th style="padding: 0.85rem 1rem;">Loại</th>
                    <th style="padding: 0.85rem 1rem;">Giá Tham Khảo</th>
                    <th style="padding: 0.85rem 1rem;">Gói</th>
                    <th style="padding: 0.85rem 1rem;">Trạng Thái</th>
                    <th style="padding: 0.85rem 1rem; text-align: right;">Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr style="border-bottom: 1px solid var(--border-subtle);">
                        <td style="padding: 0.9rem 1rem;">
                            <div style="font-weight: 700; color: var(--text-main);">{{ $product->name }}</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">slug: {{ $product->slug }}</div>
                        </td>
                        <td style="padding: 0.9rem 1rem;">
                            <span style="font-size: 0.78rem; font-weight: 600; padding: 0.2rem 0.55rem; border-radius: 999px; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle);">
                                {{ $product->type_label }}
                            </span>
                        </td>
                        <td style="padding: 0.9rem 1rem; font-weight: 800; color: var(--accent-emerald);">
                            {{ $product->formatted_price_from }}
                        </td>
                        <td style="padding: 0.9rem 1rem;">
                            {{ is_array($product->packages) ? count($product->packages) : 0 }} gói
                        </td>
                        <td style="padding: 0.9rem 1rem;">
                            <form action="{{ route('admin.products.toggle', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" style="border: none; background: transparent; cursor: pointer; font-size: 0.82rem; font-weight: 700; color: {{ $product->is_active ? 'var(--accent-emerald)' : 'var(--text-muted)' }};">
                                    ● {{ $product->is_active ? 'Hiển thị' : 'Đang ẩn' }}
                                </button>
                            </form>
                        </td>
                        <td style="padding: 0.9rem 1rem; text-align: right;">
                            <div style="display: flex; gap: 0.4rem; justify-content: flex-end;">
                                @if($product->local_demo_slug)
                                    <a href="{{ route('admin.products.export_demo', $product->id) }}" class="btn btn-secondary btn-sm" title="Đóng gói & tải ZIP mẫu demo">📦 ZIP</a>
                                @endif
                                <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="btn btn-secondary btn-sm">↗</a>
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-secondary btn-sm">✏️ Sửa</a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Xóa sản phẩm này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 2rem; text-align: center; color: var(--text-muted);">
                            Chưa có sản phẩm Showcase nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
        <div style="padding: 1rem;">{{ $products->links() }}</div>
    @endif
</div>
@endsection
