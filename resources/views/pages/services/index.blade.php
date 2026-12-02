@extends('layouts.app')

@section('meta_title', 'Thiết Kế Website, Code Tool & Hỗ Trợ Đồ Án CNTT | TechHub')
@section('meta_description', 'Nhận thiết kế website chuẩn SEO, web app Laravel/React, lập trình tool tự động hóa Python và tư vấn kỹ thuật 1-1, fix bug, xây dựng dự án mẫu đồ án CNTT.')
@section('meta_keywords', 'thiết kế website theo yêu cầu, lập trình tool python, laravel, nodejs nestjs, java spring boot, c# .net, react nextjs, flutter, wordpress, tư vấn đồ án cntt, deploy vps, techhub')
@section('og_type', 'website')
@section('og_image', asset('images/techhub-og.png'))
@section('canonical_url', route('services.index'))
@section('disable_en_hreflang', '1')

@push('schemas')
@php
    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Thiết Kế Website, Lập Trình Tool & Tư Vấn Kỹ Thuật Dự Án CNTT',
        'serviceType' => 'Software Development & IT Technical Mentoring',
        'url' => route('services.index'),
        'description' => 'Dịch vụ thiết kế website chuẩn SEO, phát triển web app Laravel/React, lập trình tool Python và tư vấn kỹ thuật, fix bug, xây dựng prototype tham khảo cho đồ án CNTT.',
        'provider' => [
            '@type' => 'Person',
            'name' => 'TechHub Independent Developer',
            'url' => url('/about'),
        ],
        'areaServed' => [
            '@type' => 'Country',
            'name' => 'Vietnam',
        ],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Dịch Vụ Lập Trình & Tư Vấn CNTT TechHub',
            'itemListElement' => [
                [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => 'Thiết Kế Website Theo Yêu Cầu (Laravel / React / SEO)',
                    ],
                    'priceCurrency' => 'VND',
                    'price' => '1000000',
                ],
                [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => 'Lập Trình Tool Desktop Python, Automation & REST API',
                    ],
                    'priceCurrency' => 'VND',
                    'price' => '800000',
                ],
                [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => 'Tư Vấn Kỹ Thuật 1-1, Fix Bug & Dự Án Mẫu Đồ Án CNTT',
                    ],
                    'priceCurrency' => 'VND',
                    'price' => '500000',
                ],
            ],
        ],
    ];
    $serviceFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'url' => route('services.index'),
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => 'Thời gian hoàn thành một website hoặc tool mất bao lâu?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Các landing page hoặc tool nhỏ thường hoàn thành trong 2–5 ngày. Hệ thống web app nhiều nghiệp vụ hoặc cần tích hợp API phức tạp thường từ 1–3 tuần tùy phạm vi đã thống nhất.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Quy trình thanh toán và nghiệm thu như thế nào?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sau khi chốt danh sách tính năng và chi phí, hai bên làm việc theo từng mốc (milestone): xem demo chạy thực tế trước khi thanh toán phần còn lại và bàn giao toàn bộ source code.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Gói hỗ trợ đồ án CNTT có giải thích code và deploy VPS không?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Có. Khi chọn gói Mentor 1-1 / Prototype tham khảo, bạn sẽ được giải thích rõ kiến trúc, luồng API/CSDL và hướng dẫn deploy chạy live trên VPS để chủ động làm chủ hệ thống.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Sau khi bàn giao có được bảo hành kỹ thuật không?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Có. Mọi lỗi kỹ thuật phát sinh từ mã nguồn gốc đã bàn giao đều được hỗ trợ khắc phục miễn phí theo Chính sách Bàn giao & Hỗ trợ.',
                ],
            ],
        ],
    ];
    $serviceBreadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Trang Chủ', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Website & Tool', 'item' => route('products.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'Thiết Kế & Tư Vấn CNTT', 'item' => route('services.index')],
        ],
    ];
