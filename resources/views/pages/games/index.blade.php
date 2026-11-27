@extends('layouts.app')

@section('meta_title', $activeCategory ? ($activeCategory->name . ' — Chơi Game ' . $activeCategory->name . ' Online Miễn Phí | TechHub Games') : (request('q') ? ('Tìm kiếm game: ' . e(request('q')) . ' | TechHub Games') : 'Web Games Online Miễn Phí — Chơi Game Trình Duyệt Không Cần Cài Đặt | TechHub'))
@section('meta_description', $activeCategory ? ($activeCategory->description . '. Chơi ngay trên trình duyệt máy tính và điện thoại, không cần tải về.') : 'Cổng game Web HTML5 miễn phí hàng đầu: 2048, Flappy Bird, Tetris, Snake Classic, Dino Runner, Brick Breaker, Dev Typing Speed. Chơi ngay trên trình duyệt mượt mà 100%.')
@section('canonical_url', $activeCategory ? url('/games?category=' . $activeCategory->slug) : url('/games'))
@section('meta_keywords', 'chơi game online, web games miễn phí, game giải trí nhẹ nhàng, game HTML5, mini game không cần cài đặt, TechHub Games, ' . ($activeCategory ? $activeCategory->name : ''))
@section('og_type', 'website')
@section('og_image', asset('images/techhub-og.png'))

@push('schemas')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "{{ $activeCategory ? $activeCategory->name . ' — Game Online Miễn Phí' : 'Cổng Web Games Online Miễn Phí TechHub' }}",
  "description": "{{ $activeCategory ? $activeCategory->description : 'Kho game mini HTML5 chất lượng cao, chơi trực tiếp trên trình duyệt mọi thiết bị.' }}",
  "url": "{{ url()->current() }}",
  "mainEntity": {
    "@type": "ItemList",
    "name": "Danh Sách Game Online",
    "numberOfItems": {{ $games->count() }},
    "itemListElement": [
      @foreach($games as $index => $g)
      {
        "@type": "ListItem",
        "position": {{ $index + 1 }},
        "name": "{{ $g->name }}",
        "url": "{{ route('games.show', $g->slug) }}"
      }@if(!$loop->last),@endif
      @endforeach
    ]
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Trang Chủ",
      "item": "{{ url('/') }}"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Web Games",
      "item": "{{ route('games.index') }}"
    }
    @if($activeCategory)
    ,{
      "@type": "ListItem",
      "position": 3,
      "name": "{{ $activeCategory->name }}",
      "item": "{{ route('games.index', ['category' => $activeCategory->slug]) }}"
    }
    @endif
  ]
}
</script>
@endpush

