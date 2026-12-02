@extends('layouts.app')

@section('meta_title', ($deal->meta_title ?? $deal->name) . ' | TechHub Tài Khoản AI')
@section('meta_description', $deal->meta_description ?? ($deal->summary . ' Liên hệ tư vấn trực tiếp qua Zalo hoặc Telegram.'))
@section('canonical_url', route('deals.show', $deal->slug))
@section('disable_en_hreflang', '1')
@section('meta_keywords', $deal->name . ', tài khoản ai, ' . (is_array($deal->tags) ? implode(', ', $deal->tags) : '') . ', techhub')
@section('og_type', 'product')
@section('og_image', $deal->thumbnail_url ? asset($deal->thumbnail_url) : asset('images/deals/gemini-pro-5tb.png'))

@push('schemas')
@php
    $dealSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $deal->name,
        'image' => [$deal->thumbnail_url ? asset($deal->thumbnail_url) : asset('images/deals/gemini-pro-5tb.png')],
        'description' => $deal->summary ?: $deal->name,
        'sku' => 'DEAL-' . $deal->id,
        'brand' => [
            '@type' => 'Brand',
            'name' => $deal->sub_badge ?: 'TechHub',
        ],
        'offers' => [
            '@type' => 'Offer',
            'url' => route('deals.show', $deal->slug),
            'priceCurrency' => 'VND',
            'price' => (string) $deal->price,
            'priceValidUntil' => '2027-12-31',
            'availability' => $deal->stock_status === 'out_of_stock' ? 'https://schema.org/OutOfStock' : 'https://schema.org/InStock',
            'seller' => [
                '@type' => 'Organization',
                'name' => 'TechHub',
            ],
        ],
    ];
    if ($deal->rating_count > 0) {
        $dealSchema['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => (string) $deal->rating,
            'reviewCount' => (string) $deal->rating_count,
        ];
    }
    $dealBreadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Trang Chủ', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tài Khoản AI', 'item' => route('deals.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $deal->name, 'item' => route('deals.show', $deal->slug)],
        ],
    ];
