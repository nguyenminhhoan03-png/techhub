@extends('layouts.app')
@php
    $isEn = app()->getLocale() === 'en';
    $typeLabels = $isEn ? \Domain\Showcase\Entities\ShowcaseProduct::TYPES_EN : $types;
@endphp

@section('meta_title', $isEn ? 'Website Templates, Source Code & Utility Software | TechHub' : 'Showcase Website, Source Code & Phần Mềm Tiện Ích | TechHub')
@section('meta_description', $isEn ? 'Catalog of SEO-ready website templates, Laravel/Python source code, and utility software built by an Independent Developer. Preview live demos and request direct consultation.' : 'Danh mục mẫu website chuẩn SEO, source code Laravel/Python và phần mềm tiện ích do Independent Developer tự phát triển. Xem demo và liên hệ tư vấn trực tiếp.')
@section('meta_keywords', $isEn ? 'website templates, laravel source code, python desktop tools, affiliate marketing software, ai subtitle tool, techhub' : 'mua bán website, thiết kế website chuẩn seo, source code laravel, tool desktop python, phần mềm marketing affiliate, phần mềm ai vietsub video, techhub')
@section('og_type', 'website')
@section('canonical_url', route('products.index'))

@push('schemas')
@php
    $productsCollectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $isEn ? 'Website Templates, Source Code & Utility Software | TechHub' : 'Website Mẫu, Source Code & Phần Mềm Tiện Ích | TechHub',
        'url' => route('products.index'),
        'inLanguage' => $isEn ? 'en' : 'vi',
        'description' => $isEn ? 'Catalog of SEO-ready website templates, source code, and utility software built by an Independent Developer.' : 'Danh mục website chuẩn SEO, source code và phần mềm tiện ích do Independent Developer phát triển.',
    ];
    $productsBreadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => $isEn ? 'Home' : 'Trang Chủ', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $isEn ? 'Websites & Tools' : 'Website & Tool', 'item' => route('products.index')],
        ],
    ];