@section('content')
<section class="games-portal-section" style="padding: 2rem 0 4rem;">
    <div class="container">

        {{-- Breadcrumb --}}
        <div class="breadcrumb" style="margin-bottom: 1.5rem;">
            <a href="{{ url('/') }}">{{ __('home') }}</a>
            <span>/</span>
            @if($activeCategory || $search)
                <a href="{{ route('games.index') }}">{{ __('games') }}</a>
                <span>/</span>
                <span style="color: var(--text-main); font-weight: 600;">
                    {{ $activeCategory ? $activeCategory->display_name : (app()->getLocale() === 'en' ? 'Search: "' . e($search) . '"' : 'Tìm kiếm: "' . e($search) . '"') }}
                </span>
            @else
                <span style="color: var(--text-main); font-weight: 600;">🎮 {{ __('games') }} Portal</span>
            @endif
        </div>

        {{-- Portal Main Grid (Sidebar + Content) --}}
        <div class="games-layout" style="display: grid; grid-template-columns: 260px 1fr; gap: 2rem; align-items: start;">

            {{-- ── LEFT SIDEBAR (CrazyGames Style) ── --}}
            <aside class="games-sidebar" style="position: sticky; top: 85px; background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.25rem; display: flex; flex-direction: column; gap: 1.25rem; box-shadow: var(--shadow-card);">
                
                {{-- Quick Search Box --}}
                <div>
                    <label for="game-search-input" style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); display: block; margin-bottom: 0.5rem;">
                        🔍 {{ __('search') }} Game
                    </label>
                    <form action="{{ route('games.index') }}" method="GET" style="position: relative;">
                        <input
                            type="text"
                            name="q"
                            id="game-search-input"
                            value="{{ request('q') }}"
                            placeholder="{{ __('search_games_placeholder') }}"
                            style="width: 100%; padding: 0.6rem 2.2rem 0.6rem 0.85rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); color: var(--text-main); font-size: 0.85rem; outline: none; transition: border-color 0.2s;"
                            onfocus="this.style.borderColor='var(--accent-indigo)'"
                            onblur="this.style.borderColor='var(--border-subtle)'"
                        >
                        @if(request('q'))
                            <a href="{{ route('games.index') }}" style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); text-decoration: none; font-size: 0.85rem;" title="Clear">✕</a>
                        @endif
                        @if($categorySlug)
                            <input type="hidden" name="category" value="{{ $categorySlug }}">
                        @endif
                    </form>

                    {{-- Popular Keyword Tags --}}
                    <div style="display: flex; flex-wrap: wrap; gap: 0.35rem; margin-top: 0.65rem;">
                        <a href="{{ route('games.index', ['q' => '2048']) }}" style="font-size: 0.72rem; padding: 0.15rem 0.45rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: 4px; color: var(--text-muted); text-decoration: none;">2048</a>
                        <a href="{{ route('games.index', ['q' => 'snake']) }}" style="font-size: 0.72rem; padding: 0.15rem 0.45rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: 4px; color: var(--text-muted); text-decoration: none;">snake</a>
                        <a href="{{ route('games.index', ['q' => 'runner']) }}" style="font-size: 0.72rem; padding: 0.15rem 0.45rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: 4px; color: var(--text-muted); text-decoration: none;">runner</a>
                        <a href="{{ route('games.index', ['q' => 'puzzle']) }}" style="font-size: 0.72rem; padding: 0.15rem 0.45rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: 4px; color: var(--text-muted); text-decoration: none;">puzzle</a>
                    </div>
                </div>

                <div style="height: 1px; background: var(--border-subtle);"></div>

                {{-- Category Nav Links --}}
                <div>
                    <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); margin-bottom: 0.65rem;">
                        🗂️ {{ __('games') }}
                    </div>
                    <nav style="display: flex; flex-direction: column; gap: 0.35rem;">
                        <a href="{{ route('games.index') }}"
                           class="sidebar-game-cat {{ !$categorySlug && !$search ? 'active' : '' }}"
                           style="display: flex; align-items: center; justify-content: space-between; padding: 0.65rem 0.85rem; border-radius: var(--radius-sm); text-decoration: none; font-size: 0.9rem; font-weight: 600; color: {{ !$categorySlug && !$search ? 'var(--text-main)' : 'var(--text-sub)' }}; background: {{ !$categorySlug && !$search ? 'var(--bg-surface-elevated)' : 'transparent' }}; border: 1px solid {{ !$categorySlug && !$search ? 'var(--accent-indigo)' : 'transparent' }};">
                            <span style="display: flex; align-items: center; gap: 0.5rem;">
                                <span>🎮</span> <span>{{ __('filter_all') }}</span>
                            </span>
                            <span style="font-size: 0.75rem; font-weight: 700; background: var(--border-subtle); color: var(--text-muted); padding: 0.15rem 0.5rem; border-radius: 999px;">
                                {{ $totalGamesCount }}
                            </span>
                        </a>

                        @foreach($categories as $cat)
                            <a href="{{ route('games.index', ['category' => $cat->slug]) }}"
                               class="sidebar-game-cat {{ $categorySlug === $cat->slug ? 'active' : '' }}"
                               style="display: flex; align-items: center; justify-content: space-between; padding: 0.65rem 0.85rem; border-radius: var(--radius-sm); text-decoration: none; font-size: 0.9rem; font-weight: 600; color: {{ $categorySlug === $cat->slug ? 'var(--text-main)' : 'var(--text-sub)' }}; background: {{ $categorySlug === $cat->slug ? 'var(--bg-surface-elevated)' : 'transparent' }}; border: 1px solid {{ $categorySlug === $cat->slug ? $cat->color : 'transparent' }};">
                                <span style="display: flex; align-items: center; gap: 0.5rem;">
                                    <span>{{ $cat->icon }}</span> <span>{{ $cat->display_name }}</span>
                                </span>
                                <span style="font-size: 0.75rem; font-weight: 700; background: {{ $cat->color }}22; color: {{ $cat->color }}; padding: 0.15rem 0.5rem; border-radius: 999px;">
                                    {{ $cat->games_count }}
                                </span>
                            </a>
                        @endforeach
                    </nav>
                </div>

                {{-- Quick Perks Badge --}}
                <div style="background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 0.85rem; font-size: 0.8rem; color: var(--text-muted); display: flex; flex-direction: column; gap: 0.4rem;">
                    <div>⚡ <strong>100% Miễn phí</strong></div>
                    <div>🚀 <strong>Chạy ngay trên trình duyệt</strong></div>
                    <div>📱 <strong>Hỗ trợ PC &amp; Mobile</strong></div>
                </div>

            </aside>

            {{-- ── RIGHT MAIN CONTENT ── --}}
            <main class="games-main-content" style="min-width: 0;">

                {{-- Quick Topic Filter Chips Carousel Bar (Sleek Glassmorphism Carousel) --}}
                <div class="quick-chips-container">
                    <button type="button" class="chips-nav-btn chips-nav-prev" onclick="scrollQuickChips(-260)" aria-label="Cuộn sang trái" title="Cuộn sang trái">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <div class="chips-edge-fade chips-fade-left"></div>

                    <div id="game-quick-chips" class="game-quick-chips">
                        <a href="{{ route('games.index') }}"
                           class="chip-pill {{ !$categorySlug && !$search ? 'active' : '' }}">
                            <span class="chip-icon">🎮</span> <span class="chip-text">Tất Cả</span>
                        </a>
                        @php
                            $quickTags = [
                                ['icon' => '👥', 'label' => 'Game 2 Người', 'q' => '2 người'],
                                ['icon' => '🏎️', 'label' => 'Đua Xe', 'q' => 'đua xe'],
                                ['icon' => '🔫', 'label' => 'Bắn Súng', 'q' => 'bắn súng'],
                                ['icon' => '🧩', 'label' => 'Trí Tuệ & Puzzle', 'q' => 'trí tuệ'],
                                ['icon' => '🧟', 'label' => 'Zombie & Sinh Tồn', 'q' => 'zombie'],
                                ['icon' => '⚽', 'label' => 'Bóng Đá & Thể Thao', 'q' => 'bóng đá'],
                                ['icon' => '🍳', 'label' => 'Nấu Ăn', 'q' => 'nấu ăn'],
                                ['icon' => '👑', 'label' => 'Thời Trang', 'q' => 'thời trang'],
                                ['icon' => '🏰', 'label' => 'Chiến Thuật', 'q' => 'chiến thuật'],
                                ['icon' => '🥋', 'label' => 'Hành Động', 'q' => 'hành động'],
                            ];
                        @endphp
                        @foreach($quickTags as $tag)
                            @php $isActive = mb_strtolower((string)$search) === mb_strtolower($tag['q']); @endphp
                            <a href="{{ route('games.index', ['q' => $tag['q']]) }}"
                               class="chip-pill {{ $isActive ? 'active' : '' }}"
                               @if($isActive) id="active-quick-chip" @endif>
                                <span class="chip-icon">{{ $tag['icon'] }}</span> <span class="chip-text">{{ $tag['label'] }}</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="chips-edge-fade chips-fade-right"></div>
                    <button type="button" class="chips-nav-btn chips-nav-next" onclick="scrollQuickChips(260)" aria-label="Cuộn sang phải" title="Cuộn sang phải">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>

                {{-- SEARCH OR CATEGORY FILTER OR ALL GAMES VIEW --}}
                @if($activeCategory || $search || ($viewAll ?? false))
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem; background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.25rem 1.5rem;">
                        <div>
                            <h1 style="font-size: 1.65rem; margin-bottom: 0.25rem;">
                                @if($activeCategory)
                                    {{ $activeCategory->icon }} {{ $activeCategory->name }}
                                @elseif($search)
                                    🔍 Kết quả tìm kiếm: <span class="gradient-text">"{{ e($search) }}"</span>
                                @else
                                    🎮 Toàn Bộ <span class="gradient-text">Kho Game TechHub</span>
                                @endif
                            </h1>
                            <p style="font-size: 0.9rem; color: var(--text-muted); margin: 0;">
                                @if($activeCategory)
                                    {{ $activeCategory->description }} ({{ $games->count() }} games)
                                @elseif($search)
                                    Tìm thấy <strong>{{ $games->count() }}</strong> trò chơi phù hợp.
                                @else
                                    Khám phá kho hơn <strong>{{ number_format($totalGamesCount) }}</strong> tựa game tuyển chọn siêu tốc.
                                @endif
                            </p>
                        </div>

                        {{-- Sort & Filter Controls --}}
                        <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                            <form action="{{ route('games.index') }}" method="GET" style="display: flex; align-items: center; gap: 0.5rem;">
                                @if($search)
                                    <input type="hidden" name="q" value="{{ $search }}">
                                @endif
                                @if($categorySlug)
                                    <input type="hidden" name="category" value="{{ $categorySlug }}">
                                @endif
                                @if(request('all'))
                                    <input type="hidden" name="all" value="1">
                                @endif

                                <select name="sort" onchange="this.form.submit()" style="padding: 0.45rem 0.85rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); color: var(--text-main); font-size: 0.82rem; font-weight: 600; outline: none; cursor: pointer;">
                                    <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>🔥 Phổ biến nhất</option>
                                    <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>⚡ Mới nhất</option>
                                    <option value="plays" {{ request('sort') === 'plays' ? 'selected' : '' }}>🕹️ Chơi nhiều nhất</option>
                                    <option value="title_asc" {{ request('sort') === 'title_asc' ? 'selected' : '' }}>🔤 Tên A - Z</option>
                                </select>

                                <select name="difficulty" onchange="this.form.submit()" style="padding: 0.45rem 0.85rem; background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); color: var(--text-main); font-size: 0.82rem; font-weight: 600; outline: none; cursor: pointer;">
                                    <option value="">🎯 Mọi độ khó</option>
                                    <option value="easy" {{ request('difficulty') === 'easy' ? 'selected' : '' }}>🟢 Dễ</option>
                                    <option value="medium" {{ request('difficulty') === 'medium' ? 'selected' : '' }}>🟡 Vừa</option>
                                    <option value="hard" {{ request('difficulty') === 'hard' ? 'selected' : '' }}>🔴 Khó</option>
                                </select>
                            </form>

                            <a href="{{ route('games.index') }}" class="btn btn-secondary btn-sm" style="font-size: 0.8rem; padding: 0.45rem 0.85rem;">
                                ✕ Bỏ Lọc
                            </a>
                        </div>
                    </div>

                    @if($games->isEmpty())
                        <div style="text-align: center; padding: 4rem 2rem; background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); margin-bottom: 2rem;">
                            <div style="font-size: 3rem; margin-bottom: 1rem;">🎯</div>
                            <h3 style="margin-bottom: 0.5rem;">Không tìm thấy game nào phù hợp!</h3>
                            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Hãy thử tìm kiếm với các từ khóa gợi ý như: <em>"2 người", "đua xe", "bắn súng", "2048", "zombie"</em></p>
                            <div style="display: flex; justify-content: center; gap: 0.5rem; flex-wrap: wrap;">
                                <a href="{{ route('games.index', ['q' => '2 người']) }}" class="btn btn-secondary btn-sm">👥 Game 2 Người</a>
                                <a href="{{ route('games.index', ['q' => 'đua xe']) }}" class="btn btn-secondary btn-sm">🏎️ Đua Xe</a>
                                <a href="{{ route('games.index', ['q' => 'bắn súng']) }}" class="btn btn-secondary btn-sm">🔫 Bắn Súng</a>
                                <a href="{{ route('games.index') }}" class="btn btn-primary btn-sm">Xem Toàn Bộ Games</a>
                            </div>
                        </div>
                    @else
                        <div class="games-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1.25rem;">
                            @foreach($games as $game)
                                @include('pages.games.partials.game_card', ['game' => $game])
                            @endforeach
                        </div>

                        @if(method_exists($games, 'hasPages') && $games->hasPages())
                            <div style="margin-top: 2.5rem; display: flex; justify-content: center;">
                                {{ $games->links() }}
                            </div>
                        @endif
                    @endif

                {{-- DEFAULT PORTAL HOME VIEW (CrazyGames Bento Hero + Categorized Rows) --}}
                @else

                    {{-- Recently Played Games (Session) --}}
                    @if(isset($recentlyPlayed) && $recentlyPlayed->isNotEmpty())
                        <section style="margin-bottom: 2.25rem; background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.25rem;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                                <h2 style="font-size: 1.15rem; font-weight: 800; margin: 0; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem;">
                                    <span>⏱️</span> <span>Vừa Chơi Gần Đây</span>
                                </h2>
                                <span style="font-size: 0.78rem; color: var(--text-muted); font-style: italic;">Lưu tự động từ phiên chơi</span>
                            </div>
                            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
                                @foreach($recentlyPlayed as $recentGame)
                                    @include('pages.games.partials.game_card', ['game' => $recentGame])
                                @endforeach
                            </div>
                        </section>
                    @endif

                    {{-- Hero Spotlight Bento Grid --}}
                    @php
                        $spotlightGame = $featuredGames->first();
                        $sideFeatured = $featuredGames->skip(1)->take(3);
                    @endphp

                    @if($spotlightGame)
                        <section style="margin-bottom: 2.75rem;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                                <div>
                                    <h1 style="font-size: 1.85rem; margin-bottom: 0.25rem; font-weight: 900;">
                                        🔥 Game <span class="gradient-text">Nổi Bật &amp; Phổ Biến Nhất</span>
                                    </h1>
                                    <p style="font-size: 0.95rem; color: var(--text-muted);">Top game HTML5 được chơi nhiều nhất hôm nay — click chơi ngay!</p>
                                </div>
                            </div>

                            <div class="gaming-bento-hero">
                                {{-- Big Spotlight Card --}}
                                <a href="{{ route('games.show', $spotlightGame->slug) }}" class="spotlight-main-card" style="position: relative;">
                                    <div style="position: absolute; inset: 0; z-index: 0;">
                                        @include('pages.games.partials.game_poster', ['game' => $spotlightGame])
                                    </div>
                                    <div style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(11,12,22,0.2) 0%, rgba(11,12,22,0.92) 80%); z-index: 1;"></div>
                                    
                                    <div style="position: relative; z-index: 2;">
                                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.65rem;">
                                            <span style="background: linear-gradient(135deg, #f43f5e, #fb923c); color: #fff; font-size: 0.72rem; font-weight: 800; padding: 0.25rem 0.75rem; border-radius: 999px; box-shadow: 0 4px 14px rgba(244,63,94,0.5);">
                                                SPOTLIGHT 🌟
                                            </span>
                                            <span style="background: rgba(255,255,255,0.15); backdrop-filter: blur(8px); color: #fff; font-size: 0.72rem; font-weight: 700; padding: 0.25rem 0.65rem; border-radius: 999px;">
                                                {{ $spotlightGame->category->icon }} {{ $spotlightGame->category->name }}
                                            </span>
                                        </div>

                                        <h2 style="font-size: 2rem; font-weight: 900; color: #fff; margin-bottom: 0.5rem; text-shadow: 0 2px 10px rgba(0,0,0,0.8);">
                                            {{ $spotlightGame->name }}
                                        </h2>

                                        <p style="color: rgba(255,255,255,0.85); font-size: 0.95rem; line-height: 1.6; margin-bottom: 1.25rem; max-width: 520px;">
                                            {{ $spotlightGame->summary }}
                                        </p>

                                        <div style="display: flex; align-items: center; gap: 1rem;">
                                            <span class="btn btn-primary" style="padding: 0.65rem 1.6rem; font-weight: 800; font-size: 0.95rem; box-shadow: 0 8px 24px rgba(99,102,241,0.5);">
                                                Chơi Ngay ▶
                                            </span>
                                            <span style="color: rgba(255,255,255,0.75); font-size: 0.85rem;">
                                                🕹️ {{ number_format($spotlightGame->play_count) }} lượt chơi
                                            </span>
                                        </div>
                                    </div>
                                </a>

                                {{-- Side 3 Cards Grid --}}
                                <div style="display: grid; grid-template-columns: 1fr; gap: 0.85rem;">
                                    @foreach($sideFeatured as $sGame)
                                        <a href="{{ route('games.show', $sGame->slug) }}"
                                           style="display: flex; align-items: center; gap: 1rem; padding: 0.85rem 1rem; background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: 16px; text-decoration: none; transition: all 0.25s ease;"
                                           onmouseover="this.style.borderColor='var(--accent-indigo)';this.style.transform='translateX(6px)'"
                                           onmouseout="this.style.borderColor='var(--border-subtle)';this.style.transform='translateX(0)'">
                                            
                                            <div style="width: 80px; height: 60px; border-radius: 10px; overflow: hidden; flex-shrink: 0; position: relative;">
                                                @include('pages.games.partials.game_poster', ['game' => $sGame])
                                            </div>

                                            <div style="min-width: 0; flex-grow: 1;">
                                                <div style="display: flex; align-items: center; gap: 0.35rem; margin-bottom: 0.2rem;">
                                                    <span style="font-size: 0.68rem; font-weight: 700; color: {{ $sGame->category->color }};">
                                                        {{ $sGame->category->name }}
                                                    </span>
                                                    <span style="font-size: 0.68rem; color: var(--text-muted);">•</span>
                                                    <span style="font-size: 0.68rem; color: {{ $sGame->difficulty_color }};">
                                                        {{ $sGame->difficulty_label }}
                                                    </span>
                                                </div>
                                                <div style="font-weight: 800; font-size: 1rem; color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 0.2rem;">
                                                    {{ $sGame->name }}
                                                </div>
                                                <div style="font-size: 0.75rem; color: var(--text-muted);">
                                                    🕹️ {{ number_format($sGame->play_count) }} lượt chơi
                                                </div>
                                            </div>

                                            <span style="font-size: 1.2rem; color: var(--accent-indigo); margin-left: auto;">
                                                ▶
                                            </span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    @endif

                    {{-- Sections by Category (CrazyGames Horizontal Category Grids) --}}
                    @foreach($categories as $category)
                        @if($category->activeGames->isNotEmpty())
                            <section style="margin-bottom: 3rem;">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.15rem; padding-bottom: 0.65rem; border-bottom: 1px solid var(--border-subtle);">
                                    <div style="display: flex; align-items: center; gap: 0.65rem;">
                                        <div style="width: 38px; height: 38px; border-radius: 10px; background: {{ $category->color }}1a; border: 1px solid {{ $category->color }}44; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                                            {{ $category->icon }}
                                        </div>
                                        <div>
                                            <h2 style="font-size: 1.35rem; font-weight: 800; margin: 0; color: var(--text-main);">
                                                {{ $category->name }}
                                            </h2>
                                            <span style="font-size: 0.8rem; color: var(--text-muted);">
                                                {{ $category->description }}
                                            </span>
                                        </div>
                                    </div>
                                    <a href="{{ route('games.index', ['category' => $category->slug]) }}"
                                       style="font-size: 0.85rem; font-weight: 700; color: var(--accent-indigo); text-decoration: none; display: flex; align-items: center; gap: 0.25rem; white-space: nowrap;">
                                        Xem tất cả ({{ number_format($category->games_count) }}) →
                                    </a>
                                </div>

                                <div class="category-games-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1.25rem;">
                                    @foreach($category->activeGames as $game)
                                        @include('pages.games.partials.game_card', ['game' => $game])
                                    @endforeach
                                </div>

                                @if(method_exists($category->activeGames, 'hasMorePages') && $category->activeGames->hasMorePages())
                                    <div class="load-more-shelf-wrap" style="text-align: center; margin-top: 1.5rem;">
                                        <button type="button"
                                                class="btn-shelf-load-more"
                                                data-category-id="{{ $category->id }}"
                                                data-category-name="{{ $category->display_name }}"
                                                data-next-cursor="{{ $category->activeGames->nextCursor()?->encode() }}"
                                                onclick="loadMoreShelfGames(this)">
                                            <span class="btn-text">⬇ Xem thêm 8 game {{ $category->display_name }}</span>
                                            <span class="btn-spinner" style="display: none;">⏳ Đang tải...</span>
                                        </button>
                                    </div>
                                @endif
                            </section>
                        @endif
                    @endforeach

                @endif

                {{-- ── SEO ARTICLE & FAQ BLOCK (Chuẩn SEO Onpage) ── --}}
                <article class="seo-rich-article" style="margin-top: 3.5rem; background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2.25rem; box-shadow: var(--shadow-card);">
                    <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-main);">
                        🎮 Giới Thiệu Cổng Web Games HTML5 Miễn Phí — TechHub Games
                    </h2>
                    <p style="line-height: 1.8; color: var(--text-sub); margin-bottom: 1.25rem; font-size: 0.95rem;">
                        <strong>TechHub Games</strong> là cổng trò chơi điện tử trực tuyến trên nền tảng <strong>HTML5 / WebGL</strong> hoàn toàn miễn phí. Người chơi có thể trải nghiệm ngay lập tức các tựa game nổi tiếng như <em>2048</em>, <em>Flappy Bird</em>, <em>Tetris</em>, <em>Snake Classic</em>, <em>Dino Runner</em>, <em>Brick Breaker</em>, và bài kiểm tra tốc độ gõ phím <em>Dev Typing Speed Test</em> mà không cần cài đặt bất kỳ phần mềm hay plugin nào.
                    </p>

                    <h3 style="font-size: 1.2rem; margin: 1.5rem 0 0.75rem; color: var(--text-main);">🌟 Điểm Nổi Bật Của Game Trên TechHub</h3>
                    <ul style="line-height: 1.8; color: var(--text-sub); margin-left: 1.25rem; margin-bottom: 1.5rem; font-size: 0.95rem;">
                        <li><strong>Chơi Ngay Tức Thì:</strong> Không cần đăng ký, không cần tải file .exe hay app cồng kềnh.</li>
                        <li><strong>Tối Ưu Đa Nền Tảng:</strong> Chạy mượt mà trên cả máy tính để bàn (PC/Mac) và điện thoại thông minh (iOS/Android).</li>
                        <li><strong>Bảo Mật &amp; Riêng Tư:</strong> Không quảng cáo gây phiền nhiễu, mã nguồn game nhẹ, tiết kiệm tài nguyên CPU/RAM.</li>
                        <li><strong>Đa Dạng Thể Loại:</strong> Từ game trí tuệ giải đố (Puzzle), hành động (Action), arcade cổ điển đến các game rèn luyện kỹ năng lập trình viên.</li>
                    </ul>

                    <h3 style="font-size: 1.2rem; margin: 1.5rem 0 0.75rem; color: var(--text-main);">❓ Câu Hỏi Thường Gặp (FAQs)</h3>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-top: 0.75rem;">
                        <details style="background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); padding: 0.85rem 1.15rem; cursor: pointer;">
                            <summary style="font-weight: 700; color: var(--text-main); font-size: 0.95rem;">Chơi game trên TechHub có mất phí không?</summary>
                            <p style="margin-top: 0.5rem; font-size: 0.9rem; color: var(--text-sub); line-height: 1.6;">
                                Hoàn toàn 100% miễn phí. Bạn có thể chơi không giới hạn tất cả các trò chơi có trên cổng game.
                            </p>
                        </details>

                        <details style="background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); padding: 0.85rem 1.15rem; cursor: pointer;">
                            <summary style="font-weight: 700; color: var(--text-main); font-size: 0.95rem;">Game có lưu lại điểm cao nhất (High Score) không?</summary>
                            <p style="margin-top: 0.5rem; font-size: 0.9rem; color: var(--text-sub); line-height: 1.6;">
                                Có, toàn bộ kỷ lục điểm số cao nhất của bạn đều được tự động lưu vào LocalStorage trên trình duyệt của bạn.
                            </p>
                        </details>
                    </div>
                </article>

            </main>

        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const chipsContainer = document.getElementById('game-quick-chips');
    if (!chipsContainer) return;

    const btnPrev = document.querySelector('.chips-nav-prev');
    const btnNext = document.querySelector('.chips-nav-next');
    const fadeLeft = document.querySelector('.chips-fade-left');
    const fadeRight = document.querySelector('.chips-fade-right');

    function updateNavVisibility() {
        const sl = chipsContainer.scrollLeft;
        const sw = chipsContainer.scrollWidth;
        const cw = chipsContainer.clientWidth;
        const maxScroll = sw - cw;

        if (maxScroll <= 4) {
            btnPrev?.classList.remove('visible');
            btnNext?.classList.remove('visible');
            fadeLeft?.classList.remove('visible');
            fadeRight?.classList.remove('visible');
            return;
        }

        // Left button & fade
        if (sl > 10) {
            btnPrev?.classList.add('visible');
            fadeLeft?.classList.add('visible');
        } else {
            btnPrev?.classList.remove('visible');
            fadeLeft?.classList.remove('visible');
        }

        // Right button & fade
        if (sl < maxScroll - 10) {
            btnNext?.classList.add('visible');
            fadeRight?.classList.add('visible');
        } else {
            btnNext?.classList.remove('visible');
            fadeRight?.classList.remove('visible');
        }
    }

    // Smooth scroll button helper
    window.scrollQuickChips = function(amount) {
        chipsContainer.scrollBy({ left: amount, behavior: 'smooth' });
    };

    // Auto-scroll active chip into view on page load
    const activeChip = document.getElementById('active-quick-chip');
    if (activeChip) {
        setTimeout(() => {
            const containerRect = chipsContainer.getBoundingClientRect();
            const chipRect = activeChip.getBoundingClientRect();
            const targetScroll = chipsContainer.scrollLeft + (chipRect.left - containerRect.left) - (containerRect.width / 2) + (chipRect.width / 2);
            chipsContainer.scrollTo({ left: Math.max(0, targetScroll), behavior: 'smooth' });
        }, 150);
    }

    // Mouse wheel horizontal scroll
    chipsContainer.addEventListener('wheel', (e) => {
        if (Math.abs(e.deltaX) < Math.abs(e.deltaY)) {
            e.preventDefault();
            chipsContainer.scrollLeft += e.deltaY;
        }
    }, { passive: false });

    // Drag-to-scroll interaction
    let isDown = false;
    let startX = 0;
    let scrollStart = 0;
    let hasDragged = false;

    chipsContainer.addEventListener('mousedown', (e) => {
        isDown = true;
        hasDragged = false;
        startX = e.pageX - chipsContainer.offsetLeft;
        scrollStart = chipsContainer.scrollLeft;
        chipsContainer.style.cursor = 'grabbing';
    });

    chipsContainer.addEventListener('mouseleave', () => {
        isDown = false;
        chipsContainer.style.cursor = 'grab';
    });

    chipsContainer.addEventListener('mouseup', (e) => {
        isDown = false;
        chipsContainer.style.cursor = 'grab';
    });

    chipsContainer.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - chipsContainer.offsetLeft;
        const walk = (x - startX) * 1.5;
        if (Math.abs(walk) > 5) hasDragged = true;
        chipsContainer.scrollLeft = scrollStart - walk;
    });

    // Prevent accidental link click if dragging
    chipsContainer.addEventListener('click', (e) => {
        if (hasDragged) {
            e.preventDefault();
            e.stopPropagation();
        }
    }, true);

    // Event listeners for scroll and resize
    chipsContainer.addEventListener('scroll', updateNavVisibility, { passive: true });
    window.addEventListener('resize', updateNavVisibility, { passive: true });

    // Initial check
    setTimeout(updateNavVisibility, 50);
});

