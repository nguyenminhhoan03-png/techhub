@extends('layouts.app')

{{-- Fix critical: layout dùng @yield('meta_title'), KHÔNG phải 'title' --}}
@section('meta_title', ($article->meta_title ?: $article->title) . ' | TechHub')
@section('meta_description', $article->meta_description ?: $article->excerpt)
@section('canonical_url', url('/articles/' . $article->slug))
@section('meta_keywords', ($article->category?->name ?? 'Technology') . ', TechHub, ' . ($article->meta_title ?: $article->title))
@section('og_type', 'article')
@php
    $absoluteOgImage = $article->featured_image_url
        ? (str_starts_with($article->featured_image_url, 'http') ? $article->featured_image_url : url($article->featured_image_url))
        : url('/images/techhub-og.png');
@endphp
@section('og_image', $absoluteOgImage)

@section('head_extra')
{{-- Article publish/modified time for social/Google --}}
<meta property="article:published_time" content="{{ $article->published_at ? $article->published_at->toIso8601String() : now()->toIso8601String() }}">
<meta property="article:modified_time" content="{{ $article->updated_at->toIso8601String() }}">
<meta property="article:author" content="{{ $article->author?->name ?? 'TechHub Editorial' }}">
@if($article->category)
<meta property="article:section" content="{{ $article->category->name }}">
@endif
<meta name="author" content="{{ $article->author?->name ?? 'TechHub Editorial' }}">

@if($article->schema_markup)
<script type="application/ld+json">
{!! json_encode($article->schema_markup, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endif

{{-- Article Schema — enriched for Google rich results --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "{{ addslashes($article->meta_title ?: $article->title) }}",
  "description": "{{ addslashes($article->meta_description ?: $article->excerpt) }}",
  "url": "{{ url('/articles/' . $article->slug) }}",
  "image": {
    "@type": "ImageObject",
    "url": "{{ $absoluteOgImage }}",
    "width": 1200,
    "height": 630
  },
  "datePublished": "{{ $article->published_at ? $article->published_at->toIso8601String() : now()->toIso8601String() }}",
  "dateModified": "{{ $article->updated_at->toIso8601String() }}",
  "wordCount": {{ str_word_count(strip_tags($article->content ?? $article->excerpt ?? '')) }},
  "inLanguage": "vi-VN",
  "articleSection": "{{ $article->category?->name ?? 'Technology' }}",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ url('/articles/' . $article->slug) }}"
  },
  "author": {
    "@type": "Person",
    "name": "{{ $article->author?->name ?? 'TechHub Editorial' }}"
  },
  "publisher": {
    "@type": "Organization",
    "name": "TechHub",
    "url": "{{ url('/') }}",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ url('/images/logo.png') }}",
      "width": 200,
      "height": 60
    }
  }
}
</script>

{{-- BreadcrumbList Schema --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Trang chủ",
      "item": "{{ url('/') }}"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Bài viết",
      "item": "{{ url('/articles') }}"
    }@if($article->category),
    {
      "@type": "ListItem",
      "position": 3,
      "name": "{{ $article->category->name }}",
      "item": "{{ url('/articles?category=' . $article->category->slug) }}"
    },
    {
      "@type": "ListItem",
      "position": 4,
      "name": "{{ $article->title }}",
      "item": "{{ url('/articles/' . $article->slug) }}"
    }
    @else,
    {
      "@type": "ListItem",
      "position": 3,
      "name": "{{ $article->title }}",
      "item": "{{ url('/articles/' . $article->slug) }}"
    }
    @endif
  ]
}
</script>
@endsection

@section('content')

{{-- Breadcrumbs Navigation --}}
<div style="background: var(--bg-surface); border-bottom: 1px solid var(--border-subtle); padding: 0.85rem 0;">
    <div class="container">
        <nav style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; color: var(--text-muted); flex-wrap: wrap;">
            <a href="{{ url('/') }}" style="color: var(--text-sub); text-decoration: none;">{{ __('home') }}</a>
            <span>›</span>
            <a href="{{ route('articles.index') }}" style="color: var(--text-sub); text-decoration: none;">{{ __('articles') }}</a>
            <span>›</span>
            @if($article->category)
                <a href="{{ route('articles.index', ['category' => $article->category->slug]) }}" style="color: var(--text-sub); text-decoration: none;">{{ $article->category->display_name }}</a>
                <span>›</span>
            @endif
            <span style="color: var(--text-main); font-weight: 600;">{{ Str::limit($article->title, 45) }}</span>
        </nav>
    </div>
</div>

