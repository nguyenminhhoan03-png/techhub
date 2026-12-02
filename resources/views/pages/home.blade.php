@php
    use Application\Setting\Services\SettingService;

    $isEn = app()->getLocale() === 'en';
    $heroTitle = $isEn
        ? SettingService::get('hero_title_en', __('hero_title_1'))
        : SettingService::get('hero_title', __('hero_title_1'));
    $heroSubtitle = $isEn
        ? SettingService::get('hero_subtitle_en', __('hero_subtitle'))
        : SettingService::get('hero_subtitle', __('hero_subtitle'));
    $totalToolsCount = $categories->sum('tools_count') ?: $tools->count();
@endphp
@extends('layouts.app')

@section('meta_title', $isEn ? 'Web Design, Custom Tools & Free Dev Utilities | TechHub' : 'Mua Bán & Thiết Kế Website, Code Tool, Đồ Án CNTT | TechHub')
@section('meta_description', $isEn ? 'Custom SEO web design, Python automation tools, IT project mentoring and 37+ free online developer, calculator & SEO utilities at TechHub.' : 'Nhận thiết kế website chuẩn SEO, lập trình tool Python/API, tư vấn hỗ trợ đồ án CNTT 1-1 cùng kho 37+ công cụ lập trình online miễn phí tại TechHub.')
@section('canonical_url', app()->getLocale() === 'en' ? url('/') . '?lang=en' : url('/'))
@section('meta_keywords', __('tools.common.home_meta_keywords'))
@section('og_image', asset('images/techhub-og.png'))

