@extends('admin.layouts.app')

@section('title', 'Sửa Sản Phẩm: ' . $product->name)

@section('content')
<div style="max-width: 980px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <a href="{{ route('admin.products.index') }}" style="color: var(--text-muted); text-decoration: none; font-size: 0.85rem;">← Quay lại danh sách</a>
            <h1 style="font-size: 1.5rem; font-weight: 800; color: var(--text-main); margin-top: 0.35rem;">✏️ Chỉnh Sửa: {{ $product->name }}</h1>
        </div>
        <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="btn btn-secondary btn-sm">↗ Xem Ngoài Web</a>
    </div>

    @if($errors->any())
        <div style="background: rgba(239,68,68,0.1); border: 1px solid #ef4444; color: #ef4444; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.25rem;">
            <ul style="margin: 0; padding-left: 1.25rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1.5rem; margin-bottom: 1.25rem;">
            <h3 style="font-size: 1.05rem; font-weight: 700; margin-bottom: 1rem;">1. Thông Tin Cơ Bản</h3>
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Tên sản phẩm *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Phân loại *</label>
                    <select name="product_type" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">
                        @foreach($types as $key => $label)
                            <option value="{{ $key }}" {{ old('product_type', $product->product_type) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Danh mục hiển thị *</label>
                    <input type="text" name="category" value="{{ old('category', $product->category) }}" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Badge nổi bật</label>
                    <input type="text" name="badge_text" value="{{ old('badge_text', $product->badge_text) }}" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Giá tham khảo từ (VNĐ) *</label>
                    <input type="number" name="price_from" value="{{ old('price_from', $product->price_from) }}" min="0" step="1000" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Ghi chú giá</label>
                    <input type="text" name="pricing_note" value="{{ old('pricing_note', $product->pricing_note) }}" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Thứ tự sắp xếp</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order) }}" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Link Live Demo</label>
                    <input type="url" name="demo_url" value="{{ old('demo_url', $product->demo_url) }}" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Link Video giới thiệu</label>
                    <input type="url" name="video_url" value="{{ old('video_url', $product->video_url) }}" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Ảnh Thumbnail URL</label>
                    <input type="text" name="thumbnail_url" value="{{ old('thumbnail_url', $product->thumbnail_url) }}" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">
                </div>
            </div>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1.5rem; margin-bottom: 1.25rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="font-size: 1.05rem; font-weight: 700; margin: 0;">2. Các Gói Tham Khảo (Packages)</h3>
                <button type="button" onclick="addPackageRow()" class="btn btn-secondary btn-sm">➕ Thêm Gói</button>
            </div>
            @php $pkgs = is_array($product->packages) ? $product->packages : []; @endphp
            <div id="packages-list" style="display: flex; flex-direction: column; gap: 0.65rem;">
                @forelse($pkgs as $i => $pkg)
                    <div class="package-row" style="display: grid; grid-template-columns: 1.5fr 1fr 2fr auto; gap: 0.65rem; align-items: center;">
                        <input type="text" name="packages[{{ $i }}][name]" value="{{ $pkg['name'] ?? '' }}" placeholder="Tên gói" style="padding: 0.5rem; border: 1px solid var(--border-subtle); border-radius: 4px; background: var(--bg-surface-elevated);">
                        <input type="number" name="packages[{{ $i }}][price]" value="{{ $pkg['price'] ?? 0 }}" placeholder="Giá (VNĐ)" step="1000" style="padding: 0.5rem; border: 1px solid var(--border-subtle); border-radius: 4px; background: var(--bg-surface-elevated);">
                        <input type="text" name="packages[{{ $i }}][description]" value="{{ $pkg['description'] ?? '' }}" placeholder="Mô tả ngắn" style="padding: 0.5rem; border: 1px solid var(--border-subtle); border-radius: 4px; background: var(--bg-surface-elevated);">
                        <button type="button" onclick="this.closest('.package-row').remove()" class="btn btn-danger btn-sm">✕</button>
                    </div>
                @empty
                    <div class="package-row" style="display: grid; grid-template-columns: 1.5fr 1fr 2fr auto; gap: 0.65rem; align-items: center;">
                        <input type="text" name="packages[0][name]" placeholder="Tên gói" style="padding: 0.5rem; border: 1px solid var(--border-subtle); border-radius: 4px; background: var(--bg-surface-elevated);">
                        <input type="number" name="packages[0][price]" placeholder="Giá (VNĐ)" step="1000" style="padding: 0.5rem; border: 1px solid var(--border-subtle); border-radius: 4px; background: var(--bg-surface-elevated);">
                        <input type="text" name="packages[0][description]" placeholder="Mô tả ngắn" style="padding: 0.5rem; border: 1px solid var(--border-subtle); border-radius: 4px; background: var(--bg-surface-elevated);">
                        <button type="button" onclick="this.closest('.package-row').remove()" class="btn btn-danger btn-sm">✕</button>
                    </div>
                @endforelse
            </div>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1.5rem; margin-bottom: 1.25rem;">
            <h3 style="font-size: 1.05rem; font-weight: 700; margin-bottom: 1rem;">3. Công Nghệ, Tính Năng &amp; Tuân Thủ</h3>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Tech Stack (cách nhau dấu phẩy)</label>
                <input type="text" name="tech_stack_raw" value="{{ old('tech_stack_raw', is_array($product->tech_stack) ? implode(', ', $product->tech_stack) : '') }}" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Tính năng nổi bật (mỗi dòng 1 ý)</label>
                <textarea name="features_raw" rows="4" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">{{ old('features_raw', is_array($product->features) ? implode("\n", $product->features) : '') }}</textarea>
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Tóm tắt ngắn</label>
                <textarea name="summary" rows="2" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">{{ old('summary', $product->summary) }}</textarea>
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Mô tả chi tiết (Markdown)</label>
                <textarea name="description_markdown" rows="7" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated); font-family: monospace;">{{ old('description_markdown', $product->description_markdown) }}</textarea>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Điều khoản cấp quyền (License)</label>
                    <textarea name="license_terms" rows="2" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">{{ old('license_terms', $product->license_terms) }}</textarea>
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Lưu ý sử dụng hợp pháp (Compliance Notice)</label>
                    <textarea name="compliance_notice" rows="2" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">{{ old('compliance_notice', $product->compliance_notice) }}</textarea>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Zalo liên hệ</label>
                    <input type="text" name="zalo_contact" value="{{ old('zalo_contact', $product->zalo_contact) }}" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Telegram liên hệ</label>
                    <input type="text" name="telegram_contact" value="{{ old('telegram_contact', $product->telegram_contact) }}" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-surface-elevated);">
                </div>
            </div>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1.25rem; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; gap: 1.5rem;">
                <label style="display: flex; align-items: center; gap: 0.45rem; font-weight: 700;">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}> Hiển thị
                </label>
                <label style="display: flex; align-items: center; gap: 0.45rem; font-weight: 700;">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}> Nổi bật
                </label>
            </div>
            <button type="submit" class="btn btn-primary" style="font-weight: 700;">💾 Cập Nhật Sản Phẩm</button>
        </div>
    </form>