@endphp
<script type="application/ld+json">@json($productsCollectionSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
<script type="application/ld+json">@json($productsBreadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
@endpush

@section('content')
<section style="padding: 2.5rem 0 4.5rem;">
    <div class="container">

        {{-- Breadcrumb --}}
        <div class="breadcrumb" style="margin-bottom: 1.5rem;">
            <a href="{{ url('/') }}">{{ __('home') }}</a>
            <span>/</span>
            <span style="color: var(--text-main); font-weight: 600;">{{ $isEn ? '💼 Websites, Source Code & Tools' : '💼 Website, Source Code & Tool' }}</span>
        </div>

        {{-- Hero Banner --}}
        <div class="page-hero-banner" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #1d4ed8 100%); border: 1px solid rgba(59,130,246,0.35); border-radius: var(--radius-xl); padding: 2.5rem 2rem; margin-bottom: 2.25rem; position: relative; overflow: hidden; box-shadow: 0 20px 45px rgba(15,23,42,0.25);">
            <div style="position: relative; z-index: 2; max-width: 820px;">
                <div style="display: inline-flex; align-items: center; gap: 0.45rem; background: rgba(59,130,246,0.2); border: 1px solid rgba(147,197,253,0.4); padding: 0.35rem 0.85rem; border-radius: 999px; font-size: 0.78rem; font-weight: 700; color: #bfdbfe; margin-bottom: 1rem;">
                    <span>👨‍💻</span> <span>{{ $isEn ? 'INDEPENDENT DEVELOPER SHOWCASE — LIVE DEMO & DIRECT CONSULTATION' : 'INDEPENDENT DEVELOPER SHOWCASE — XEM DEMO & TƯ VẤN TRỰC TIẾP' }}</span>
                </div>
                <h1 style="font-size: 2.15rem; font-weight: 900; color: #ffffff; line-height: 1.25; margin-bottom: 0.85rem;">
                    {{ $isEn ? 'Website Templates, Source Code & Utility Software' : 'Website Mẫu, Source Code & Phần Mềm Tiện Ích' }}
                </h1>
                <p style="color: #cbd5e1; font-size: 1rem; line-height: 1.7; margin-bottom: 1.5rem;">
                    {{ $isEn
                        ? 'Curated websites, full-stack source code, and desktop utilities built for individuals and small businesses. Preview live demos, check reference pricing, and request direct consultation before deployment.'
                        : 'Tổng hợp các sản phẩm website, mã nguồn và công cụ phần mềm tự phát triển cho cá nhân và doanh nghiệp nhỏ. Tham khảo demo, mức giá dự kiến và gửi yêu cầu tư vấn trực tiếp trước khi triển khai.' }}
                </p>

                <div style="display: flex; gap: 0.85rem; flex-wrap: wrap; align-items: center;">
                    <a href="https://zalo.me/0866655803" target="_blank" rel="noopener"
                       style="display: inline-flex; align-items: center; gap: 0.45rem; background: #0068ff; color: #ffffff; text-decoration: none; padding: 0.55rem 1.15rem; border-radius: 999px; font-size: 0.88rem; font-weight: 700;">
                        <span>💬</span> <span>{{ $isEn ? 'Zalo Consultation: 0866655803' : 'Zalo Tư Vấn: 0866655803' }}</span>
                    </a>
                    <a href="https://t.me/hoannm" target="_blank" rel="noopener"
                       style="display: inline-flex; align-items: center; gap: 0.45rem; background: #229ed9; color: #ffffff; text-decoration: none; padding: 0.55rem 1.15rem; border-radius: 999px; font-size: 0.88rem; font-weight: 700;">
                        <span>🚀</span> <span>Telegram: @hoannm</span>
                    </a>
                    <a href="{{ route('legal.warranty') }}" style="color: #e2e8f0; font-size: 0.84rem; font-weight: 600; text-decoration: underline;">
                        {{ $isEn ? 'View delivery & support process →' : 'Xem quy trình bàn giao & hỗ trợ →' }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Filter & Search Bar --}}
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; margin-bottom: 2rem;">
            <div class="game-quick-chips" style="margin: 0;">
                <a href="{{ route('products.index', array_filter(['q' => $search])) }}"
                   class="chip-pill {{ !$activeType ? 'active' : '' }}">
                    <span class="chip-icon">⚡</span> <span class="chip-text">{{ $isEn ? 'All' : 'Tất Cả' }}</span>
                </a>
                @foreach($typeLabels as $typeKey => $typeLabel)
                    <a href="{{ route('products.index', array_filter(['type' => $typeKey, 'q' => $search])) }}"
                       class="chip-pill {{ $activeType === $typeKey ? 'active' : '' }}">
                        <span class="chip-icon">
                            @if($typeKey === 'website_template') 🌐
                            @elseif($typeKey === 'desktop_tool') 🖥️
                            @elseif($typeKey === 'source_code') 🧩
                            @else 🛠️
                            @endif
                        </span>
                        <span class="chip-text">{{ $typeLabel }}</span>
                    </a>
                @endforeach
            </div>

            <form action="{{ route('products.index') }}" method="GET" style="display: flex; gap: 0.5rem; align-items: center; width: 100%; max-width: 360px;">
                @if($activeType)
                    <input type="hidden" name="type" value="{{ $activeType }}">
                @endif
                <input type="text" name="q" value="{{ $search }}" placeholder="{{ $isEn ? 'Search websites, tools, tech stack...' : 'Tìm website, tool, công nghệ...' }}"
                       style="flex: 1; min-width: 0; padding: 0.5rem 0.9rem; border: 1px solid var(--border-subtle); border-radius: 999px; background: var(--bg-card); color: var(--text-main); font-size: 0.86rem;">
                <button type="submit" class="btn btn-primary btn-sm" style="border-radius: 999px; flex-shrink: 0;">{{ $isEn ? 'Search' : 'Tìm' }}</button>
            </form>
        </div>

        {{-- Products Grid --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr)); gap: 1.75rem; margin-bottom: 3.5rem;">
            @forelse($products as $product)
                <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); overflow: hidden; display: flex; flex-direction: column; box-shadow: var(--shadow-card); transition: transform 0.25s ease, border-color 0.25s ease;"
                     onmouseover="this.style.transform='translateY(-4px)';this.style.borderColor='var(--accent-indigo)'"
                     onmouseout="this.style.transform='translateY(0)';this.style.borderColor='var(--border-subtle)'">

                    {{-- Cover --}}
                    <div style="position: relative; aspect-ratio: 16 / 10; background: linear-gradient(135deg, #0f172a, #1e293b); overflow: hidden;">
                        @if($product->thumbnail_url)
                            <img src="{{ $product->thumbnail_url }}" alt="{{ $product->localizedName() }}" loading="lazy"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div style="width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #e2e8f0; gap: 0.5rem; padding: 1.25rem; text-align: center;">
                                <span style="font-size: 2.75rem;">
                                    @if($product->product_type === 'desktop_tool') 🖥️
                                    @elseif($product->product_type === 'source_code') 🧩
                                    @elseif($product->product_type === 'custom_service') 🛠️
                                    @else 🌐
                                    @endif
                                </span>
                                <span style="font-size: 0.78rem; font-weight: 700; letter-spacing: 0.04em; color: #93c5fd; text-transform: uppercase;">
                                    {{ $product->localizedTypeLabel() }}
                                </span>
                            </div>
                        @endif

                        <div style="position: absolute; top: 12px; left: 12px; display: flex; gap: 0.35rem;">
                            <span style="background: rgba(15,23,42,0.88); color: #ffffff; font-size: 0.7rem; font-weight: 700; padding: 0.22rem 0.6rem; border-radius: 6px;">
                                {{ $product->localizedTypeLabel() }}
                            </span>
                        </div>

                        @if($product->badge_text)
                            <div style="position: absolute; top: 12px; right: 12px;">
                                <span style="background: #2563eb; color: #ffffff; font-size: 0.68rem; font-weight: 800; padding: 0.22rem 0.6rem; border-radius: 6px;">
                                    {{ $product->badge_text }}
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Body --}}
                    <div style="padding: 1.35rem; display: flex; flex-direction: column; flex: 1;">
                        @if(!empty($product->tech_stack))
                            <div style="display: flex; gap: 0.35rem; flex-wrap: wrap; margin-bottom: 0.65rem;">
                                @foreach(array_slice($product->tech_stack, 0, 4) as $tech)
                                    <span style="font-size: 0.72rem; color: #2563eb; background: rgba(37,99,235,0.08); border: 1px solid rgba(37,99,235,0.2); padding: 0.12rem 0.45rem; border-radius: 4px; font-weight: 600;">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <h2 style="font-size: 1.1rem; font-weight: 800; color: var(--text-main); line-height: 1.4; margin-bottom: 0.6rem;">
                            <a href="{{ route('products.show', $product->slug) }}" style="color: inherit; text-decoration: none;">
                                {{ $product->localizedName() }}
                            </a>
                        </h2>

                        @if($product->localizedSummary())
                            <p style="font-size: 0.86rem; color: var(--text-sub); line-height: 1.6; margin-bottom: 1rem;">
                                {{ \Illuminate\Support\Str::limit($product->localizedSummary(), 130) }}
                            </p>
                        @endif

                        <div style="margin-top: auto; padding-top: 0.9rem; border-top: 1px solid var(--border-subtle); display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;">
                            <div>
                                <span style="font-size: 0.72rem; color: var(--text-muted); display: block;">
                                    {{ $product->price_from > 0 ? ($isEn ? 'From' : 'Tham khảo từ') : ($isEn ? 'Pricing' : 'Chi phí') }}
                                </span>
                                <span style="font-size: 1.15rem; font-weight: 900; color: #10b981;">
                                    {{ $product->price_from > 0 ? $product->formatted_price_from : ($isEn ? 'Contact for Quote' : $product->formatted_price_from) }}
                                </span>
                            </div>

                            <div style="display: flex; gap: 0.45rem; align-items: center;">
                                @if($product->demo_url)
                                    <a href="{{ $product->demo_url }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm" style="font-size: 0.78rem;">
                                        Demo ↗
                                    </a>
                                @endif
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary btn-sm" style="font-size: 0.8rem; font-weight: 700;">
                                    {{ $isEn ? 'View Details →' : 'Xem Chi Tiết →' }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; padding: 3rem; text-align: center; background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg);">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">💼</div>
                    <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.35rem;">{{ $isEn ? 'No matching products found' : 'Chưa tìm thấy sản phẩm phù hợp' }}</h3>
                    <p style="color: var(--text-sub); font-size: 0.9rem; margin-bottom: 1.25rem;">{{ $isEn ? 'Try another category or message your requirements directly via Zalo.' : 'Hãy thử chọn phân loại khác hoặc nhắn trực tiếp nhu cầu của bạn qua Zalo.' }}</p>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">{{ $isEn ? 'View All' : 'Xem Tất Cả' }}</a>
                </div>
            @endforelse
        </div>

        @if($products->hasPages())
            <div style="display: flex; justify-content: center; margin-bottom: 3.5rem;">
                {{ $products->links() }}
            </div>
        @endif

        {{-- Custom Development & IT Project Mentoring CTA --}}
        <div style="background: linear-gradient(135deg, rgba(15,118,110,0.12), rgba(37,99,235,0.1)); border: 1px solid rgba(20,184,166,0.35); border-radius: var(--radius-lg); padding: 1.75rem 2rem; margin-bottom: 2.25rem; display: flex; align-items: center; justify-content: space-between; gap: 1.5rem; flex-wrap: wrap;">
            <div style="max-width: 720px;">
                <div style="font-size: 0.76rem; font-weight: 800; color: #0f766e; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.35rem;">
                    🛠️ Thiết Kế &amp; Lập Trình Theo Yêu Cầu
                </div>
                <h2 style="font-size: 1.28rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.35rem;">
                    Cần Code Website Riêng, Tool Tùy Chỉnh Hoặc Tư Vấn Kỹ Thuật Đồ Án CNTT?
                </h2>
                <p style="font-size: 0.88rem; color: var(--text-sub); line-height: 1.65; margin: 0;">
                    Nhận thiết kế website chuẩn SEO, lập trình phần mềm Python/REST API theo nghiệp vụ riêng, hỗ trợ fix bug 1-1 và xây dựng prototype tham khảo cho đồ án CNTT.
                </p>
            </div>
            <a href="{{ route('services.index') }}" class="btn btn-primary" style="padding: 0.75rem 1.35rem; font-weight: 800; white-space: nowrap;">
                Xem Bảng Giá &amp; Gửi Yêu Cầu →
            </a>
        </div>

        {{-- Transparent 3-Step Workflow --}}
        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr)); gap: 1.5rem; box-shadow: var(--shadow-card);">
            <div>
                <div style="font-size: 1.35rem; margin-bottom: 0.35rem;">1️⃣</div>
                <h3 style="font-size: 1rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.25rem;">Xem Demo &amp; Chọn Gói</h3>
                <p style="font-size: 0.84rem; color: var(--text-sub); line-height: 1.6; margin: 0;">Kiểm tra tính năng thực tế, tech stack và phạm vi sử dụng hợp pháp của từng sản phẩm.</p>
            </div>
            <div>
                <div style="font-size: 1.35rem; margin-bottom: 0.35rem;">2️⃣</div>
                <h3 style="font-size: 1rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.25rem;">Trao Đổi &amp; Báo Giá Trực Tiếp</h3>
                <p style="font-size: 0.84rem; color: var(--text-sub); line-height: 1.6; margin: 0;">Gửi yêu cầu hoặc nhắn Zalo/Telegram để thống nhất tùy biến, thời gian và chi phí.</p>
            </div>
            <div>
                <div style="font-size: 1.35rem; margin-bottom: 0.35rem;">3️⃣</div>
                <h3 style="font-size: 1rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.25rem;">Bàn Giao &amp; Hỗ Trợ Kỹ Thuật</h3>
                <p style="font-size: 0.84rem; color: var(--text-sub); line-height: 1.6; margin: 0;">Bàn giao mã nguồn/bộ cài kèm tài liệu hướng dẫn và hỗ trợ kỹ thuật theo cam kết.</p>
            </div>
        </div>

    </div>
</section>
@endsection