@push('schema')
{{-- Organization Schema (E-E-A-T signal) --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "TechHub",
  "url": "{{ url('/') }}",
  "logo": {
    "@type": "ImageObject",
    "url": "{{ url('/images/logo.png') }}"
  },
  "description": "{{ $heroSubtitle }}",
  "sameAs": []
}
</script>
{{-- WebPage Schema --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "{{ $heroTitle }} — TechHub",
  "description": "{{ $heroSubtitle }}",
  "url": "{{ url('/') }}",
  "inLanguage": "{{ app()->getLocale() === 'en' ? 'en-US' : 'vi-VN' }}",
  "isPartOf": { "@type": "WebSite", "name": "TechHub", "url": "{{ url('/') }}" }
}
</script>
{{-- FAQPage Schema --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "url": "{{ url('/') }}",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "{{ __('faq_q1') }}",
      "acceptedAnswer": { "@type": "Answer", "text": "{{ __('faq_a1') }}" }
    },
    {
      "@type": "Question",
      "name": "{{ __('faq_q2') }}",
      "acceptedAnswer": { "@type": "Answer", "text": "{{ __('faq_a2') }}" }
    },
    {
      "@type": "Question",
      "name": "{{ __('faq_q3') }}",
      "acceptedAnswer": { "@type": "Answer", "text": "{{ __('faq_a3') }}" }
    }
  ]
}
</script>
@endpush

@section('content')

{{-- Hero Section --}}
<section class="hero">
    {{-- Full High-Tech Background Mesh, Geometric Grid & Ambient Glow Orbs --}}
    <div class="hero-bg-mesh" aria-hidden="true">
        <div class="hero-grid-pattern"></div>
        <div class="hero-radial-glow"></div>
        <div class="hero-mesh-orb hero-mesh-orb-1"></div>
        <div class="hero-mesh-orb hero-mesh-orb-2"></div>
        <div class="hero-mesh-orb hero-mesh-orb-3"></div>
    </div>

    <div class="container" style="position: relative; z-index: 2;">
        
        {{-- Animated Badge --}}
        <div class="hero-pill">
            <span>{{ __('hero_badge') }}</span>
        </div>

        {{-- Main Headline --}}
        <h1 class="hero-title">
            {{ $heroTitle }} <br>
            <span class="gradient-text">{{ __('hero_title_2') }}</span>
        </h1>

        {{-- Subtitle --}}
        <p class="hero-subtitle">
            {{ $heroSubtitle }}
        </p>

        {{-- Search Box with Live Filter --}}
        <div class="hero-search-wrap">
            <span class="hero-search-icon" style="display: inline-flex; align-items: center; justify-content: center;"><x-heroicon-o-magnifying-glass style="width: 1.2em; height: 1.2em;" /></span>
            <input type="text" 
                   id="global-search-input" 
                   class="hero-search-input" 
                   placeholder="{{ __('search_placeholder') }}" 
                   autocomplete="off">
            <span class="hero-search-badge">Ctrl + K</span>
        </div>

        {{-- Stats Grid --}}
        <div class="stats-grid">
            <div class="stat-box">
                <span class="stat-number gradient-text">{{ $totalToolsCount }}+</span>
                <span class="stat-label">{{ __('all_tools') }}</span>
            </div>
            <div class="stat-box">
                <span class="stat-number" style="color: var(--accent-emerald);">&lt; 5ms</span>
                <span class="stat-label">{{ __('execution_time') }}</span>
            </div>
            <div class="stat-box">
                <span class="stat-number" style="color: var(--accent-cyan);">100%</span>
                <span class="stat-label">Zero Retention</span>
            </div>
            <div class="stat-box">
                <span class="stat-number" style="color: var(--accent-violet);">REST API</span>
                <span class="stat-label">Ready</span>
            </div>
        </div>

    </div>
</section>

{{-- Category Segment Filter Bar with Swiper Carousel --}}
<section class="categories-bar">
    <div class="container" style="position: relative; display: flex; align-items: center; gap: 0.65rem;">
        
        {{-- Swiper Prev Button --}}
        <button type="button" class="swiper-cat-btn swiper-cat-prev" aria-label="Previous categories">
            ‹
        </button>

        {{-- Swiper Container --}}
        <div class="swiper swiper-categories">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <a href="{{ url('/tools') }}" data-filter-category="" class="cat-tab {{ !request('category') ? 'active' : '' }}">
                        <span style="display: flex; align-items: center;"><x-heroicon-s-bolt style="width: 1.2em; height: 1.2em;" /></span> <span>{{ __('all_tools') }} ({{ $totalToolsCount }})</span>
                    </a>
                </div>
                @foreach($categories as $category)
                    <div class="swiper-slide">
                        <a href="{{ url('/tools?category=' . $category->slug) }}" 
                           data-filter-category="{{ $category->slug }}"
                           class="cat-tab {{ request('category') === $category->slug ? 'active' : '' }}">
                            <span style="display: flex; align-items: center;">
                                @if($category->slug === 'developer') <x-heroicon-o-code-bracket style="width: 1.2em; height: 1.2em;" />
                                @elseif($category->slug === 'calculators') <x-heroicon-o-calculator style="width: 1.2em; height: 1.2em;" />
                                @elseif($category->slug === 'image') <x-heroicon-o-photo style="width: 1.2em; height: 1.2em;" />
                                @elseif($category->slug === 'pdf') <x-heroicon-o-document-text style="width: 1.2em; height: 1.2em;" />
                                @elseif($category->slug === 'text') <x-heroicon-o-pencil-square style="width: 1.2em; height: 1.2em;" />
                                @elseif($category->slug === 'color') <x-heroicon-o-swatch style="width: 1.2em; height: 1.2em;" />
                                @elseif($category->slug === 'ai') <x-heroicon-o-cpu-chip style="width: 1.2em; height: 1.2em;" />
                                @elseif($category->slug === 'seo') <x-heroicon-o-globe-alt style="width: 1.2em; height: 1.2em;" />
                                @else <x-heroicon-s-bolt style="width: 1.2em; height: 1.2em;" />
                                @endif
                            </span>
                            <span>{{ $category->display_name }} ({{ $category->tools_count ?? $category->tools->count() }})</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Swiper Next Button --}}
        <button type="button" class="swiper-cat-btn swiper-cat-next" aria-label="Next categories">
            ›
        </button>

    </div>
</section>

