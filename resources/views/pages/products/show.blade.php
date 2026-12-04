@extends('layouts.app')
@php
    $isEn = app()->getLocale() === 'en';
    $localizedName = $product->localizedName();
    $localizedSummary = $product->localizedSummary();
    $localizedTypeLabel = $product->localizedTypeLabel();
    $localizedPricingNote = $product->localizedPricingNote();
    $localizedPackages = $product->localizedPackages();
    $localizedFeatures = $product->localizedFeatures();
    $localizedDescription = $product->localizedDescription();
    $contactQuoteLabel = $isEn ? 'Contact for Quote' : 'Liên hệ báo giá';
@endphp

@section('meta_title', $product->localizedMetaTitle() . ' | TechHub Showcase')
@section('meta_description', $product->localizedMetaDescription())
@section('meta_keywords', $localizedName . ', ' . $localizedTypeLabel . ', ' . (is_array($product->tech_stack) ? implode(', ', $product->tech_stack) : '') . ', techhub')
@section('og_type', 'product')
@section('og_image', $product->thumbnail_url ? asset($product->thumbnail_url) : asset('images/techhub-og.png'))
@section('canonical_url', route('products.show', $product->slug))

@push('schemas')
@php
    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $localizedName,
        'inLanguage' => $isEn ? 'en' : 'vi',
        'image' => [$product->thumbnail_url ? asset($product->thumbnail_url) : asset('images/techhub-og.png')],
        'description' => $localizedSummary ?: $localizedName,
        'sku' => 'PROD-' . $product->id,
        'category' => $localizedTypeLabel,
        'brand' => [
            '@type' => 'Brand',
            'name' => 'TechHub Studio',
        ],
    ];
    if ($product->price_from > 0) {
        $productSchema['offers'] = [
            '@type' => 'Offer',
            'url' => route('products.show', $product->slug),
            'priceCurrency' => 'VND',
            'price' => (string) $product->price_from,
            'availability' => 'https://schema.org/InStock',
            'seller' => [
                '@type' => 'Organization',
                'name' => 'TechHub Studio',
            ],
        ];
    }
    $productBreadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => $isEn ? 'Home' : 'Trang Chủ', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $isEn ? 'Websites & Tools' : 'Website & Tool', 'item' => route('products.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $localizedName, 'item' => route('products.show', $product->slug)],
        ],
    ];