@endphp
<script type="application/ld+json">@json($serviceSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
<script type="application/ld+json">@json($serviceFaqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
<script type="application/ld+json">@json($serviceBreadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
@endpush

@section('content')
<section style="padding: 2.5rem 0 4.5rem;">
    <div class="container">

        {{-- Breadcrumb --}}
        <div class="breadcrumb" style="margin-bottom: 1.5rem;">
            <a href="{{ url('/') }}">{{ __('home') }}</a>
            <span>/</span>
            <a href="{{ route('products.index') }}">Website &amp; Tool</a>
            <span>/</span>
            <span style="color: var(--text-main); font-weight: 600;">🛠️ Thiết Kế Web, Tool &amp; Tư Vấn CNTT</span>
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

        {{-- Hero Banner --}}
        <div class="page-hero-banner" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 52%, #0f766e 100%); border: 1px solid rgba(45,212,191,0.35); border-radius: var(--radius-xl); padding: 2.5rem 2rem; margin-bottom: 2.5rem; position: relative; overflow: hidden; box-shadow: 0 20px 45px rgba(15,23,42,0.25);">
            <div style="position: relative; z-index: 2; max-width: 860px;">
                <div style="display: inline-flex; align-items: center; gap: 0.45rem; background: rgba(20,184,166,0.2); border: 1px solid rgba(94,234,212,0.4); padding: 0.35rem 0.85rem; border-radius: 999px; font-size: 0.78rem; font-weight: 700; color: #99f6e4; margin-bottom: 1rem;">
                    <span>🛠️</span> <span>INDEPENDENT DEVELOPER — PHÁT TRIỂN PHẦN MỀM &amp; MENTOR KỸ THUẬT 1-1</span>
                </div>

                <h1 style="font-size: 2.15rem; font-weight: 900; color: #ffffff; line-height: 1.25; margin-bottom: 0.85rem;">
                    Nhận Thiết Kế Website, Lập Trình Tool &amp; Tư Vấn Dự Án CNTT
                </h1>

                <p style="color: #cbd5e1; font-size: 1rem; line-height: 1.7; margin-bottom: 1.25rem;">
                    Đồng hành cùng cá nhân kinh doanh, doanh nghiệp nhỏ và sinh viên CNTT từ khâu phân tích kiến trúc, lập trình website/ứng dụng sạch sẽ đến sửa lỗi (debug), giải thích code 1-1 và triển khai thực tế lên VPS.
                </p>

                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
                    @foreach(['Laravel / PHP', 'Node.js / NestJS', 'Python / FastAPI / AI', 'Java / Spring Boot', 'C# / .NET', 'React / Next.js / Vue', 'Flutter / React Native', 'WordPress', 'MySQL / PostgreSQL / MongoDB', 'Docker / VPS'] as $stack)
                        <span style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.18); color: #f8fafc; font-size: 0.76rem; font-weight: 700; padding: 0.25rem 0.65rem; border-radius: 6px;">
                            {{ $stack }}
                        </span>
                    @endforeach
                </div>

                <div style="display: flex; gap: 0.85rem; flex-wrap: wrap; align-items: center;">
                    <a href="#service-inquiry-form"
                       style="display: inline-flex; align-items: center; gap: 0.45rem; background: #10b981; color: #ffffff; text-decoration: none; padding: 0.6rem 1.2rem; border-radius: 999px; font-size: 0.9rem; font-weight: 800;">
                        <span>📝</span> <span>Gửi Yêu Cầu Báo Giá</span>
                    </a>
                    <a href="https://zalo.me/0866655803" target="_blank" rel="noopener"
                       style="display: inline-flex; align-items: center; gap: 0.45rem; background: #0068ff; color: #ffffff; text-decoration: none; padding: 0.6rem 1.2rem; border-radius: 999px; font-size: 0.9rem; font-weight: 700;">
                        <span>💬</span> <span>Zalo Tư Vấn: 0866655803</span>
                    </a>
                    <a href="https://t.me/hoannm" target="_blank" rel="noopener"
                       style="display: inline-flex; align-items: center; gap: 0.45rem; background: #229ed9; color: #ffffff; text-decoration: none; padding: 0.6rem 1.2rem; border-radius: 999px; font-size: 0.9rem; font-weight: 700;">
                        <span>🚀</span> <span>Telegram: @hoannm</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- 3 Core Service Pillars --}}
        <div style="margin-bottom: 3rem;">
            <div style="margin-bottom: 1.5rem;">
                <h2 style="font-size: 1.55rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.35rem;">
                    3 Nhóm Dịch Vụ Trọng Tâm
                </h2>
                <p style="font-size: 0.92rem; color: var(--text-sub); margin: 0;">
                    Chọn nhanh nhóm nhu cầu bên dưới để điền sẵn biểu mẫu trao đổi chi tiết.
                </p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: 1.5rem;">
                {{-- Pillar 1 --}}
                <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.65rem; display: flex; flex-direction: column; box-shadow: var(--shadow-card);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem;">
                        <span style="font-size: 2rem;">🌐</span>
                        <span style="font-size: 0.72rem; font-weight: 800; color: #2563eb; background: rgba(37,99,235,0.1); padding: 0.25rem 0.65rem; border-radius: 999px;">WEB &amp; APP</span>
                    </div>
                    <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.5rem;">
                        Thiết Kế Website Theo Yêu Cầu
                    </h3>
                    <p style="font-size: 0.88rem; color: var(--text-sub); line-height: 1.65; margin-bottom: 1rem;">
                        Landing page, website doanh nghiệp, web bán hàng và Web App Fullstack với Laravel, Node.js/NestJS, Java Spring Boot, C# .NET, React/Next.js, Vue hoặc WordPress.
                    </p>
                    <ul style="margin: 0 0 1.25rem; padding-left: 1.15rem; font-size: 0.84rem; color: var(--text-sub); line-height: 1.7;">
                        <li>Giao diện chuẩn mobile, tối ưu tốc độ tải trang</li>
                        <li>Quản trị Admin rõ ràng, cấu trúc CSDL sạch</li>
                        <li>Hỗ trợ cấu hình tên miền, SSL và VPS trọn gói</li>
                    </ul>
                    <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid var(--border-subtle); display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;">
                        <div>
                            <span style="font-size: 0.72rem; color: var(--text-muted); display: block;">Tham khảo từ</span>
                            <span style="font-size: 1.1rem; font-weight: 900; color: #10b981;">1.000.000₫</span>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm"
                                onclick="selectServiceOption('Thiết Kế Website Theo Yêu Cầu', 'Landing Page / Web Giới Thiệu Chuẩn SEO')"
                                style="font-weight: 700;">
                            Chọn Tư Vấn →
                        </button>
                    </div>
                </div>

                {{-- Pillar 2 --}}
                <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.65rem; display: flex; flex-direction: column; box-shadow: var(--shadow-card);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem;">
                        <span style="font-size: 2rem;">⚙️</span>
                        <span style="font-size: 0.72rem; font-weight: 800; color: #0f766e; background: rgba(15,118,110,0.1); padding: 0.25rem 0.65rem; border-radius: 999px;">TOOL &amp; API</span>
                    </div>
                    <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.5rem;">
                        Lập Trình Tool, Automation &amp; REST API
                    </h3>
                    <p style="font-size: 0.88rem; color: var(--text-sub); line-height: 1.65; margin-bottom: 1rem;">
                        Phát triển phần mềm desktop Python/C#, backend FastAPI/Node.js, xử lý dữ liệu/FFmpeg, tích hợp AI và kết nối REST API chính thức phục vụ vận hành hợp pháp.
                    </p>
                    <ul style="margin: 0 0 1.25rem; padding-left: 1.15rem; font-size: 0.84rem; color: var(--text-sub); line-height: 1.7;">
                        <li>Tool desktop giao diện dễ dùng trên Windows</li>
                        <li>Tích hợp API chính thức (OpenAI, Gemini, Shopee...)</li>
                        <li>Ghi log rõ ràng, kèm tài liệu hướng dẫn sử dụng</li>
                    </ul>
                    <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid var(--border-subtle); display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;">
                        <div>
                            <span style="font-size: 0.72rem; color: var(--text-muted); display: block;">Tham khảo từ</span>
                            <span style="font-size: 1.1rem; font-weight: 900; color: #10b981;">800.000₫</span>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm"
                                onclick="selectServiceOption('Lập Trình Tool, Automation & REST API', 'Lập Trình Tool Desktop / Automation / REST API')"
                                style="font-weight: 700;">
                            Chọn Tư Vấn →
                        </button>
                    </div>
                </div>

                {{-- Pillar 3 --}}
                <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.65rem; display: flex; flex-direction: column; box-shadow: var(--shadow-card);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem;">
                        <span style="font-size: 2rem;">🎓</span>
                        <span style="font-size: 0.72rem; font-weight: 800; color: #7c3aed; background: rgba(124,58,237,0.1); padding: 0.25rem 0.65rem; border-radius: 999px;">MENTOR 1-1</span>
                    </div>
                    <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.5rem;">
                        Tư Vấn Kỹ Thuật &amp; Dự Án Mẫu Đồ Án CNTT
                    </h3>
                    <p style="font-size: 0.88rem; color: var(--text-sub); line-height: 1.65; margin-bottom: 1rem;">
                        Hỗ trợ kỹ thuật 1-1 cho đồ án Web, App Mobile (Flutter/React Native) &amp; Backend (Laravel, Node.js, Java, .NET, Python): sửa bug, thiết kế MySQL/PostgreSQL/MongoDB và giải thích code.
                    </p>
                    <ul style="margin: 0 0 1.25rem; padding-left: 1.15rem; font-size: 0.84rem; color: var(--text-sub); line-height: 1.7;">
                        <li>Review kiến trúc, chuẩn hóa ERD và REST API</li>
                        <li>Walkthrough 1-1 giúp bạn tự nắm vững luồng code</li>
                        <li>Hỗ trợ đóng gói Docker &amp; deploy demo lên VPS</li>
                    </ul>
                    <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid var(--border-subtle); display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;">
                        <div>
                            <span style="font-size: 0.72rem; color: var(--text-muted); display: block;">Tham khảo từ</span>
                            <span style="font-size: 1.1rem; font-weight: 900; color: #10b981;">500.000₫</span>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm"
                                onclick="selectServiceOption('Tư Vấn Kỹ Thuật & Dự Án Mẫu Đồ Án CNTT (1-1)', 'Gói Xây Dựng Dự Án Mẫu / Prototype Tham Khảo + Giải Thích Code 1-1')"
                                style="font-weight: 700;">
                            Chọn Tư Vấn →
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Dynamic Catalog Items for Custom Services --}}
        @if(isset($customServices) && $customServices->isNotEmpty())
            <div style="margin-bottom: 3rem;">
                <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.35rem;">
                    <div>
                        <h2 style="font-size: 1.5rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.3rem;">
                            Gói Dịch Vụ &amp; Bảng Giá Tham Khảo Chi Tiết
                        </h2>
                        <p style="font-size: 0.9rem; color: var(--text-sub); margin: 0;">
                            Xem chi tiết từng hạng mục bàn giao, công nghệ áp dụng và phạm vi hỗ trợ kỹ thuật.
                        </p>
                    </div>
                    <a href="{{ route('products.index', ['type' => 'custom_service']) }}" class="btn btn-secondary btn-sm">
                        Xem Trên Showcase →
                    </a>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 340px), 1fr)); gap: 1.5rem;">
                    @foreach($customServices as $service)
                        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.6rem; display: flex; flex-direction: column; box-shadow: var(--shadow-card);">
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;">
                                <span style="font-size: 0.74rem; font-weight: 800; color: #4338ca; background: rgba(99,102,241,0.1); padding: 0.22rem 0.65rem; border-radius: 6px;">
                                    {{ $service->type_label }}
                                </span>
                                @if($service->badge_text)
                                    <span style="font-size: 0.7rem; font-weight: 800; color: #ffffff; background: #0f766e; padding: 0.2rem 0.6rem; border-radius: 6px;">
                                        {{ $service->badge_text }}
                                    </span>
                                @endif
                            </div>

                            <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--text-main); line-height: 1.4; margin-bottom: 0.55rem;">
                                <a href="{{ route('products.show', $service->slug) }}" style="color: inherit; text-decoration: none;">
                                    {{ $service->name }}
                                </a>
                            </h3>

                            @if($service->summary)
                                <p style="font-size: 0.87rem; color: var(--text-sub); line-height: 1.65; margin-bottom: 1rem;">
                                    {{ $service->summary }}
                                </p>
                            @endif

                            @if(!empty($service->tech_stack))
                                <div style="display: flex; gap: 0.35rem; flex-wrap: wrap; margin-bottom: 1rem;">
                                    @foreach($service->tech_stack as $tech)
                                        <span style="font-size: 0.72rem; color: #2563eb; background: rgba(37,99,235,0.08); border: 1px solid rgba(37,99,235,0.2); padding: 0.14rem 0.48rem; border-radius: 4px; font-weight: 600;">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            @if(!empty($service->packages) && is_array($service->packages))
                                <div style="display: flex; flex-direction: column; gap: 0.45rem; margin-bottom: 1.25rem;">
                                    @foreach(array_slice($service->packages, 0, 3) as $pkg)
                                        @php $pkgPrice = (int) ($pkg['price'] ?? 0); @endphp
                                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); padding: 0.55rem 0.75rem; font-size: 0.82rem;">
                                            <span style="font-weight: 600; color: var(--text-main);">{{ $pkg['name'] ?? '' }}</span>
                                            <span style="font-weight: 800; color: #10b981; white-space: nowrap;">
                                                {{ $pkgPrice > 0 ? number_format($pkgPrice, 0, ',', '.') . '₫' : 'Liên hệ' }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div style="margin-top: auto; padding-top: 0.9rem; border-top: 1px solid var(--border-subtle); display: flex; justify-content: space-between; align-items: center; gap: 0.75rem;">
                                <div>
                                    <span style="font-size: 0.72rem; color: var(--text-muted); display: block;">Tham khảo từ</span>
                                    <span style="font-size: 1.15rem; font-weight: 900; color: #10b981;">{{ $service->formatted_price_from }}</span>
                                </div>
                                <a href="{{ route('products.show', $service->slug) }}" class="btn btn-primary btn-sm" style="font-weight: 700;">
                                    Xem Chi Tiết →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Transparent 4-Step Workflow --}}
        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2rem; margin-bottom: 2.25rem; box-shadow: var(--shadow-card);">
            <h2 style="font-size: 1.3rem; font-weight: 800; color: var(--text-main); margin-bottom: 1.25rem;">
                📋 Quy Trình Làm Việc 4 Bước Minh Bạch
            </h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap: 1.35rem;">
                <div>
                    <div style="font-size: 1.35rem; margin-bottom: 0.35rem;">1️⃣</div>
                    <h3 style="font-size: 0.98rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.25rem;">Trao Đổi Yêu Cầu</h3>
                    <p style="font-size: 0.84rem; color: var(--text-sub); line-height: 1.6; margin: 0;">Gửi mô tả bài toán, công nghệ mong muốn và deadline qua form hoặc Zalo/Telegram.</p>
                </div>
                <div>
                    <div style="font-size: 1.35rem; margin-bottom: 0.35rem;">2️⃣</div>
                    <h3 style="font-size: 0.98rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.25rem;">Chốt Phạm Vi &amp; Báo Giá</h3>
                    <p style="font-size: 0.84rem; color: var(--text-sub); line-height: 1.6; margin: 0;">Thống nhất danh sách tính năng, các mốc bàn giao, chi phí và thời gian hoàn thành.</p>
                </div>
                <div>
                    <div style="font-size: 1.35rem; margin-bottom: 0.35rem;">3️⃣</div>
                    <h3 style="font-size: 0.98rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.25rem;">Phát Triển &amp; Demo Tiến Độ</h3>
                    <p style="font-size: 0.84rem; color: var(--text-sub); line-height: 1.6; margin: 0;">Triển khai từng phần, gửi video hoặc link demo thực tế để bạn kiểm tra và góp ý kịp thời.</p>
                </div>
                <div>
                    <div style="font-size: 1.35rem; margin-bottom: 0.35rem;">4️⃣</div>
                    <h3 style="font-size: 0.98rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.25rem;">Bàn Giao &amp; Walkthrough 1-1</h3>
                    <p style="font-size: 0.84rem; color: var(--text-sub); line-height: 1.6; margin: 0;">Bàn giao mã nguồn sạch, deploy lên VPS, giải thích luồng hoạt động và hỗ trợ kỹ thuật sau bàn giao.</p>
                </div>
            </div>
        </div>

        {{-- Legal & Academic Compliance Notice --}}
        <div style="background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.38); border-radius: var(--radius-lg); padding: 1.4rem 1.6rem; margin-bottom: 2.75rem;">
            <h2 style="font-size: 1.05rem; font-weight: 800; color: #b45309; margin-bottom: 0.55rem;">
                ⚖️ Phạm Vi Nhận Dự Án &amp; Cam Kết Tuân Thủ Pháp Luật
            </h2>
            <ul style="margin: 0; padding-left: 1.25rem; font-size: 0.9rem; color: var(--text-sub); line-height: 1.75;">
                <li><strong>Chỉ phát triển phần mềm hợp pháp:</strong> Không nhận thiết kế hoặc lập trình website cờ bạc, cá độ, lừa đảo (phishing), giả mạo thương hiệu/tổ chức, phát tán mã độc hoặc thu thập dữ liệu trái phép.</li>
                <li><strong>Hỗ trợ đồ án CNTT theo hình thức Mentor 1-1 &amp; Prototype tham khảo:</strong> Chỉ cung cấp dịch vụ tư vấn kiến trúc, sửa bug, thiết kế CSDL, xây dựng dự án mẫu tham khảo và hướng dẫn giải thích source code để người học tự nắm vững kiến thức; không nhận làm giả giấy tờ, chữ ký, con dấu hay thực hiện hành vi gian lận thi cử trái quy chế giáo dục.</li>
                <li><strong>Giao dịch minh bạch:</strong> Website không thu tiền tự động. Mọi điều khoản về phạm vi tính năng, tiến độ và bàn giao được hai bên trao đổi rõ ràng trước khi thực hiện.</li>
            </ul>
        </div>

        {{-- Consultation / Quote Request Form --}}
        <div id="service-inquiry-form" style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-xl); padding: 2rem; margin-bottom: 3rem; box-shadow: var(--shadow-card);">
            <h2 style="font-size: 1.4rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.4rem;">
                📝 Gửi Yêu Cầu Thiết Kế &amp; Tư Vấn Kỹ Thuật
            </h2>
            <p style="font-size: 0.9rem; color: var(--text-sub); margin-bottom: 1.5rem;">
                Mô tả yêu cầu dự án hoặc vấn đề kỹ thuật bạn đang gặp phải, mình sẽ phản hồi trực tiếp để tư vấn giải pháp và báo giá cụ thể.
            </p>

            <form action="{{ route('products.inquiries.store') }}" method="POST">
                @csrf
                <input type="hidden" name="showcase_product_id" value="">

                {{-- Honeypot --}}
                <div style="position: absolute; left: -9999px; opacity: 0; pointer-events: none;" aria-hidden="true">
                    <input type="text" name="website_url_hp" tabindex="-1" autocomplete="off">
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.35rem;">
                            Nhóm dịch vụ quan tâm <span style="color: #ef4444;">*</span>
                        </label>
                        <select id="service-product-name" name="product_name" required
                                style="width: 100%; padding: 0.65rem 0.85rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); color: var(--text-main); font-size: 0.9rem;">
                            <option value="Thiết Kế Website Theo Yêu Cầu" {{ old('product_name') === 'Thiết Kế Website Theo Yêu Cầu' ? 'selected' : '' }}>🌐 Thiết Kế Website Theo Yêu Cầu</option>
                            <option value="Lập Trình Tool, Automation & REST API" {{ old('product_name') === 'Lập Trình Tool, Automation & REST API' ? 'selected' : '' }}>⚙️ Lập Trình Tool, Automation &amp; REST API</option>
                            <option value="Tư Vấn Kỹ Thuật & Dự Án Mẫu Đồ Án CNTT (1-1)" {{ old('product_name') === 'Tư Vấn Kỹ Thuật & Dự Án Mẫu Đồ Án CNTT (1-1)' ? 'selected' : '' }}>🎓 Tư Vấn Kỹ Thuật &amp; Dự Án Mẫu Đồ Án CNTT (1-1)</option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.35rem;">
                            Hạng mục / Gói dự kiến
                        </label>
                        <input type="text" id="service-selected-package" name="selected_package"
                               value="{{ old('selected_package', 'Trao đổi phạm vi chi tiết') }}"
                               placeholder="Ví dụ: Landing Page / Fix Bug 1-1 / Web Bán Hàng"
                               style="width: 100%; padding: 0.65rem 0.85rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); color: var(--text-main); font-size: 0.9rem;">
                    </div>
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
                        Mô tả yêu cầu, công nghệ &amp; thời gian dự kiến <span style="color: #ef4444;">*</span>
                    </label>
                    <textarea name="message" rows="4" required placeholder="Mô tả các chức năng cần có, tech stack (Laravel, Node.js, Java, .NET, Python, React/Next.js, Flutter...), tình trạng code hiện tại (nếu cần debug) hoặc deadline mong muốn (tối thiểu 10 ký tự)..."
                              style="width: 100%; padding: 0.75rem 0.85rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); color: var(--text-main); font-size: 0.9rem;">{{ old('message') }}</textarea>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <span style="font-size: 0.8rem; color: var(--text-muted);">
                        Bằng việc gửi yêu cầu, bạn đồng ý với <a href="{{ route('legal.privacy') }}" style="color: var(--accent-indigo);">Chính sách bảo mật</a> và <a href="{{ route('legal.terms') }}" style="color: var(--accent-indigo);">Điều khoản sử dụng</a>.
                    </span>
                    <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.75rem; font-weight: 800;">
                        📩 Gửi Yêu Cầu Báo Giá
                    </button>
                </div>
            </form>
        </div>

        {{-- FAQ Section --}}
        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-xl); padding: 2rem; box-shadow: var(--shadow-card);">
            <h2 style="font-size: 1.35rem; font-weight: 800; color: var(--text-main); margin-bottom: 1.25rem;">
                ❓ Câu Hỏi Thường Gặp
            </h2>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 360px), 1fr)); gap: 1.25rem;">
                <div style="background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1.15rem;">
                    <h3 style="font-size: 0.98rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.4rem;">
                        1. Thời gian hoàn thành một website hoặc tool mất bao lâu?
                    </h3>
                    <p style="font-size: 0.86rem; color: var(--text-sub); line-height: 1.6; margin: 0;">
                        Các landing page hoặc tool nhỏ thường hoàn thành trong 2–5 ngày. Hệ thống web app nhiều nghiệp vụ hoặc cần tích hợp API phức tạp thường từ 1–3 tuần tùy phạm vi đã thống nhất.
                    </p>
                </div>

                <div style="background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1.15rem;">
                    <h3 style="font-size: 0.98rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.4rem;">
                        2. Quy trình thanh toán và nghiệm thu như thế nào?
                    </h3>
                    <p style="font-size: 0.86rem; color: var(--text-sub); line-height: 1.6; margin: 0;">
                        Sau khi chốt danh sách tính năng và chi phí, hai bên làm việc theo từng mốc (milestone): xem demo chạy thực tế trước khi thanh toán phần còn lại và bàn giao toàn bộ source code.
                    </p>
                </div>

                <div style="background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1.15rem;">
                    <h3 style="font-size: 0.98rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.4rem;">
                        3. Gói hỗ trợ đồ án CNTT có giải thích code và deploy VPS không?
                    </h3>
                    <p style="font-size: 0.86rem; color: var(--text-sub); line-height: 1.6; margin: 0;">
                        Có. Khi chọn gói Mentor 1-1 / Prototype tham khảo, bạn sẽ được giải thích rõ kiến trúc, luồng API/CSDL và hướng dẫn deploy chạy live trên VPS để chủ động làm chủ hệ thống.
                    </p>
                </div>

                <div style="background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1.15rem;">
                    <h3 style="font-size: 0.98rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.4rem;">
                        4. Sau khi bàn giao có được bảo hành kỹ thuật không?
                    </h3>
                    <p style="font-size: 0.86rem; color: var(--text-sub); line-height: 1.6; margin: 0;">
                        Có. Mọi lỗi kỹ thuật phát sinh từ mã nguồn gốc đã bàn giao đều được hỗ trợ khắc phục miễn phí theo <a href="{{ route('legal.warranty') }}" style="color: var(--accent-indigo); font-weight: 700;">Chính sách Bàn giao &amp; Hỗ trợ</a>.
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
function selectServiceOption(serviceTitle, defaultPackage) {
    const selectEl = document.getElementById('service-product-name');
    const pkgEl = document.getElementById('service-selected-package');
    const formEl = document.getElementById('service-inquiry-form');

    if (selectEl) {
        selectEl.value = serviceTitle;
    }
    if (pkgEl && defaultPackage) {
        pkgEl.value = defaultPackage;
    }
    if (formEl) {
        formEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}
</script>
@endsection