{{-- Featured Custom Web/Tool Development & IT Project Mentoring Section --}}
<section style="padding: 3.5rem 0 1.5rem;">
    <div class="container">
        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-xl); padding: 2rem; box-shadow: var(--shadow-card);">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 1.25rem; flex-wrap: wrap; margin-bottom: 1.75rem;">
                <div style="max-width: 740px;">
                    <div style="display: inline-flex; align-items: center; gap: 0.4rem; background: rgba(15,118,110,0.1); border: 1px solid rgba(20,184,166,0.3); color: #0f766e; padding: 0.28rem 0.75rem; border-radius: 999px; font-size: 0.74rem; font-weight: 800; letter-spacing: 0.04em; margin-bottom: 0.65rem;">
                        <span>🛠️</span>
                        <span>{{ $isEn ? 'INDEPENDENT DEVELOPER • CUSTOM DEVELOPMENT & MENTORING' : 'INDEPENDENT DEVELOPER • NHẬN DỰ ÁN THEO YÊU CẦU' }}</span>
                    </div>
                    <h2 style="font-size: 1.6rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.45rem;">
                        {{ $isEn ? 'Custom Website, Tool Development & IT Project Mentoring' : 'Nhận Thiết Kế Website, Lập Trình Tool & Hỗ Trợ Đồ Án CNTT' }}
                    </h2>
                    <p style="font-size: 0.94rem; color: var(--text-sub); line-height: 1.65; margin: 0;">
                        {{ $isEn
                            ? 'Fullstack SEO websites & mobile/web apps (Laravel, Node.js, Java, .NET, React/Next.js, Flutter), Python tools, and 1-1 IT project mentoring deployed cleanly on VPS.'
                            : 'Thiết kế website & web/mobile app (Laravel, Node.js, Java, .NET, React/Next.js, Flutter), lập trình tool Python/API và tư vấn hỗ trợ đồ án CNTT 1-1 chạy thực tế trên VPS.' }}
                    </p>
                </div>
                <div style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
                    <a href="{{ route('services.index') }}" class="btn btn-primary btn-sm" style="font-weight: 800;">
                        {{ $isEn ? 'View Pricing & Request Quote →' : 'Xem Bảng Giá & Gửi Yêu Cầu →' }}
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">
                        {{ $isEn ? 'Browse Showcase' : 'Xem Mẫu Sẵn Có' }}
                    </a>
                </div>
            </div>

            <div class="grid-cards" style="grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr)); gap: 1.25rem;">
                <a href="{{ route('services.index') }}#service-inquiry-form" class="tool-card" style="text-decoration: none; display: flex; flex-direction: column;">
                    <div class="card-top">
                        <div class="tool-icon-wrap tool-icon-dev" style="display: inline-flex; align-items: center; justify-content: center; font-size: 1.25rem;">🌐</div>
                        <span class="badge badge-cat-developer"><span class="badge-dot"></span>WEB &amp; APP</span>
                    </div>
                    <h3 class="card-title">{{ $isEn ? 'Custom Website Design' : 'Thiết Kế Website Theo Yêu Cầu' }}</h3>
                    <p class="card-desc">
                        {{ $isEn
                            ? 'SEO landing pages, e-commerce stores & admin dashboards built with Laravel, Node.js, Java, .NET, React/Next.js & WordPress.'
                            : 'Landing page, web bán hàng, hệ thống quản trị Laravel, Node.js, Java, .NET, Next.js/Vue & WordPress chuẩn SEO.' }}
                    </p>
                    <div class="card-footer" style="margin-top: auto;">
                        <span style="font-weight: 800; color: #10b981;">{{ $isEn ? 'From 1.000.000₫' : 'Từ 1.000.000₫' }}</span>
                        <span class="tool-card-btn">{{ $isEn ? 'Consult →' : 'Tư Vấn →' }}</span>
                    </div>
                </a>

                <a href="{{ route('services.index') }}#service-inquiry-form" class="tool-card" style="text-decoration: none; display: flex; flex-direction: column;">
                    <div class="card-top">
                        <div class="tool-icon-wrap tool-icon-seo" style="display: inline-flex; align-items: center; justify-content: center; font-size: 1.25rem;">⚙️</div>
                        <span class="badge badge-cat-seo"><span class="badge-dot"></span>TOOL &amp; API</span>
                    </div>
                    <h3 class="card-title">{{ $isEn ? 'Custom Tool & REST API' : 'Lập Trình Tool & REST API' }}</h3>
                    <p class="card-desc">
                        {{ $isEn
                            ? 'Python desktop utilities, media/FFmpeg workflows & official API integrations for lawful operations.'
                            : 'Phần mềm desktop Python, xử lý dữ liệu/FFmpeg & tích hợp API chính thức phục vụ vận hành hợp pháp.' }}
                    </p>
                    <div class="card-footer" style="margin-top: auto;">
                        <span style="font-weight: 800; color: #10b981;">{{ $isEn ? 'From 800.000₫' : 'Từ 800.000₫' }}</span>
                        <span class="tool-card-btn">{{ $isEn ? 'Consult →' : 'Tư Vấn →' }}</span>
                    </div>
                </a>

                <a href="{{ route('services.index') }}#service-inquiry-form" class="tool-card" style="text-decoration: none; display: flex; flex-direction: column;">
                    <div class="card-top">
                        <div class="tool-icon-wrap tool-icon-img" style="display: inline-flex; align-items: center; justify-content: center; font-size: 1.25rem;">🎓</div>
                        <span class="badge badge-cat-image"><span class="badge-dot"></span>MENTOR 1-1</span>
                    </div>
                    <h3 class="card-title">{{ $isEn ? 'IT Project Mentoring & Prototype' : 'Tư Vấn Kỹ Thuật & Dự Án Mẫu Đồ Án CNTT' }}</h3>
                    <p class="card-desc">
                        {{ $isEn
                            ? '1-1 debugging, ERD design (MySQL/PostgreSQL/MongoDB), Web & Flutter prototypes & code walkthroughs.'
                            : 'Hỗ trợ 1-1 Web & Mobile (Flutter): sửa bug, thiết kế MySQL/PostgreSQL/MongoDB, dựng prototype & giải thích code.' }}
                    </p>
                    <div class="card-footer" style="margin-top: auto;">
                        <span style="font-weight: 800; color: #10b981;">{{ $isEn ? 'From 500.000₫' : 'Từ 500.000₫' }}</span>
                        <span class="tool-card-btn">{{ $isEn ? 'Consult →' : 'Tư Vấn →' }}</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Featured & Trending Tools Grid --}}