@endphp
<script type="application/ld+json">@json($dealSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
<script type="application/ld+json">@json($dealBreadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
@endpush

@section('content')
<section class="deal-detail-section" style="padding: 2rem 0 4.5rem; background: var(--bg-main);">
    <div class="container">

        {{-- Back Link --}}
        <div style="margin-bottom: 1.5rem;">
            <a href="{{ route('deals.index') }}" style="display: inline-flex; align-items: center; gap: 0.4rem; color: var(--text-sub); text-decoration: none; font-size: 0.9rem; font-weight: 600; transition: color 0.2s;"
               onmouseover="this.style.color='var(--accent-indigo)'" onmouseout="this.style.color='var(--text-sub)'">
                <span>←</span> <span>Quay lại Cửa hàng</span>
            </a>
        </div>

        {{-- 2-Column Product Showcase (Balanced Light Card) --}}
        @php
            $defaultCommitments = [
                ['icon' => '✅', 'title' => 'Test trước, OK mới thanh toán'],
                ['icon' => '🔒', 'title' => 'Dữ liệu riêng tư'],
                ['icon' => '🛡️', 'title' => 'Bảo hành full 12 tháng'],
            ];
            $displayCommitments = (!empty($deal->commitments) && is_array($deal->commitments)) ? $deal->commitments : $defaultCommitments;

            $versionDealImg = function (?string $url): ?string {
                if (empty($url)) {
                    return null;
                }
                if (str_starts_with($url, '/') && ! str_contains($url, '?')) {
                    $localFile = public_path(ltrim($url, '/'));
                    $mtime = @filemtime($localFile);
                    if ($mtime) {
                        return $url . '?v=' . $mtime;
                    }
                }
                return $url;
            };
            $dealThumbSrc = $versionDealImg($deal->thumbnail_url);
        @endphp

        <div class="deal-hero-card">
            <div class="deal-showcase-grid">

                {{-- ── LEFT: Product Image Showcase + Commitments ── --}}
                <div class="deal-media-col">
                    <div class="deal-media-frame">
                        @if($dealThumbSrc)
                            <img id="main-deal-img" src="{{ $dealThumbSrc }}" alt="{{ $deal->name }}">
                        @else
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 5rem; background: linear-gradient(135deg, #e0e7ff, #f8fafc);">
                                🤖
                            </div>
                        @endif

                        {{-- Top Left Minimal Badge --}}
                        @if($deal->badge_text)
                            <span class="deal-badge-top">{{ $deal->badge_text }}</span>
                        @endif

                        {{-- Bottom Left Frosted Verified Badge --}}
                        <span class="deal-badge-verified">
                            <span class="deal-badge-verified-dot"></span>
                            <span>TechHub Verified</span>
                        </span>
                    </div>

                    {{-- 3 Transparent Commitments directly under the artwork for visual balance --}}
                    <div class="deal-commitments-grid">
                        @foreach(array_slice($displayCommitments, 0, 3) as $commitment)
                            <div class="deal-commitment-item">
                                <div class="deal-commitment-icon">{{ $commitment['icon'] ?? '✅' }}</div>
                                <div class="deal-commitment-title">{{ $commitment['title'] ?? '' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- ── RIGHT: Product Details & Purchase Controls ── --}}
                <div class="deal-info-col">

                    {{-- Top Block: Badges, Title, Status, Price, Variants --}}
                    <div style="display: flex; flex-direction: column; gap: 1.15rem;">

                        {{-- Category Badge & Tags Row --}}
                        <div>
                            <div class="deal-meta-tags">
                                @if($deal->sub_badge)
                                    <span class="deal-sub-badge-pill">{{ $deal->sub_badge }}</span>
                                @endif
                                @if(!empty($deal->tags))
                                    @foreach($deal->tags as $t)
                                        <span class="deal-tag-pill">{{ $t }}</span>
                                    @endforeach
                                @endif
                            </div>

                            {{-- Product Title --}}
                            <h1 class="deal-title">{{ $deal->name }}</h1>

                            {{-- Stock & Real Social Proof --}}
                            <div class="deal-status-row">
                                @if($deal->rating_count > 0)
                                    <span style="color: #f59e0b; font-weight: 700;">⭐ {{ number_format($deal->rating, 1) }}</span>
                                    <span>({{ number_format($deal->rating_count) }} đánh giá)</span>
                                    <span>•</span>
                                @endif
                                @if($deal->sold_count > 0)
                                    <span style="font-weight: 600; color: var(--accent-emerald);">{{ number_format($deal->sold_count) }} Đã xử lý</span>
                                    <span>•</span>
                                @endif
                                <span class="deal-status-pill">
                                    @if($deal->stock_status === 'out_of_stock')
                                        <span class="deal-status-dot" style="background: #ef4444;"></span>
                                        <span>Trạng thái: <strong style="color: #ef4444;">Tạm ngưng nhận</strong></span>
                                    @elseif($deal->stock_status === 'pre_order')
                                        <span class="deal-status-dot" style="background: #f59e0b;"></span>
                                        <span>Trạng thái: <strong style="color: #f59e0b;">Đặt lịch hỗ trợ</strong></span>
                                    @else
                                        <span class="deal-status-dot" style="background: var(--accent-emerald);"></span>
                                        <span>Trạng thái: <strong style="color: var(--accent-emerald);">Sẵn sàng hỗ trợ</strong></span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        {{-- Dynamic Price Display --}}
                        <div class="deal-price-box">
                            <div class="deal-price-label">Giá gói đang chọn</div>
                            <div class="deal-price-row">
                                <span id="deal-current-price" class="deal-price-current">
                                    {{ $deal->formatted_price }}
                                </span>

                                @if($deal->original_price)
                                    <span id="deal-original-price" style="font-size: 1.05rem; color: var(--text-muted); text-decoration: line-through;">
                                        {{ $deal->formatted_original_price }}
                                    </span>
                                    <span style="background: rgba(239,68,68,0.12); color: #dc2626; font-size: 0.78rem; font-weight: 800; padding: 0.2rem 0.6rem; border-radius: 999px;">
                                        TIẾT KIỆM {{ $deal->discount_percentage }}%
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Variant Selector Box (Chọn loại gói) --}}
                        @if(!empty($deal->variants) && count($deal->variants) > 0)
                            <div>
                                <div class="deal-variants-label">Chọn loại gói:</div>
                                <div class="deal-variants-grid">
                                    @foreach($deal->variants as $index => $v)
                                        <button type="button"
                                                class="deal-variant-card {{ $index === 0 ? 'active' : '' }}"
                                                aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                                                onclick="selectVariant(this, {{ $v['price'] }}, '{{ addslashes($v['name']) }}')">
                                            <div style="min-width: 0;">
                                                <div style="font-size: 0.88rem; font-weight: 700; color: var(--text-main); line-height: 1.38; margin-bottom: 0.35rem;">
                                                    {{ $v['name'] }}
                                                </div>
                                                <div style="font-size: 1.02rem; font-weight: 800; color: var(--accent-emerald);">
                                                    {{ number_format($v['price'], 0, ',', '.') }}₫
                                                </div>
                                            </div>
                                            <span class="deal-variant-radio" aria-hidden="true"></span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                    </div>

                    {{-- Bottom Block: Test-First Assurance + High-Converting CTA Buttons --}}
                    <div>
                        <div style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.3); color: #047857; border-radius: var(--radius-md); padding: 0.75rem 1rem; margin-bottom: 0.85rem; font-size: 0.86rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem; line-height: 1.45;">
                            <span>✅</span>
                            <span>Nâng cấp &amp; test trực tiếp trước — Kiểm tra OK mới thanh toán (không cần cọc trước).</span>
                        </div>

                        <div class="deal-cta-grid">
                            <a id="btn-zalo-cta" href="{{ $deal->zalo_url }}" target="_blank" rel="noopener"
                               class="deal-cta-btn deal-cta-zalo">
                                <span>💬</span> <span>Liên Hệ Tư Vấn Qua Zalo ({{ $deal->zalo_contact ?: '0866655803' }})</span>
                            </a>

                            <a id="btn-telegram-cta" href="{{ $deal->telegram_url }}" target="_blank" rel="noopener"
                               class="deal-cta-btn deal-cta-telegram">
                                <span>🚀</span> <span>Chat Telegram</span>
                            </a>
                        </div>

                        <div style="margin-top: 0.75rem; font-size: 0.8rem; color: var(--text-muted); text-align: center;">
                            💡 Bấm nút để mở Zalo / Telegram trao đổi trực tiếp về nhu cầu, phạm vi và hướng dẫn trước khi xác nhận.
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Product Description & Guides Section --}}
        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2.25rem; margin-bottom: 3.5rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-subtle);">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(99,102,241,0.1); color: var(--accent-indigo); display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                    📖
                </div>
                <h2 style="font-size: 1.35rem; font-weight: 800; color: var(--text-main); margin: 0;">
                    Thông Tin Chi Tiết &amp; Hướng Dẫn Kích Hoạt
                </h2>
            </div>

            <div class="game-guide-body" style="font-size: 0.95rem; line-height: 1.8; color: var(--text-sub);">
                @if($deal->description_markdown)
                    {!! \Illuminate\Support\Str::markdown($deal->description_markdown) !!}
                @else
                    <p>{{ $deal->summary }}</p>
                @endif
            </div>
        </div>

        {{-- Related Deals --}}
        @if(isset($relatedDeals) && $relatedDeals->isNotEmpty())
            <div>
                <h2 style="font-size: 1.4rem; font-weight: 800; color: var(--text-main); margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span>🔥</span> <span>Có Thể Bạn Cũng Quan Tâm</span>
                </h2>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 260px), 1fr)); gap: 1.5rem;">
                    @foreach($relatedDeals as $rel)
                        @php $relThumbSrc = $versionDealImg($rel->thumbnail_url ?: '/images/deals/gemini-pro-5tb.png'); @endphp
                        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1.25rem; display: flex; gap: 1rem; align-items: center; transition: all 0.2s;"
                             onmouseover="this.style.borderColor='var(--accent-indigo)';this.style.transform='translateY(-2px)'"
                             onmouseout="this.style.borderColor='var(--border-subtle)';this.style.transform='translateY(0)'">
                            <img src="{{ $relThumbSrc }}" alt="{{ $rel->name }}"
                                 style="width: 70px; height: 70px; border-radius: 12px; object-fit: cover; border: 1px solid var(--border-subtle); flex-shrink: 0;">
                            <div style="min-width: 0;">
                                <div style="font-size: 0.88rem; font-weight: 700; color: var(--text-main); line-height: 1.35; margin-bottom: 0.35rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <a href="{{ route('deals.show', $rel->slug) }}" style="color: inherit; text-decoration: none;">
                                        {{ $rel->name }}
                                    </a>
                                </div>
                                <div style="font-size: 0.95rem; font-weight: 800; color: #10b981;">
                                    {{ $rel->formatted_price }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>

<script>
let selectedVariantName = '{{ $deal->variants[0]["name"] ?? $deal->name }}';
let selectedVariantPrice = {{ $deal->variants[0]["price"] ?? $deal->price }};

function selectVariant(element, price, name) {
    // Reset all variant cards
    document.querySelectorAll('.deal-variant-card').forEach(card => {
        card.classList.remove('active');
        card.setAttribute('aria-pressed', 'false');
    });

    // Highlight selected card
    element.classList.add('active');
    element.setAttribute('aria-pressed', 'true');

    // Update dynamic price display
    const priceFormatted = new Intl.NumberFormat('vi-VN').format(price) + '₫';
    document.getElementById('deal-current-price').textContent = priceFormatted;

    selectedVariantName = name;
    selectedVariantPrice = price;

    // Update Zalo & Telegram message
    updateCtaLinks();
}

function updateCtaLinks() {
    const productName = '{{ addslashes($deal->name) }}';
    const message = encodeURIComponent(`Chào shop, tôi muốn mua gói [${selectedVariantName}] (${new Intl.NumberFormat('vi-VN').format(selectedVariantPrice)}đ) trên TechHub. Tư vấn giúp tôi với!`);

    const phone = '{{ preg_replace("/[^0-9]/", "", (string)($deal->zalo_contact ?: "0866655803")) }}';
    const zaloBtn = document.getElementById('btn-zalo-cta');
    if (zaloBtn) {
        zaloBtn.href = `https://zalo.me/${phone}`;
    }

    const teleBtn = document.getElementById('btn-telegram-cta');
    if (teleBtn) {
        teleBtn.href = '{{ $deal->telegram_url }}';
    }
}
</script>
@endsection
