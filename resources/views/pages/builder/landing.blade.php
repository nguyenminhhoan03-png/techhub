@extends('layouts.app')

@section('meta_title', 'Website Builder Miễn Phí — Tạo Landing Page Kéo Thả Chuẩn SEO | TechHub')
@section('meta_description', 'Tạo website và landing page chuyên nghiệp miễn phí với trình kéo thả trực quan, 6+ mẫu theo ngành nghề Việt Nam, kiểm tra SEO kiểu Yoast, xuất file ZIP tức thì.')
@section('meta_keywords', 'website builder miễn phí, tạo landing page kéo thả, thiết kế website miễn phí, tạo web chuẩn seo, xuất html zip, TechHub')
@section('og_type', 'website')
@section('canonical_url', route('builder.landing'))

@push('schemas')
@php
    $builderSoftwareSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => 'TechHub Website Builder',
        'applicationCategory' => 'DeveloperApplication',
        'operatingSystem' => 'Web',
        'url' => route('builder.landing'),
        'offers' => [
            '@type' => 'Offer',
            'price' => '0',
            'priceCurrency' => 'VND',
        ],
        'description' => 'Trình tạo website kéo thả chuẩn SEO với kho mẫu theo ngành, trình kiểm tra SEO từng trang và xuất mã nguồn tĩnh ZIP.',
    ];
    $builderFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => 'Tôi không biết code có tự tạo website được không?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Có. Bạn chỉ cần chọn mẫu theo ngành nghề (Bán hàng, Spa, SaaS, Bất động sản, Cafe, Khóa học), sửa chữ/ảnh trực quan và bấm Xuất bản.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Website xuất ra có chuẩn SEO Google không?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Có. Mỗi trang đều hỗ trợ chỉnh Meta Title, Meta Description, OG Image, kiểm tra thẻ H1/Alt ảnh, tự động sinh sitemap.xml, robots.txt và Schema JSON-LD.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Tôi có thể tải mã nguồn HTML/CSS về host riêng không?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Có. Tính năng Export ZIP cho phép tải toàn bộ file HTML, CSS, sitemap.xml và robots.txt về máy chỉ với 1 cú nhấp chuột.',
                ],
            ],
        ],
    ];
    $builderBreadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Trang Chủ', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Website Builder', 'item' => route('builder.landing')],
        ],
    ];