<section style="padding: 4.5rem 0;">
    <div class="container">
        
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h2>{{ __('popular_tools') }}</h2>
                <p style="margin-top: 0.35rem;">{{ __('popular_tools_subtitle') }}</p>
            </div>
            <a href="{{ url('/tools') }}" class="btn btn-secondary btn-sm">
                {{ __('view_all_tools', ['count' => $totalToolsCount]) }}
            </a>
        </div>

        <div class="grid-cards">
            @foreach($tools as $tool)
                <div class="tool-card" 
                     onclick="window.location='{{ url('/tools/' . $tool->slug) }}'"
                     data-tool-name="{{ $tool->display_name }}" 
                     data-tool-summary="{{ $tool->display_summary }}" 
                     data-tool-category="{{ $tool->category?->slug ?? '' }}">
                    
                    <div class="card-top">
                        <div class="tool-icon-wrap 
                            @if($tool->category?->slug === 'developer') tool-icon-dev
                            @elseif($tool->category?->slug === 'calculators') tool-icon-calc
                            @elseif($tool->category?->slug === 'image') tool-icon-img
                            @elseif($tool->category?->slug === 'seo') tool-icon-seo
                            @elseif($tool->category?->slug === 'pdf') tool-icon-pdf
                            @else tool-icon-dev
                            @endif">
                            @if($tool->category?->slug === 'developer') <x-heroicon-o-code-bracket style="width: 1.3em; height: 1.3em;" />
                            @elseif($tool->category?->slug === 'calculators') <x-heroicon-o-calculator style="width: 1.3em; height: 1.3em;" />
                            @elseif($tool->category?->slug === 'image') <x-heroicon-o-photo style="width: 1.3em; height: 1.3em;" />
                            @elseif($tool->category?->slug === 'seo') <x-heroicon-o-globe-alt style="width: 1.3em; height: 1.3em;" />
                            @elseif($tool->category?->slug === 'pdf') <x-heroicon-o-document-text style="width: 1.3em; height: 1.3em;" />
                            @else <x-heroicon-s-bolt style="width: 1.3em; height: 1.3em;" />
                            @endif
                        </div>
                        <span class="badge badge-cat-{{ $tool->category?->slug ?? 'developer' }}">
                            <span class="badge-dot"></span>
                            {{ $tool->category?->display_name ?? 'Utility' }}
                        </span>
                    </div>

                    <h3 class="card-title">{{ $tool->display_name }}</h3>
                    <p class="card-desc">{{ $tool->display_summary }}</p>

                    <div class="card-footer">
                        <div class="card-rating-badge">
                            <span class="star">★</span>
                            <span class="rating-num">{{ number_format((float)$tool->rating_avg, 2) }}</span>
                            <span class="rating-count">({{ $tool->rating_count }})</span>
                        </div>
                        <a href="{{ url('/tools/' . $tool->slug) }}" class="tool-card-btn" onclick="event.stopPropagation();">
                            <span>{{ __('open_tool') }}</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        @if(method_exists($tools, 'hasPages') && $tools->hasPages())
            <div style="margin-top: 2.5rem; display: flex; justify-content: center;">
                {{ $tools->links() }}
            </div>
        @endif

    </div>