// Load more 8 games per category shelf
window.loadMoreShelfGames = async function(btn) {
    const categoryId = btn.dataset.categoryId;
    const categoryName = btn.dataset.categoryName;
    const cursor = btn.dataset.nextCursor;
    if (!categoryId || !cursor || btn.disabled) return;

    const shelf = btn.closest('section');
    const grid = shelf ? shelf.querySelector('.category-games-grid') : null;
    if (!grid) return;

    btn.disabled = true;
    const textSpan = btn.querySelector('.btn-text');
    const spinnerSpan = btn.querySelector('.btn-spinner');
    if (textSpan) textSpan.style.display = 'none';
    if (spinnerSpan) spinnerSpan.style.display = 'inline';

    try {
        const url = `{{ route('games.load-more') }}?category_id=${categoryId}&cursor=${encodeURIComponent(cursor)}`;
        const res = await fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) throw new Error('Network error');

        const data = await res.json();
        if (data.success && data.html) {
            const temp = document.createElement('div');
            temp.innerHTML = data.html;
            const newCards = Array.from(temp.children);
            newCards.forEach((card, idx) => {
                card.classList.add('fade-in-game-card');
                card.style.animationDelay = `${idx * 40}ms`;
                grid.appendChild(card);
            });

            if (data.has_more && data.next_cursor) {
                btn.dataset.nextCursor = data.next_cursor;
                btn.disabled = false;
                if (textSpan) textSpan.style.display = 'inline';
                if (spinnerSpan) spinnerSpan.style.display = 'none';
            } else {
                const wrap = btn.closest('.load-more-shelf-wrap');
                if (wrap) {
                    wrap.innerHTML = `<span style="font-size: 0.85rem; color: var(--text-muted); font-style: italic;">✨ Đã hiển thị toàn bộ game nổi bật của ${categoryName}</span>`;
                }
            }
        } else {
            throw new Error('Invalid response');
        }
    } catch (err) {
        console.error('Error loading more games:', err);
        btn.disabled = false;
        if (textSpan) textSpan.style.display = 'inline';
        if (spinnerSpan) spinnerSpan.style.display = 'none';
    }
};
</script>

<style>
.btn-shelf-load-more {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.65rem 1.6rem;
    background: rgba(99, 102, 241, 0.08);
    border: 1px solid rgba(99, 102, 241, 0.25);
    border-radius: 9999px;
    color: var(--accent-indigo, #4f46e5);
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    outline: none;
    user-select: none;
}
.btn-shelf-load-more:hover {
    background: linear-gradient(135deg, #6366f1, #4f46e5);
    color: #ffffff;
    border-color: transparent;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35);
}
.btn-shelf-load-more:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
}
[data-theme="dark"] .btn-shelf-load-more,
body.dark-mode .btn-shelf-load-more,
.dark .btn-shelf-load-more {
    background: rgba(99, 102, 241, 0.15);
    border-color: rgba(129, 140, 248, 0.35);
    color: #a5b4fc;
}
[data-theme="dark"] .btn-shelf-load-more:hover,
body.dark-mode .btn-shelf-load-more:hover,
.dark .btn-shelf-load-more:hover {
    background: linear-gradient(135deg, #6366f1, #4f46e5);
    color: #ffffff;
}
@keyframes fadeInCard {
    from {
        opacity: 0;
        transform: translateY(14px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.fade-in-game-card {
    animation: fadeInCard 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
</style>
@endsection