@endphp
<script type="application/ld+json">@json($builderSoftwareSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
<script type="application/ld+json">@json($builderFaqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
<script type="application/ld+json">@json($builderBreadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
@endpush

@section('content')
<section style="padding: 2.5rem 0 4.5rem;">
    <div class="container">
        <div class="breadcrumb" style="margin-bottom: 1.5rem;">
            <a href="{{ url('/') }}">{{ __('home') }}</a>
            <span>/</span>
            <span style="color: var(--text-main); font-weight: 600;">🌐 Website Builder</span>
        </div>

        {{-- Hero Banner --}}
        <div class="page-hero-banner" style="background: linear-gradient(135deg, #090d16 0%, #1e1b4b 55%, #1d4ed8 100%); border: 1px solid rgba(99,102,241,0.35); border-radius: var(--radius-xl); padding: 3rem 2.25rem; margin-bottom: 3rem; color: #fff; box-shadow: 0 20px 50px rgba(15,23,42,0.28);">
            <div style="max-width: 780px;">
                <span style="display: inline-flex; align-items: center; gap: 0.4rem; background: rgba(59,130,246,0.25); border: 1px solid rgba(147,197,253,0.45); padding: 0.35rem 0.9rem; border-radius: 999px; font-size: 0.78rem; font-weight: 700; color: #bfdbfe; margin-bottom: 1rem;">
                    <span>✨</span> <span>DRAG &amp; DROP STUDIO • CHUẨN SEO • EXPORT ZIP 1-CLICK</span>
                </span>
                <h1 style="font-size: 2.3rem; font-weight: 900; line-height: 1.22; margin-bottom: 1rem;">
                    Tạo Website &amp; Landing Page Kéo Thả Chuẩn SEO Trong Vài Phút
                </h1>
                <p style="font-size: 1.02rem; color: #cbd5e1; line-height: 1.7; margin-bottom: 1.75rem;">
                    Chọn mẫu giao diện theo ngành nghề Việt Nam, tùy biến màu sắc &amp; font chữ toàn trang với 1 click, kiểm tra SEO từng trang kiểu Yoast và tải trọn bộ mã nguồn HTML/CSS/Sitemap về host bất kỳ.
                </p>
                <div style="display: flex; gap: 0.85rem; flex-wrap: wrap;">
                    @auth
                        <a href="{{ route('builder.index') }}" class="btn btn-primary" style="font-weight: 800; padding: 0.85rem 1.65rem;">
                            🚀 Mở Dashboard Website Builder →
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary" style="font-weight: 800; padding: 0.85rem 1.65rem;">
                            ✨ Đăng Ký Tạo Web Miễn Phí →
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-secondary" style="font-weight: 700; padding: 0.85rem 1.4rem;">
                            Đăng Nhập
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        {{-- Feature Highlights --}}
        <h2 style="font-size: 1.55rem; font-weight: 800; color: var(--text-main); margin-bottom: 1.25rem;">
            ⚡ Tính Năng Nổi Bật Của TechHub Website Builder
        </h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr)); gap: 1.25rem; margin-bottom: 3rem;">
            <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.5rem;">
                <div style="font-size: 1.6rem; margin-bottom: 0.5rem;">🎨</div>
                <h3 style="font-size: 1.05rem; font-weight: 800; margin-bottom: 0.35rem;">Trình Kéo Thả &amp; Global Theme</h3>
                <p style="font-size: 0.88rem; color: var(--text-sub); line-height: 1.6; margin: 0;">Đổi bảng màu &amp; Google Fonts toàn site với 1 click, hơn 15+ section thực chiến (Navbar, Bảng giá, FAQ, Form liên hệ).</p>
            </div>
            <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.5rem;">
                <div style="font-size: 1.6rem; margin-bottom: 0.5rem;">🔍</div>
                <h3 style="font-size: 1.05rem; font-weight: 800; margin-bottom: 0.35rem;">SEO Từng Trang &amp; SERP Preview</h3>
                <p style="font-size: 0.88rem; color: var(--text-sub); line-height: 1.6; margin: 0;">Tự chỉnh Title, Meta Description, OG Image, kiểm tra H1/Alt ảnh và tự xuất sitemap.xml, robots.txt, Schema JSON-LD.</p>
            </div>
            <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.5rem;">
                <div style="font-size: 1.6rem; margin-bottom: 0.5rem;">📦</div>
                <h3 style="font-size: 1.05rem; font-weight: 800; margin-bottom: 0.35rem;">Export ZIP &amp; Rollback Phiên Bản</h3>
                <p style="font-size: 0.88rem; color: var(--text-sub); line-height: 1.6; margin: 0;">Tải toàn bộ HTML/CSS tĩnh về hosting riêng chỉ với 1 click và khôi phục lại phiên bản cũ bất kỳ lúc nào.</p>
            </div>
            <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.5rem;">
                <div style="font-size: 1.6rem; margin-bottom: 0.5rem;">📩</div>
                <h3 style="font-size: 1.05rem; font-weight: 800; margin-bottom: 0.35rem;">Thu Lead Khách Hàng &amp; Thông Báo</h3>
                <p style="font-size: 0.88rem; color: var(--text-sub); line-height: 1.6; margin: 0;">Form liên hệ trên landing page gửi dữ liệu thật về Dashboard kèm thông báo ngay khi có khách đăng ký.</p>
            </div>
        </div>

        {{-- 6 Industry Templates --}}
        <h2 style="font-size: 1.55rem; font-weight: 800; color: var(--text-main); margin-bottom: 1.25rem;">
            🧩 Kho Mẫu Giao Diện Theo Ngành Nghề
        </h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: 1.25rem; margin-bottom: 3rem;">
            @foreach($templates as $key => $tpl)
                <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.5rem; display: flex; flex-direction: column; gap: 0.5rem;">
                    <div style="font-size: 1.75rem;">{{ $tpl['icon'] }}</div>
                    <h3 style="font-size: 1.05rem; font-weight: 800; color: var(--text-main); margin: 0;">{{ $tpl['label'] }}</h3>
                    <p style="font-size: 0.86rem; color: var(--text-sub); line-height: 1.6; margin: 0;">{{ $tpl['desc'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- FAQ --}}
        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-xl); padding: 2rem;">
            <h2 style="font-size: 1.4rem; font-weight: 800; margin-bottom: 1rem;">❓ Câu Hỏi Thường Gặp</h2>
            <details style="padding: 0.85rem 0; border-bottom: 1px solid var(--border-subtle);" open>
                <summary style="font-weight: 700; cursor: pointer;">Tôi không biết code có tự tạo website được không?</summary>
                <p style="margin: 0.5rem 0 0; color: var(--text-sub); font-size: 0.9rem;">Có. Bạn chọn 1 trong 6 mẫu ngành nghề có sẵn, sửa nội dung trực tiếp trên giao diện kéo thả và xuất bản.</p>
            </details>
            <details style="padding: 0.85rem 0; border-bottom: 1px solid var(--border-subtle);">
                <summary style="font-weight: 700; cursor: pointer;">Website xuất ra có chuẩn SEO Google không?</summary>
                <p style="margin: 0.5rem 0 0; color: var(--text-sub); font-size: 0.9rem;">Có. Hỗ trợ chỉnh Meta Title, Description, OG Image riêng từng trang, kiểm tra H1/Alt ảnh và tự sinh Sitemap XML + Schema JSON-LD.</p>
            </details>
            <details style="padding: 0.85rem 0;">
                <summary style="font-weight: 700; cursor: pointer;">Có thể tải mã nguồn HTML/CSS về host riêng không?</summary>
                <p style="margin: 0.5rem 0 0; color: var(--text-sub); font-size: 0.9rem;">Có. Bấm Export ZIP để tải toàn bộ file HTML tĩnh, CSS, sitemap.xml và robots.txt về máy.</p>
            </details>
        </div>
    </div>
</section>
@endsection