@endphp
<script type="application/ld+json">@json($productSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
<script type="application/ld+json">@json($productBreadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
@endpush

@section('content')
<section style="padding: 2rem 0 4.5rem;">
    <div class="container">

        {{-- Breadcrumb --}}
        <div class="breadcrumb" style="margin-bottom: 1.5rem;">
            <a href="{{ url('/') }}">{{ __('home') }}</a>
            <span>/</span>
            <a href="{{ route('products.index') }}">{{ $isEn ? 'Websites & Tools' : 'Website & Tool' }}</a>
            <span>/</span>
            <span style="color: var(--text-main); font-weight: 600;">{{ $localizedName }}</span>
        </div>

        @if(session('inquiry_success'))
            <div style="background: rgba(16,185,129,0.12); border: 1px solid #10b981; color: #047857; padding: 1rem 1.25rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; font-weight: 700;">
                ✅ {{ session('inquiry_success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: rgba(239,68,68,0.1); border: 1px solid #ef4444; color: #b91c1c; padding: 1rem 1.25rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                <strong style="display: block; margin-bottom: 0.35rem;">Vui lòng kiểm tra lại thông tin gửi yêu cầu:</strong>
                <ul style="margin: 0; padding-left: 1.25rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Main 2-Column Showcase Header --}}
        <div class="deal-showcase-grid" style="display: grid; grid-template-columns: 440px 1fr; gap: 2.25rem; align-items: start; margin-bottom: 2.75rem;">

            {{-- Left: Preview Card + Demo Screenshots Gallery --}}
            @php
                $galleryImages = $product->galleryImages();
                $mainThumb = $galleryImages[0] ?? $product->thumbnail_url;
            @endphp
            <div style="display: flex; flex-direction: column; gap: 1.15rem; position: sticky; top: 96px;">
                <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-xl); overflow: hidden; box-shadow: var(--shadow-card);">
                    <div style="aspect-ratio: 16 / 10; background: linear-gradient(135deg, #0f172a, #1e293b); position: relative; cursor: {{ $mainThumb ? 'zoom-in' : 'default' }};"
                         @if($mainThumb) onclick="openShowcaseLightbox(document.getElementById('showcase-main-image').src)" @endif>
                        @if($mainThumb)
                            <img id="showcase-main-image" src="{{ $mainThumb }}" alt="{{ $localizedName }}" style="width: 100%; height: 100%; object-fit: cover; transition: opacity 0.2s ease;">
                            <span style="position: absolute; bottom: 12px; right: 12px; background: rgba(15,23,42,0.75); backdrop-filter: blur(6px); color: #fff; font-size: 0.72rem; font-weight: 700; padding: 0.25rem 0.65rem; border-radius: 999px;">
                                {{ $isEn ? '🔍 Click to Zoom' : '🔍 Bấm phóng to' }}
                            </span>
                        @else
                            <div style="width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #e2e8f0; gap: 0.6rem; padding: 1.5rem; text-align: center;">
                                <span style="font-size: 3.5rem;">
                                    @if($product->product_type === 'desktop_tool') 🖥️
                                    @elseif($product->product_type === 'source_code') 🧩
                                    @elseif($product->product_type === 'custom_service') 🛠️
                                    @else 🌐
                                    @endif
                                </span>
                                <span style="font-size: 0.85rem; font-weight: 700; color: #93c5fd;">{{ $localizedTypeLabel }}</span>
                            </div>
                        @endif

                        @if($product->badge_text)
                            <span style="position: absolute; top: 14px; left: 14px; background: #2563eb; color: #fff; font-size: 0.72rem; font-weight: 800; padding: 0.25rem 0.65rem; border-radius: 6px;">
                                {{ $product->badge_text }}
                            </span>
                        @endif
                    </div>

                    @if($product->demo_url || $product->video_url)
                        <div style="padding: 1rem 1.25rem; display: flex; gap: 0.75rem; flex-wrap: wrap; border-top: 1px solid var(--border-subtle);">
                            @if($product->demo_url)
                                <a href="{{ $product->demo_url }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm" style="flex: 1; text-align: center;">
                                    {{ $isEn ? '🌐 View Live Demo ↗' : '🌐 Xem Live Demo ↗' }}
                                </a>
                            @endif
                            @if($product->video_url)
                                <a href="{{ $product->video_url }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm" style="flex: 1; text-align: center;">
                                    {{ $isEn ? '▶️ Walkthrough Video ↗' : '▶️ Video Giới Thiệu ↗' }}
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Multi-Screen Demo Gallery Thumbnails --}}
                @if(count($galleryImages) > 1)
                    <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-xl); padding: 1rem; box-shadow: var(--shadow-card);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.7rem;">
                            <span style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">
                                {{ $isEn ? '🖼️ Demo Screenshots' : '🖼️ Ảnh Giao Diện Demo' }} ({{ count($galleryImages) }})
                            </span>
                            <span style="font-size: 0.72rem; color: var(--text-muted);">
                                {{ $isEn ? 'Click to preview' : 'Bấm để xem' }}
                            </span>
                        </div>
                        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.65rem;">
                            @foreach($galleryImages as $imgIdx => $imgUrl)
                                <button type="button"
                                        class="showcase-thumb-btn {{ $imgIdx === 0 ? 'active' : '' }}"
                                        onclick="selectShowcaseImage(this, '{{ $imgUrl }}')"
                                        style="padding: 0; border-radius: 10px; overflow: hidden; aspect-ratio: 16 / 10; border: 2px solid {{ $imgIdx === 0 ? '#2563eb' : 'var(--border-subtle)' }}; background: #0f172a; cursor: pointer; position: relative; transition: all 0.2s ease;">
                                    <img src="{{ $imgUrl }}" alt="{{ $localizedName }} — {{ $imgIdx + 1 }}" loading="lazy"
                                         style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Right: Info, Reference Packages & Direct CTA --}}
            <div>
                <div style="display: flex; gap: 0.45rem; flex-wrap: wrap; margin-bottom: 0.75rem;">
                    <span style="font-size: 0.78rem; font-weight: 700; color: #4338ca; background: rgba(99,102,241,0.1); padding: 0.2rem 0.6rem; border-radius: 6px;">
                        {{ $localizedTypeLabel }}
                    </span>
                    @if(!empty($product->tech_stack))
                        @foreach($product->tech_stack as $tech)
                            <span style="font-size: 0.78rem; font-weight: 600; color: #0284c7; background: rgba(2,132,199,0.1); padding: 0.2rem 0.6rem; border-radius: 6px;">
                                {{ $tech }}
                            </span>
                        @endforeach
                    @endif
                </div>

                <h1 style="font-size: 1.85rem; font-weight: 800; color: var(--text-main); line-height: 1.35; margin-bottom: 0.75rem;">
                    {{ $localizedName }}
                </h1>

                @if($localizedSummary)
                    <p style="font-size: 0.96rem; color: var(--text-sub); line-height: 1.7; margin-bottom: 1.25rem;">
                        {{ $localizedSummary }}
                    </p>
                @endif

                {{-- Reference Price --}}
                <div style="margin-bottom: 1.5rem; padding: 1.15rem 1.35rem; background: linear-gradient(135deg, rgba(16, 185, 129, 0.07) 0%, rgba(255, 255, 255, 0.96) 100%); border: 1px solid rgba(16, 185, 129, 0.28); border-radius: 14px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.35rem; flex-wrap: wrap;">
                        <span style="font-size: 0.74rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.06em;">{{ $isEn ? 'Reference Price' : 'Chi phí tham khảo' }}</span>
                        <span style="font-size: 0.74rem; font-weight: 700; color: #059669; background: rgba(16, 185, 129, 0.14); padding: 0.2rem 0.65rem; border-radius: 999px;">{{ $isEn ? '✓ Ready to Deliver' : '✓ Sẵn sàng bàn giao' }}</span>
                    </div>
                    <div id="product-current-price" style="font-size: 2.1rem; font-weight: 900; color: #059669; line-height: 1.15; letter-spacing: -0.02em;">
                        {{ $product->price_from > 0 ? $product->formatted_price_from : $contactQuoteLabel }}
                    </div>
                    @if($localizedPricingNote)
                        <div style="margin-top: 0.75rem; padding-top: 0.65rem; border-top: 1px dashed rgba(16, 185, 129, 0.24); font-size: 0.85rem; color: var(--text-sub); font-weight: 600; display: flex; align-items: center; gap: 0.45rem;">
                            <span style="color: #059669;">✓</span>
                            <span>{{ $localizedPricingNote }}</span>
                        </div>
                    @endif
                </div>

                {{-- Packages Selector --}}
                @if(!empty($localizedPackages))
                    <div style="margin-bottom: 1.5rem;">
                        <div style="font-size: 0.82rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.65rem;">
                            {{ $isEn ? 'Select Reference Package:' : 'Chọn gói tham khảo:' }}
                        </div>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 200px), 1fr)); gap: 0.75rem;">
                            @foreach($localizedPackages as $idx => $pkg)
                                @php $pkgPrice = (int) ($pkg['price'] ?? 0); @endphp
                                <div class="product-package-card {{ $idx === 0 ? 'active' : '' }}"
                                     onclick="selectShowcasePackage(this, {{ $pkgPrice }}, '{{ addslashes((string) ($pkg['name'] ?? '')) }}')"
                                     style="background: {{ $idx === 0 ? 'rgba(16,185,129,0.08)' : 'var(--bg-card)' }}; border: 2px solid {{ $idx === 0 ? '#10b981' : 'var(--border-subtle)' }}; border-radius: var(--radius-md); padding: 0.9rem 1rem; cursor: pointer; transition: all 0.2s ease;">
                                    <div style="font-size: 0.9rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.25rem;">
                                        {{ $pkg['name'] ?? '' }}
                                    </div>
                                    <div style="font-size: 1rem; font-weight: 800; color: #10b981; margin-bottom: 0.25rem;">
                                        {{ $pkgPrice > 0 ? number_format($pkgPrice, 0, ',', '.') . '₫' : $contactQuoteLabel }}
                                    </div>
                                    @if(!empty($pkg['description']))
                                        <div style="font-size: 0.78rem; color: var(--text-sub); line-height: 1.45;">
                                            {{ $pkg['description'] }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Contact CTA Buttons --}}
                <div style="display: flex; gap: 0.85rem; flex-wrap: wrap; margin-bottom: 0.75rem;">
                    <a href="{{ $product->zalo_url }}" target="_blank" rel="noopener"
                       style="flex: 1; min-width: min(100%, 190px); display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; background: #0068ff; color: #ffffff; text-decoration: none; padding: 0.85rem 1.25rem; border-radius: var(--radius-md); font-size: 0.95rem; font-weight: 800;">
                        <span>💬</span> <span>{{ $isEn ? 'Consult via Zalo' : 'Tư Vấn Qua Zalo' }} ({{ $product->zalo_contact ?: '0866655803' }})</span>
                    </a>
                    <a href="{{ $product->telegram_url }}" target="_blank" rel="noopener"
                       style="flex: 1; min-width: min(100%, 170px); display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; background: #229ed9; color: #ffffff; text-decoration: none; padding: 0.85rem 1.25rem; border-radius: var(--radius-md); font-size: 0.95rem; font-weight: 800;">
                        <span>🚀</span> <span>{{ $isEn ? 'Chat on Telegram' : 'Chat Telegram' }}</span>
                    </a>
                    <a href="#inquiry-form" class="btn btn-secondary" style="display: inline-flex; align-items: center; justify-content: center; padding: 0.85rem 1.15rem; font-weight: 700;">
                        {{ $isEn ? '📝 Send Web Inquiry' : '📝 Gửi Yêu Cầu Trên Web' }}
                    </a>
                </div>
                <div style="font-size: 0.78rem; color: var(--text-muted);">
                    {{ $isEn
                        ? '💡 No automated checkout on this website. Both parties review the demo and align on requirements before deployment.'
                        : '💡 Website không thu tiền tự động. Hai bên trao đổi chi tiết, xem demo và thống nhất trước khi triển khai.' }}
                </div>
            </div>
        </div>

        {{-- Compliance Notice --}}
        @if($product->compliance_notice)
            <div style="background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.35); border-radius: var(--radius-lg); padding: 1.25rem 1.5rem; margin-bottom: 2rem;">
                <h2 style="font-size: 1rem; font-weight: 800; color: #b45309; margin-bottom: 0.4rem;">
                    ⚖️ Lưu Ý Phạm Vi Sử Dụng Hợp Pháp &amp; Tuân Thủ Bản Quyền
                </h2>
                <p style="font-size: 0.9rem; color: var(--text-sub); line-height: 1.7; margin: 0;">
                    {{ $product->compliance_notice }}
                </p>
            </div>
        @endif

        {{-- Features + Details Grid --}}
        <div style="display: grid; grid-template-columns: 1fr; gap: 2rem; margin-bottom: 2.75rem;">
            @if(!empty($localizedFeatures))
                <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.75rem;">
                    <h2 style="font-size: 1.25rem; font-weight: 800; color: var(--text-main); margin-bottom: 1rem;">
                        {{ $isEn ? '✅ Key Features & Highlights' : '✅ Tính Năng & Điểm Nổi Bật' }}
                    </h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: 0.75rem;">
                        @foreach($localizedFeatures as $feat)
                            <div style="display: flex; gap: 0.5rem; align-items: flex-start; font-size: 0.9rem; color: var(--text-sub); line-height: 1.5;">
                                <span style="color: #10b981; font-weight: 800;">✓</span>
                                <span>{{ $feat }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($localizedDescription || $product->license_terms)
                <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2rem;">
                    <h2 style="font-size: 1.3rem; font-weight: 800; color: var(--text-main); margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-subtle);">
                        {{ $isEn ? '📖 Overview & Delivery Specifications' : '📖 Thông Tin Chi Tiết & Quy Cách Bàn Giao' }}
                    </h2>
                    @if($localizedDescription)
                        <div class="game-guide-body" style="font-size: 0.95rem; line-height: 1.8; color: var(--text-sub);">
                            {!! \Illuminate\Support\Str::markdown($localizedDescription) !!}
                        </div>
                    @endif
                    @if($product->license_terms)
                        <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px dashed var(--border-subtle); font-size: 0.88rem; color: var(--text-sub);">
                            <strong style="color: var(--text-main);">{{ $isEn ? 'License Terms:' : 'Điều khoản cấp quyền sử dụng:' }}</strong> {{ $product->license_terms }}
                        </div>
                    @endif
                </div>
            @endif
        </div>

        {{-- Consultation / Quote Request Form --}}
        <div id="inquiry-form" style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-xl); padding: 2rem; margin-bottom: 3rem; box-shadow: var(--shadow-card);">
            <h2 style="font-size: 1.35rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.4rem;">
                {{ $isEn ? '📝 Request Consultation & Quote' : '📝 Gửi Yêu Cầu Tư Vấn & Báo Giá' }}
            </h2>
            <p style="font-size: 0.88rem; color: var(--text-sub); margin-bottom: 1.5rem;">
                {{ $isEn
                    ? 'Leave your contact details and project requirements—we will reply directly with the most suitable deployment plan.'
                    : 'Để lại thông tin liên hệ và nhu cầu cụ thể, mình sẽ phản hồi trực tiếp để trao đổi giải pháp phù hợp nhất.' }}
            </p>

            <form action="{{ route('products.inquiries.store') }}" method="POST">
                @csrf
                <input type="hidden" name="showcase_product_id" value="{{ $product->id }}">
                <input type="hidden" name="product_name" value="{{ $localizedName }}">
                <input type="hidden" id="input-selected-package" name="selected_package" value="{{ $localizedPackages[0]['name'] ?? '' }}">

                {{-- Honeypot --}}
                <div style="position: absolute; left: -9999px; opacity: 0; pointer-events: none;" aria-hidden="true">
                    <input type="text" name="website_url_hp" tabindex="-1" autocomplete="off">
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.35rem;">
                            Tên của bạn <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Ví dụ: Minh Tuấn"
                               style="width: 100%; padding: 0.65rem 0.85rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); color: var(--text-main); font-size: 0.9rem;">
                    </div>

                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.35rem;">
                            Kênh nhận phản hồi <span style="color: #ef4444;">*</span>
                        </label>
                        <select name="contact_channel" required
                                style="width: 100%; padding: 0.65rem 0.85rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); color: var(--text-main); font-size: 0.9rem;">
                            @foreach($channels as $chKey => $chLabel)
                                <option value="{{ $chKey }}" {{ old('contact_channel', 'zalo') === $chKey ? 'selected' : '' }}>{{ $chLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.35rem;">
                            Số Zalo / @Telegram / Email <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="text" name="contact_value" value="{{ old('contact_value') }}" required placeholder="SĐT Zalo, @username hoặc email"
                               style="width: 100%; padding: 0.65rem 0.85rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); color: var(--text-main); font-size: 0.9rem;">
                    </div>

                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.35rem;">
                            Ngân sách dự kiến (Tùy chọn)
                        </label>
                        <input type="text" name="budget_range" value="{{ old('budget_range') }}" placeholder="Ví dụ: 1 - 3 triệu"
                               style="width: 100%; padding: 0.65rem 0.85rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); color: var(--text-main); font-size: 0.9rem;">
                    </div>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.35rem;">
                        Mô tả nhu cầu của bạn <span style="color: #ef4444;">*</span>
                    </label>
                    <textarea name="message" rows="4" required placeholder="Mô tả mục đích sử dụng, tính năng cần tùy biến hoặc câu hỏi của bạn (tối thiểu 10 ký tự)..."
                              style="width: 100%; padding: 0.75rem 0.85rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); color: var(--text-main); font-size: 0.9rem;">{{ old('message') }}</textarea>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <span style="font-size: 0.8rem; color: var(--text-muted);">
                        Bằng việc gửi yêu cầu, bạn đồng ý với <a href="{{ route('legal.privacy') }}" style="color: var(--accent-indigo);">Chính sách bảo mật</a> và <a href="{{ route('legal.terms') }}" style="color: var(--accent-indigo);">Điều khoản sử dụng</a>.
                    </span>
                    <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.75rem; font-weight: 800;">
                        📩 Gửi Yêu Cầu Tư Vấn
                    </button>
                </div>
            </form>
        </div>

        {{-- Related Products --}}
        @if(isset($relatedProducts) && $relatedProducts->isNotEmpty())
            <div>
                <h2 style="font-size: 1.35rem; font-weight: 800; color: var(--text-main); margin-bottom: 1.25rem;">
                    {{ $isEn ? '💼 Other Products & Solutions' : '💼 Sản Phẩm & Giải Pháp Khác' }}
                </h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 260px), 1fr)); gap: 1.25rem;">
                    @foreach($relatedProducts as $rel)
                        <a href="{{ route('products.show', $rel->slug) }}" style="text-decoration: none; background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1.25rem; display: block;">
                            <div style="font-size: 0.75rem; font-weight: 700; color: #2563eb; margin-bottom: 0.35rem;">{{ $rel->localizedTypeLabel() }}</div>
                            <div style="font-size: 0.95rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.4rem;">{{ $rel->localizedName() }}</div>
                            <div style="font-size: 0.9rem; font-weight: 800; color: #10b981;">{{ $rel->price_from > 0 ? $rel->formatted_price_from : $contactQuoteLabel }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>

{{-- Lightbox Modal --}}
<div id="showcase-lightbox" onclick="closeShowcaseLightbox()" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(15,23,42,0.88); backdrop-filter: blur(6px); align-items: center; justify-content: center; padding: 2rem; cursor: zoom-out;">
    <img id="showcase-lightbox-img" src="" alt="Preview" style="max-width: 92vw; max-height: 88vh; border-radius: 14px; box-shadow: 0 25px 60px rgba(0,0,0,0.5);">
</div>

<script>
function selectShowcaseImage(btn, url) {
    const mainImg = document.getElementById('showcase-main-image');
    if (mainImg) {
        mainImg.style.opacity = '0.4';
        setTimeout(() => {
            mainImg.src = url;
            mainImg.style.opacity = '1';
        }, 120);
    }
    document.querySelectorAll('.showcase-thumb-btn').forEach(el => {
        el.style.borderColor = 'var(--border-subtle)';
        el.classList.remove('active');
    });
    btn.style.borderColor = '#2563eb';
    btn.classList.add('active');
}

function openShowcaseLightbox(url) {
    const modal = document.getElementById('showcase-lightbox');
    const img = document.getElementById('showcase-lightbox-img');
    if (modal && img) {
        img.src = url;
        modal.style.display = 'flex';
    }
}

function closeShowcaseLightbox() {
    const modal = document.getElementById('showcase-lightbox');
    if (modal) {
        modal.style.display = 'none';
    }
}

function selectShowcasePackage(element, price, name) {
    document.querySelectorAll('.product-package-card').forEach(card => {
        card.style.background = 'var(--bg-card)';
        card.style.borderColor = 'var(--border-subtle)';
        card.classList.remove('active');
    });
    element.style.background = 'rgba(16,185,129,0.08)';
    element.style.borderColor = '#10b981';
    element.classList.add('active');

    const priceEl = document.getElementById('product-current-price');
    if (priceEl) {
        priceEl.textContent = price > 0 ? new Intl.NumberFormat('vi-VN').format(price) + '₫' : @json($contactQuoteLabel);
    }

    const pkgInput = document.getElementById('input-selected-package');
    if (pkgInput) {
        pkgInput.value = name;
    }
}
</script>
@endsection