</div>

<script>
let packageIndex = {{ count($pkgs) > 0 ? count($pkgs) : 1 }};
function addPackageRow() {
    const list = document.getElementById('packages-list');
    const row = document.createElement('div');
    row.className = 'package-row';
    row.style.cssText = 'display: grid; grid-template-columns: 1.5fr 1fr 2fr auto; gap: 0.65rem; align-items: center;';
    row.innerHTML = `
        <input type="text" name="packages[${packageIndex}][name]" placeholder="Tên gói" style="padding: 0.5rem; border: 1px solid var(--border-subtle); border-radius: 4px; background: var(--bg-surface-elevated);">
        <input type="number" name="packages[${packageIndex}][price]" placeholder="Giá (VNĐ)" step="1000" style="padding: 0.5rem; border: 1px solid var(--border-subtle); border-radius: 4px; background: var(--bg-surface-elevated);">
        <input type="text" name="packages[${packageIndex}][description]" placeholder="Mô tả ngắn" style="padding: 0.5rem; border: 1px solid var(--border-subtle); border-radius: 4px; background: var(--bg-surface-elevated);">
        <button type="button" onclick="this.closest('.package-row').remove()" class="btn btn-danger btn-sm">✕</button>
    `;
    list.appendChild(row);
    packageIndex++;
}
</script>
@endsection