<article class="article-container">
    
    {{-- Article Header --}}
    <header class="article-header">
        <div class="article-meta-row">
            <span class="badge {{ $article->type->badgeClass() }}">
                {{ $article->type->label() }}
            </span>
            <span>
                {{ $article->published_at ? $article->published_at->format('d/m/Y') : date('d/m/Y') }}
            </span>
            <span style="color: var(--text-muted);">•</span>
            <span style="display: inline-flex; align-items: center; gap: 0.25rem;">
                <x-heroicon-o-clock style="width: 1.1em; height: 1.1em;" />
                {{ __('read_time', ['count' => $article->read_time_minutes]) }}
            </span>
            <span style="color: var(--text-muted);">•</span>
            <span style="display: inline-flex; align-items: center; gap: 0.25rem;">
                <x-heroicon-o-eye style="width: 1.1em; height: 1.1em;" />
                {{ number_format($article->view_count) }} lượt xem
            </span>
        </div>

        <h1 class="article-title">
            {{ $article->title }}
        </h1>

        <p class="article-excerpt">
            {{ $article->excerpt }}
        </p>
    </header>

    {{-- Main Reader Body Grid (Content + Sidebar) --}}
    <div class="article-reader-layout">
        
        {{-- Left: Article Content --}}
        <div class="article-main-content">

            {{-- Mobile Quick Jump TOC --}}
            @if(count($toc) > 0)
                <details class="article-mobile-toc">
                    <summary style="font-weight: 700; color: var(--accent-indigo); font-size: 0.92rem; cursor: pointer; display: flex; align-items: center; justify-content: space-between; outline: none; list-style: none;">
                        <span style="display: inline-flex; align-items: center; gap: 0.45rem;">
                            <x-heroicon-o-list-bullet style="width: 1.2em; height: 1.2em;" />
                            Mục Lục Bài Viết ({{ count($toc) }} phần)
                        </span>
                        <span style="font-size: 0.78rem; color: var(--text-muted); font-weight: 600;">Xem mục lục ▼</span>
                    </summary>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.6rem; font-size: 0.88rem; margin: 0.85rem 0 0; padding: 0.75rem 0 0; border-top: 1px solid var(--border-subtle);">
                        @foreach($toc as $item)
                            <li style="padding-left: {{ ($item['level'] - 2) * 0.75 }}rem;">
                                <a href="#{{ $item['slug'] }}" class="toc-link">
                                    {{ $item['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endif

            {{-- Featured Image if available --}}
            @if($article->featured_image_url)
                <div style="margin-bottom: 2.5rem; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card); max-height: 440px;">
                    <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            @endif

            {{-- Visual Hardware Benchmark Comparison Section (For Comparison Articles) --}}
            @if($article->type->value === 'comparison' && count($linkedProducts) >= 2)
                <div class="article-benchmark-card">
                    <div class="benchmark-card-header">
                        <h3>
                            <x-heroicon-o-scale style="width: 1.2em; height: 1.2em; color: var(--accent-indigo);" />
                            So Sánh Điểm Số Hiệu Năng (Benchmark Breakdown)
                        </h3>
                        <span class="badge badge-emerald">Dữ liệu chuẩn 2026</span>
                    </div>

                    {{-- Product Cards Head-to-Head (1 col on mobile, 2 col on tablet/desktop) --}}
                    <div class="benchmark-product-grid">
                        @foreach($linkedProducts as $prod)
                            <div class="benchmark-product-item">
                                <strong style="font-size: 1.05rem; color: var(--text-main); display: block; margin-bottom: 0.35rem; word-break: break-word;">{{ $prod->full_name }}</strong>
                                <span style="font-size: 0.82rem; color: var(--text-muted); display: block; margin-bottom: 0.65rem;">{{ $prod->brand?->name }} • MSRP ${{ $prod->launch_msrp_usd }}</span>
                                <div class="benchmark-score-display">
                                    {{ $prod->overall_score }}/10
                                </div>
                                <span style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); font-weight: 600;">Điểm Tổng Thể</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Comparison Metric Bars --}}
                    <div>
                        <div class="benchmark-metric-item">
                            <div class="benchmark-metric-label">
                                <span>🎮 Hiệu Năng Chơi Game (Gaming 1440p/4K)</span>
                                <span>{{ $linkedProducts[0]->gaming_score }} vs {{ $linkedProducts[1]->gaming_score }}</span>
                            </div>
                            <div style="height: 10px; background: #e2e8f0; border-radius: var(--radius-full); overflow: hidden; display: flex;">
                                <div style="width: {{ $linkedProducts[0]->gaming_score * 10 }}%; background: var(--accent-indigo);"></div>
                                <div style="width: {{ (10 - $linkedProducts[0]->gaming_score) * 10 }}%; background: transparent;"></div>
                            </div>
                        </div>

                        <div class="benchmark-metric-item" style="margin-bottom: 0;">
                            <div class="benchmark-metric-label">
                                <span>⚡ Đồ Họa &amp; Năng Suất (Render / AI)</span>
                                <span>{{ $linkedProducts[0]->productivity_score }} vs {{ $linkedProducts[1]->productivity_score }}</span>
                            </div>
                            <div style="height: 10px; background: #e2e8f0; border-radius: var(--radius-full); overflow: hidden; display: flex;">
                                <div style="width: {{ $linkedProducts[0]->productivity_score * 10 }}%; background: var(--accent-cyan);"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Main Article Text Body --}}
            <div class="article-prose">
                {!! $htmlContent ?? \Illuminate\Support\Str::markdown($article->content_markdown ?? '') !!}
            </div>

            {{-- Affiliate Action Box --}}
            <div class="article-affiliate-box">
                <h3 style="font-size: 1.35rem; margin-bottom: 0.5rem; color: var(--text-main);">🛒 Tham Khảo Giá &amp; Khuyến Mãi Tốt Nhất</h3>
                <p style="color: var(--text-sub); font-size: 0.95rem; margin-bottom: 1.5rem; max-width: 550px; margin-left: auto; margin-right: auto;">
                    So sánh bảng giá chính hãng tại các đại lý uy tín để nhận được ưu đãi giảm giá và chính sách bảo hành tốt nhất.
                </p>
                <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                    <a href="https://shopee.vn" target="_blank" rel="nofollow noopener" class="btn btn-primary btn-sm" style="padding: 0.65rem 1.5rem;">
                        Xem Giá Trên Shopee ↗
                    </a>
                    <a href="https://lazada.vn" target="_blank" rel="nofollow noopener" class="btn btn-secondary btn-sm" style="padding: 0.65rem 1.5rem;">
                        Xem Giá Trên Lazada ↗
                    </a>
                </div>
            </div>

            {{-- FAQ Accordion if Schema Markup has FAQs --}}
            @if(!empty($article->schema_markup['mainEntity']))
                <div style="margin-top: 3.5rem;">
                    <h3 style="font-size: 1.4rem; margin-bottom: 1.25rem; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem;">
                        <x-heroicon-o-question-mark-circle style="width: 1.2em; height: 1.2em; color: var(--accent-indigo);" />
                        Câu Hỏi Thường Gặp (FAQ)
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: 0.85rem;">
                        @foreach($article->schema_markup['mainEntity'] as $faq)
                            <details style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1rem 1.25rem; cursor: pointer;">
                                <summary style="font-weight: 700; color: var(--text-main); font-size: 1rem; outline: none;">
                                    {{ $faq['name'] }}
                                </summary>
                                <p style="margin-top: 0.75rem; color: var(--text-sub); font-size: 0.92rem; line-height: 1.6; border-top: 1px solid var(--border-subtle); padding-top: 0.75rem;">
                                    {{ $faq['acceptedAnswer']['text'] }}
                                </p>
                            </details>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

        {{-- Right: Sidebar (Sticky Desktop TOC + Author) --}}
        <aside class="article-sidebar">
            
            {{-- TOC Widget (Desktop) --}}
            @if(count($toc) > 0)
                <div class="tool-card article-desktop-toc" style="padding: 1.25rem;">
                    <strong style="font-size: 0.88rem; text-transform: uppercase; color: var(--accent-indigo); display: flex; align-items: center; gap: 0.4rem; margin-bottom: 0.85rem; letter-spacing: 0.05em;">
                        <x-heroicon-o-list-bullet style="width: 1.2em; height: 1.2em;" />
                        Mục Lục Bài Viết
                    </strong>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.85rem; margin: 0; padding: 0;">
                        @foreach($toc as $item)
                            <li style="padding-left: {{ ($item['level'] - 2) * 0.75 }}rem;">
                                <a href="#{{ $item['slug'] }}" class="toc-link">
                                    {{ $item['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Author Card --}}
            <div class="tool-card" style="padding: 1.25rem; text-align: center;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--gradient-brand); color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; margin: 0 auto 0.75rem;">
                    {{ substr($article->author?->name ?? 'T', 0, 1) }}
                </div>
                <strong style="color: var(--text-main); display: block;">{{ $article->author?->name ?? 'TechHub Editorial' }}</strong>
                <span style="font-size: 0.78rem; color: var(--text-muted); display: block; margin-top: 0.2rem;">Chuyên Gia Đánh Giá Phần Cứng</span>
            </div>

            {{-- Dynamic Ad Slot: sidebar_right --}}
            @php
                $sidebarAd = \Application\Ad\Services\AdService::getAdForSlot('sidebar_right');
            @endphp
            @if($sidebarAd && (($sidebarAd->type === 'custom_banner' && $sidebarAd->image_url) || $sidebarAd->raw_html))
                <div style="margin-top: 1.5rem; border-radius: var(--radius-md); overflow: hidden; text-align: center;">
                    @if($sidebarAd->type === 'custom_banner' && $sidebarAd->image_url)
                        <a href="{{ $sidebarAd->target_url ?: '#' }}" target="_blank" rel="nofollow sponsored">
                            <img src="{{ $sidebarAd->image_url }}" alt="{{ $sidebarAd->name }}" style="max-width: 100%; height: auto; border-radius: var(--radius-sm); display: block; margin: 0 auto;">
                        </a>
                    @elseif($sidebarAd->raw_html)
                        {!! $sidebarAd->raw_html !!}
                    @endif
                </div>
            @endif

        </aside>

    </div>

</article>

@endsection