</section>

{{-- Why Choose Us Section --}}
<section style="padding: 4.5rem 0; background: var(--bg-surface-elevated); border-top: 1px solid var(--border-subtle); border-bottom: 1px solid var(--border-subtle);">
    <div class="container">
        
        <div style="text-align: center; max-width: 720px; margin: 0 auto 3.5rem;">
            <h2>{{ __('why_choose_us') }}</h2>
            <p style="margin-top: 0.5rem;">{{ __('why_choose_subtitle') }}</p>
        </div>

        <div class="grid-cards" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
            <div class="tool-card">
                <div class="tool-icon-wrap tool-icon-dev" style="margin-bottom: 1rem; display: inline-flex; align-items: center; justify-content: center;"><x-heroicon-o-shield-check style="width: 1.5em; height: 1.5em;" /></div>
                <h3 class="card-title">{{ __('zero_retention_title') }}</h3>
                <p class="card-desc">{{ __('zero_retention_desc') }}</p>
            </div>

            <div class="tool-card">
                <div class="tool-icon-wrap tool-icon-calc" style="margin-bottom: 1rem; display: inline-flex; align-items: center; justify-content: center;"><x-heroicon-s-bolt style="width: 1.5em; height: 1.5em;" /></div>
                <h3 class="card-title">{{ __('speed_title') }}</h3>
                <p class="card-desc">{{ __('speed_desc') }}</p>
            </div>

            <div class="tool-card">
                <div class="tool-icon-wrap tool-icon-img" style="margin-bottom: 1rem; display: inline-flex; align-items: center; justify-content: center;"><x-heroicon-o-globe-alt style="width: 1.5em; height: 1.5em;" /></div>
                <h3 class="card-title">{{ __('api_ready_title') }}</h3>
                <p class="card-desc">{{ __('api_ready_desc') }}</p>
            </div>
        </div>

    </div>
</section>

{{-- FAQ Section --}}
<section style="padding: 4.5rem 0;">
    <div class="container" style="max-width: 880px;">
        
        <div style="text-align: center; margin-bottom: 3rem;">
            <h2>{{ __('faq_title') }}</h2>
            <p style="margin-top: 0.5rem;">{{ __('faq_subtitle') }}</p>
        </div>

        <div style="display: flex; flex-direction: column; gap: 1.25rem;">
            <div class="tool-card" style="padding: 1.6rem;">
                <h3 style="font-size: 1.15rem; margin-bottom: 0.6rem; color: var(--text-main);">{{ __('faq_q1') }}</h3>
                <p style="font-size: 0.95rem; line-height: 1.6;">{{ __('faq_a1') }}</p>
            </div>

            <div class="tool-card" style="padding: 1.6rem;">
                <h3 style="font-size: 1.15rem; margin-bottom: 0.6rem; color: var(--text-main);">{{ __('faq_q2') }}</h3>
                <p style="font-size: 0.95rem; line-height: 1.6;">{{ __('faq_a2') }}</p>
            </div>

            <div class="tool-card" style="padding: 1.6rem;">
                <h3 style="font-size: 1.15rem; margin-bottom: 0.6rem; color: var(--text-main);">{{ __('faq_q3') }}</h3>
                <p style="font-size: 0.95rem; line-height: 1.6;">{{ __('faq_a3') }}</p>
            </div>
        </div>

    </div>
</section>

@endsection
