@php
    use Application\Setting\Services\SettingService;
    use Application\Ad\Services\AdService;

    $footerAd = AdService::getAdForSlot('footer_banner');
    $gaMeasurementId = SettingService::get('google_analytics_id', config('services.google.analytics_id', env('GOOGLE_ANALYTICS_ID', 'G-7TJK356QR4')));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @if(!empty($gaMeasurementId))
        {{-- Google tag (gtag.js) - Realtime Traffic Analytics --}}
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaMeasurementId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $gaMeasurementId }}');
        </script>
    @endif

    {{-- Favicon & App Icons --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#2563eb">

    {{-- Dynamic SEO Meta Tags --}}
    <title>@yield('meta_title', __('hero_title_1') . ' — TechHub')</title>
    <meta name="description" content="@yield('meta_description', __('hero_subtitle'))">
    <meta name="keywords" content="@yield('meta_keywords', 'mua bán website, thiết kế website chuẩn seo, source code laravel, phần mềm tiện ích, tài khoản ai, gemini pro 5tb, công cụ lập trình online, json formatter, jwt debugger, TechHub')">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">
    
    {{-- Hreflang Multi-Language Alternates --}}
    <link rel="alternate" hreflang="vi" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="en" href="{{ url()->current() }}?lang=en">
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">
    
    {{-- OpenGraph & Social Cards --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="TechHub">
    <meta property="og:locale" content="{{ app()->getLocale() === 'vi' ? 'vi_VN' : 'en_US' }}">
    <meta property="og:locale:alternate" content="{{ app()->getLocale() === 'vi' ? 'en_US' : 'vi_VN' }}">
    <meta property="og:title" content="@yield('meta_title', __('hero_title_1') . ' — TechHub')">
    <meta property="og:description" content="@yield('meta_description', __('hero_subtitle'))">
    <meta property="og:url" content="@yield('canonical_url', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/techhub-og.png'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="@yield('meta_title', 'TechHub')">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@TechHub">
    <meta name="twitter:title" content="@yield('meta_title', __('hero_title_1') . ' — TechHub')">
    <meta name="twitter:description" content="@yield('meta_description', __('hero_subtitle'))">
    <meta name="twitter:image" content="@yield('og_image', asset('images/techhub-og.png'))">
    
    {{-- Typography & Google Fonts (Non-blocking) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Outfit:wght@500;600;700;800&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    </noscript>
    
    {{-- Swiper.js Carousel CSS (Non-blocking) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    </noscript>

    {{-- Custom Design System Stylesheet --}}
    <link rel="stylesheet" href="{{ asset('css/techhub.css') }}?v={{ @filemtime(public_path('css/techhub.css')) ?: '2.0.1' }}">

    {{-- JSON-LD Structured Data Schema --}}
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "TechHub",
      "url": "{{ url('/') }}",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "{{ url('/tools') }}?search={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
    </script>

    {{-- Client-Side Multi-Language Bridge --}}
    @php
        $i18nData = [
            'processing' => __('processing'),
            'copied' => __('copied'),
            'copy_result' => __('copy_result'),
            'copy_failed' => app()->getLocale() === 'en' ? 'Copy failed' : 'Sao chép thất bại',
            'copy_empty' => app()->getLocale() === 'en' ? 'No content to copy!' : 'Không có nội dung để sao chép!',
            'copied_clipboard' => app()->getLocale() === 'en' ? 'Copied to clipboard!' : 'Đã sao chép vào bộ nhớ tạm (Clipboard)!',
            'image_invalid' => app()->getLocale() === 'en' ? 'Please select a valid image file (PNG, JPG, WEBP, GIF)' : 'Vui lòng chọn tệp hình ảnh hợp lệ (PNG, JPG, WEBP, GIF)',
            'image_loaded' => app()->getLocale() === 'en' ? 'Loaded image: ' : 'Đã tải ảnh: ',
            'sample_loaded' => app()->getLocale() === 'en' ? 'Sample data loaded!' : 'Đã nạp dữ liệu mẫu!',
            'exec_success' => app()->getLocale() === 'en' ? 'Executed successfully in :ms ms!' : 'Thực thi thành công trong :ms ms!',
            'network_error' => app()->getLocale() === 'en' ? 'Network error: ' : 'Lỗi kết nối mạng: ',
            'error_generic' => app()->getLocale() === 'en' ? 'An error occurred during processing.' : 'Lỗi trong quá trình xử lý.',
            'copy' => __('copy'),
            'copy_all' => __('copy_all'),
            'copy_code' => __('copy_code'),
            'copy_script' => __('copy_script'),
            'download' => __('download'),
            'downloaded' => app()->getLocale() === 'en' ? 'File downloaded: ' : 'Đã tải xuống tệp ',
        ];
    @endphp
    <script>
        window.__locale = "{{ app()->getLocale() }}";
        window.__i18n = {!! json_encode($i18nData, JSON_UNESCAPED_UNICODE) !!};
    </script>
    @stack('head')
    @stack('schema')
    @stack('schemas')
    @yield('head_extra')
</head>
<body>

    {{-- Global Top Navigation --}}
    <header class="header">
        <div class="container header-inner">
            <a href="{{ url('/') }}" class="logo-wrap">
                <div class="logo-icon" style="display: flex; align-items: center; justify-content: center;"><x-heroicon-s-bolt style="width: 20px; height: 20px;" /></div>
                <div class="logo-text">TECH<span style="color: var(--accent-cyan);">HUB</span></div>
                <span class="logo-badge">PRO</span>
            </a>

            {{-- Nav Menu (Desktop) --}}
            <nav class="nav-desktop">
                <ul class="nav-menu">
                    <li class="nav-dropdown">
                        <a href="{{ url('/tools') }}" class="nav-item-link nav-dropdown-trigger {{ (request()->is('tools*') && !request('category')) || request()->is('builder*') ? 'active' : '' }}">
                            <x-heroicon-s-bolt style="width: 14px; height: 14px; flex-shrink: 0;" />
                            <span>{{ __('tools_hub') }}</span>
                            <span class="nav-dropdown-caret" aria-hidden="true">▾</span>
                        </a>
                        <div class="nav-dropdown-menu">
                            <a href="{{ url('/tools') }}" class="nav-dropdown-item {{ request()->is('tools*') ? 'active' : '' }}">
                                <span class="nav-dropdown-icon">⚡</span>
                                <span>
                                    <strong>{{ __('tools_hub') }}</strong>
                                    <small>{{ app()->getLocale() === 'en' ? '37+ Dev, SEO & Media tools' : '37+ công cụ Dev, SEO & Ảnh' }}</small>
                                </span>
                            </a>
                            <a href="{{ auth()->check() ? route('builder.index') : route('builder.landing') }}" class="nav-dropdown-item {{ request()->is('builder*') || request()->is('website-builder*') ? 'active' : '' }}">
                                <span class="nav-dropdown-icon">🌐</span>
                                <span>
                                    <strong style="display: inline-flex; align-items: center; gap: 0.4rem;">
                                        <span>{{ __('builder_nav') }}</span>
                                        <span class="nav-dropdown-badge">{{ __('builder_nav_badge') }}</span>
                                    </strong>
                                    <small>{{ app()->getLocale() === 'en' ? 'Visual landing page builder' : 'Tạo landing page kéo thả' }}</small>
                                </span>
                            </a>
                        </div>
                    </li>
                    <li class="nav-dropdown">
                        <a href="{{ route('products.index') }}" class="nav-item-link nav-dropdown-trigger {{ request()->is('products*') || request()->is('services*') ? 'active' : '' }}">
                            <span style="font-size: 13px;">💼</span>
                            <span>{{ app()->getLocale() === 'en' ? 'Web & Tools' : 'Website & Tool' }}</span>
                            <span class="nav-dropdown-caret" aria-hidden="true">▾</span>
                        </a>
                        <div class="nav-dropdown-menu">
                            <a href="{{ route('products.index') }}" class="nav-dropdown-item {{ request()->is('products*') ? 'active' : '' }}">
                                <span class="nav-dropdown-icon">💼</span>
                                <span>
                                    <strong>{{ app()->getLocale() === 'en' ? 'Websites & Tools' : 'Website & Tool Sẵn Có' }}</strong>
                                    <small>{{ app()->getLocale() === 'en' ? 'Templates, source code & apps' : 'Website mẫu, source code & phần mềm' }}</small>
                                </span>
                            </a>
                            <a href="{{ route('services.index') }}" class="nav-dropdown-item {{ request()->is('services*') ? 'active' : '' }}">
                                <span class="nav-dropdown-icon">🛠️</span>
                                <span>
                                    <strong style="display: inline-flex; align-items: center; gap: 0.4rem;">
                                        <span>{{ app()->getLocale() === 'en' ? 'Custom Dev & IT Mentoring' : 'Nhận Thiết Kế Web & Hỗ Trợ Đồ Án' }}</span>
                                        <span class="nav-dropdown-badge">{{ app()->getLocale() === 'en' ? 'NEW' : 'MỚI' }}</span>
                                    </strong>
                                    <small>{{ app()->getLocale() === 'en' ? 'Custom apps, debugging & 1-1 mentoring' : 'Code theo yêu cầu, fix bug & mentor 1-1' }}</small>
                                </span>
                            </a>
                        </div>
                    </li>
                    <li><a href="{{ route('articles.index') }}" class="nav-item-link {{ request()->is('articles*') ? 'active' : '' }}"><x-heroicon-o-newspaper style="width: 14px; height: 14px; flex-shrink: 0;" /> <span>{{ __('articles') }}</span></a></li>
                    <li><a href="{{ route('games.index') }}" class="nav-item-link {{ request()->is('games*') ? 'active' : '' }}"><x-heroicon-o-puzzle-piece style="width: 14px; height: 14px; flex-shrink: 0;" /> <span>{{ __('games') }}</span></a></li>
                    <li><a href="{{ route('deals.index') }}" class="nav-item-link {{ request()->is('deals*') ? 'active' : '' }}"><span style="font-size: 13px;">🤖</span> <span>{{ app()->getLocale() === 'en' ? 'AI Accounts' : 'Tài Khoản AI' }}</span></a></li>
                </ul>
            </nav>

            {{-- Right Controls: Language Switcher, CTA & Mobile Toggle --}}
            <div class="header-right">
                
                {{-- Language Switcher (VI / EN) --}}
                <div class="lang-switcher header-lang-switcher" aria-label="Language switcher">
                    <a href="{{ route('lang.switch', 'vi') }}" class="lang-btn {{ app()->getLocale() === 'vi' ? 'active' : '' }}" title="Tiếng Việt">
                        <span>VI</span>
                    </a>
                    <a href="{{ route('lang.switch', 'en') }}" class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}" title="English">
                        <span>EN</span>
                    </a>
                </div>

                @auth
                    {{-- In-App Notification Bell --}}
                    <div style="position: relative; display: inline-block; flex-shrink: 0;" id="notif-menu-wrap">
                        <button type="button" id="btn-notif-bell" aria-label="Thông báo"
                                onclick="toggleNotifDropdown()"
                                style="position: relative; width: 36px; height: 36px; border-radius: 999px; border: 1px solid #cbd5e1; background: #ffffff; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; font-size: 1rem;">
                            <span>🔔</span>
                            <span id="notif-badge" style="display: none; position: absolute; top: -4px; right: -4px; min-width: 17px; height: 17px; padding: 0 4px; border-radius: 999px; background: #ef4444; color: #ffffff; font-size: 0.65rem; font-weight: 800; align-items: center; justify-content: center;">0</span>
                        </button>
                        <div id="notif-dropdown" style="display: none; position: absolute; right: 0; top: calc(100% + 8px); background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 12px 30px rgba(0,0,0,0.14); width: 310px; max-width: calc(100vw - 24px); z-index: 1001; overflow: hidden;">
                            <div style="padding: 0.75rem 1rem; border-bottom: 1px solid #f1f5f9; background: #f8fafc; display: flex; justify-content: space-between; align-items: center;">
                                <strong style="font-size: 0.88rem; color: #0f172a;">Thông báo</strong>
                                <button type="button" onclick="markAllNotifsRead()" style="border: none; background: transparent; color: #2563eb; font-size: 0.76rem; font-weight: 700; cursor: pointer;">Đánh dấu đã đọc</button>
                            </div>
                            <div id="notif-list" style="max-height: 300px; overflow-y: auto;">
                                <div style="padding: 1rem; text-align: center; font-size: 0.82rem; color: #64748b;">Đang tải...</div>
                            </div>
                        </div>
                    </div>

                    {{-- Logged in user menu --}}
                    <div class="header-user-wrap" id="user-menu-wrap">
                        <button type="button" class="header-user-trigger" aria-label="User menu" onclick="const dd = document.getElementById('user-menu-dropdown'); dd.style.display = dd.style.display === 'block' ? 'none' : 'block';">
                            <span class="header-user-avatar">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </span>
                            <span class="header-user-name">
                                {{ auth()->user()->name }}
                            </span>
                            <span class="header-user-caret">▼</span>
                        </button>

                        <div id="user-menu-dropdown" class="header-user-dropdown">
                            <div style="padding: 0.75rem 1rem; border-bottom: 1px solid #f1f5f9; background: #f8fafc;">
                                <div style="font-weight: 700; color: #0f172a; font-size: 0.88rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ auth()->user()->name }}</div>
                                <div style="font-size: 0.78rem; color: #64748b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ auth()->user()->email }}</div>
                            </div>
                            <div style="padding: 0.35rem 0;">
                                <a href="{{ route('builder.index') }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1rem; color: #334155; text-decoration: none; font-size: 0.88rem; font-weight: 600;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                                    <span>🌐</span> <span>{{ app()->getLocale() === 'en' ? 'My Websites' : 'Website của tôi' }}</span>
                                </a>
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1rem; color: #4338ca; text-decoration: none; font-size: 0.88rem; font-weight: 600;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                                        <span>🛡️</span> <span>{{ __('admin_portal') }}</span>
                                    </a>
                                @endif
                            </div>
                            <form action="{{ route('logout') }}" method="POST" style="margin: 0; padding: 0; border-top: 1px solid #f1f5f9;">
                                @csrf
                                <button type="submit" style="width: 100%; display: flex; align-items: center; gap: 0.5rem; padding: 0.65rem 1rem; color: #ef4444; border: none; background: transparent; cursor: pointer; font-size: 0.88rem; font-weight: 600; text-align: left;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='transparent'">
                                    <span>🚪</span> <span>{{ app()->getLocale() === 'en' ? 'Log Out' : 'Đăng xuất' }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="header-login-btn">
                        {{ app()->getLocale() === 'en' ? 'Log In' : 'Đăng Nhập' }}
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm header-cta-btn header-signup-btn">
                        {{ app()->getLocale() === 'en' ? 'Sign Up' : 'Đăng Ký' }}
                    </a>
                @endauth

                {{-- Mobile Menu Hamburger Button --}}
                <button type="button" id="btn-mobile-menu" class="btn-mobile-menu" aria-label="Toggle Menu" onclick="toggleMobileMenu()">
                    <x-heroicon-o-bars-3 id="icon-menu-open" style="width: 22px; height: 22px;" />
                    <x-heroicon-o-x-mark id="icon-menu-close" style="width: 22px; height: 22px; display: none;" />
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div id="mobile-menu-drawer" class="mobile-menu-drawer">
            <div class="container" style="padding: 1rem 1.25rem;">
                <ul class="mobile-nav-list">
                    <li>
                        <a href="{{ url('/tools') }}" class="mobile-nav-link {{ request()->is('tools*') && !request('category') ? 'active' : '' }}">
                            <x-heroicon-s-bolt style="width: 1.2em; height: 1.2em;" />
                            <span>{{ __('tools_hub') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('articles.index') }}" class="mobile-nav-link {{ request()->is('articles*') ? 'active' : '' }}">
                            <x-heroicon-o-newspaper style="width: 1.2em; height: 1.2em;" />
                            <span>{{ __('articles') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('games.index') }}" class="mobile-nav-link {{ request()->is('games*') ? 'active' : '' }}">
                            <x-heroicon-o-puzzle-piece style="width: 1.2em; height: 1.2em;" />
                            <span>🎮 {{ __('games') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}" class="mobile-nav-link {{ request()->is('products*') ? 'active' : '' }}" style="color: #2563eb; font-weight: 700;">
                            <span>💼</span>
                            <span>{{ app()->getLocale() === 'en' ? 'Websites & Tools' : 'Website & Tool' }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('services.index') }}" class="mobile-nav-link {{ request()->is('services*') ? 'active' : '' }}" style="color: #0f766e; font-weight: 700;">
                            <span>🛠️</span>
                            <span>{{ app()->getLocale() === 'en' ? 'Custom Dev & IT Mentoring' : 'Thiết Kế Web & Hỗ Trợ Đồ Án' }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('deals.index') }}" class="mobile-nav-link {{ request()->is('deals*') ? 'active' : '' }}">
                            <span>🤖</span>
                            <span>{{ app()->getLocale() === 'en' ? 'AI Accounts' : 'Tài Khoản AI' }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ auth()->check() ? route('builder.index') : route('builder.landing') }}" class="mobile-nav-link {{ request()->is('builder*') || request()->is('website-builder*') ? 'active' : '' }}" style="color: #38bdf8; font-weight: 700;">
                            <span>🌐</span>
                            <span>{{ __('builder_nav') }} ({{ __('builder_nav_badge') }})</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/tools?category=developer') }}" class="mobile-nav-link {{ request('category') === 'developer' ? 'active' : '' }}">
                            <x-heroicon-o-code-bracket style="width: 1.2em; height: 1.2em;" />
                            <span>{{ __('developer') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/tools?category=seo') }}" class="mobile-nav-link {{ request('category') === 'seo' ? 'active' : '' }}">
                            <x-heroicon-o-globe-alt style="width: 1.2em; height: 1.2em;" />
                            <span>{{ __('seo') }}</span>
                        </a>
                    </li>
                    @if(auth()->check() && auth()->user()?->role === 'admin')
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="mobile-nav-link" style="color: var(--accent-indigo);">
                                <x-heroicon-s-shield-check style="width: 1.2em; height: 1.2em;" />
                                <span>{{ __('admin_portal') }}</span>
                            </a>
                        </li>
                    @endif
                    @auth
                        <li style="padding-top: 0.75rem; border-top: 1px solid var(--border-subtle); margin-top: 0.5rem;">
                            <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                                <span>👤</span> <span>{{ app()->getLocale() === 'vi' ? 'Tài khoản:' : 'Account:' }} <strong style="color: var(--text-main);">{{ auth()->user()->name }}</strong></span>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="mobile-nav-link" style="width: 100%; border: none; background: transparent; color: #ef4444; cursor: pointer; text-align: left; padding: 0.5rem 0; font-weight: 700;">
                                    <span>🚪 {{ app()->getLocale() === 'en' ? 'Log Out' : 'Đăng xuất' }}</span>
                                </button>
                            </form>
                        </li>
                    @else
                        <li style="padding-top: 0.75rem; border-top: 1px solid var(--border-subtle); margin-top: 0.5rem; display: flex; gap: 0.75rem;">
                            <a href="{{ route('login') }}" class="btn btn-sm" style="flex: 1; text-align: center; border: 1px solid var(--border-subtle); color: var(--text-main); font-weight: 700; text-decoration: none; padding: 0.6rem; border-radius: 8px;">
                                {{ app()->getLocale() === 'en' ? 'Log In' : 'Đăng Nhập' }}
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-primary btn-sm" style="flex: 1; text-align: center; font-weight: 800; text-decoration: none; padding: 0.6rem; border-radius: 8px;">
                                {{ app()->getLocale() === 'en' ? 'Sign Up' : 'Đăng Ký' }}
                            </a>
                        </li>
                    @endauth
                    <li style="padding-top: 0.75rem; border-top: 1px solid var(--border-subtle); margin-top: 0.5rem; display: flex; align-items: center; justify-content: space-between;">
                        <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">{{ app()->getLocale() === 'vi' ? 'Ngôn ngữ' : 'Language' }}</span>
                        <div class="lang-switcher">
                            <a href="{{ route('lang.switch', 'vi') }}" class="lang-btn {{ app()->getLocale() === 'vi' ? 'active' : '' }}" title="Tiếng Việt">
                                <span>VI</span>
                            </a>
                            <a href="{{ route('lang.switch', 'en') }}" class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}" title="English">
                                <span>EN</span>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    {{-- Main View Body --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer Banner Ad Slot --}}
    @if($footerAd && (($footerAd->type === 'custom_banner' && $footerAd->image_url) || $footerAd->raw_html))
        <div class="container" style="padding-bottom: 2rem;">
            <div style="border-radius: var(--radius-md); overflow: hidden; text-align: center;">
                @if($footerAd->type === 'custom_banner' && $footerAd->image_url)
                    <a href="{{ $footerAd->target_url ?: '#' }}" target="_blank" rel="nofollow sponsored">
                        <img src="{{ $footerAd->image_url }}" alt="{{ $footerAd->name }}" style="max-width: 100%; height: auto; border-radius: var(--radius-sm); display: block; margin: 0 auto;">
                    </a>
                @elseif($footerAd->raw_html)
                    {!! $footerAd->raw_html !!}
                @endif
            </div>
        </div>
    @endif

    {{-- Global Footer --}}
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="logo-wrap" style="margin-bottom: 1rem;">
                        <div class="logo-icon" style="width: 32px; height: 32px; font-size: 1rem; display: flex; align-items: center; justify-content: center;"><x-heroicon-s-bolt style="width: 18px; height: 18px;" /></div>
                        <div class="logo-text" style="font-size: 1.2rem;">TECH<span style="color: var(--accent-cyan);">HUB</span></div>
                    </div>
                    <p style="font-size: 0.9rem; line-height: 1.6; max-width: 320px;">
                        {{ __('footer_desc') }}
                    </p>
                </div>

                <div class="footer-col">
                    <h4>{{ __('developer') }}</h4>
                    <ul class="footer-links">
                        <li><a href="{{ url('/tools/json-formatter') }}">JSON Formatter</a></li>
                        <li><a href="{{ url('/tools/jwt-debugger') }}">JWT Debugger</a></li>
                        <li><a href="{{ url('/tools/regex-tester') }}">Regex Tester</a></li>
                        <li><a href="{{ url('/tools/hash-generator') }}">Hash Generator</a></li>
                        <li><a href="{{ url('/tools/base64-encode-decode') }}">Base64 Tool</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>{{ __('calculators') }} &amp; {{ __('image') }}</h4>
                    <ul class="footer-links">
                        <li><a href="{{ url('/tools/loan-calculator') }}">Loan Calculator (EMI)</a></li>
                        <li><a href="{{ url('/tools/percentage-calculator') }}">Percentage Calculator</a></li>
                        <li><a href="{{ url('/tools/bmi-calculator') }}">BMI &amp; Body Weight</a></li>
                        <li><a href="{{ url('/tools/image-color-extractor') }}">Color Palette Extractor</a></li>
                        <li><a href="{{ url('/tools/image-metadata-inspector') }}">EXIF Metadata</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>{{ app()->getLocale() === 'en' ? 'Legal & Support' : 'Pháp Lý & Hỗ Trợ' }}</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('products.index') }}">{{ app()->getLocale() === 'en' ? 'Websites & Tools' : 'Showcase Website & Tool' }}</a></li>
                        <li><a href="{{ route('services.index') }}">{{ app()->getLocale() === 'en' ? 'Custom Dev & IT Mentoring' : 'Thiết Kế Web & Hỗ Trợ Đồ Án' }}</a></li>
                        <li><a href="{{ auth()->check() ? route('builder.index') : route('builder.landing') }}">{{ __('builder_nav') }}</a></li>
                        <li><a href="{{ route('legal.about') }}">{{ app()->getLocale() === 'en' ? 'About & Contact' : 'Giới Thiệu & Liên Hệ' }}</a></li>
                        <li><a href="{{ route('legal.terms') }}">{{ app()->getLocale() === 'en' ? 'Terms of Use' : 'Điều Khoản Sử Dụng' }}</a></li>
                        <li><a href="{{ route('legal.privacy') }}">{{ app()->getLocale() === 'en' ? 'Privacy Policy' : 'Chính Sách Bảo Mật' }}</a></li>
                        <li><a href="{{ route('legal.warranty') }}">{{ app()->getLocale() === 'en' ? 'Delivery & Support' : 'Bàn Giao & Hỗ Trợ' }}</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom" style="display: flex; flex-direction: column; gap: 0.35rem; align-items: center; text-align: center;">
                <p>&copy; {{ date('Y') }} {{ __('copyright') }}</p>
                <p style="font-size: 0.78rem; color: var(--text-muted); margin: 0;">
                    Vận hành bởi Independent Developer • Trang giới thiệu sản phẩm &amp; tư vấn kỹ thuật (không tích hợp thanh toán trực tuyến).
                </p>
            </div>
        </div>
    </footer>

    {{-- Swiper.js Bundle --}}
    <script defer src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    {{-- Core Javascript --}}
    <script defer src="{{ asset('js/techhub.js') }}?v={{ @filemtime(public_path('js/techhub.js')) ?: '2.0.1' }}"></script>
    @stack('scripts')
    <script>
        document.addEventListener('click', function(e) {
            const userMenuWrap = document.getElementById('user-menu-wrap');
            const userMenuDropdown = document.getElementById('user-menu-dropdown');
            if (userMenuWrap && userMenuDropdown && !userMenuWrap.contains(e.target)) {
                userMenuDropdown.style.display = 'none';
            }
            const notifWrap = document.getElementById('notif-menu-wrap');
            const notifDropdown = document.getElementById('notif-dropdown');
            if (notifWrap && notifDropdown && !notifWrap.contains(e.target)) {
                notifDropdown.style.display = 'none';
            }
        });

        @auth
        function renderNotifications(data) {
            const badge = document.getElementById('notif-badge');
            const list = document.getElementById('notif-list');
            if (!badge || !list || !data) return;
            const count = Number(data.unread_count || 0);
            if (count > 0) {
                badge.textContent = count > 99 ? '99+' : String(count);
                badge.style.display = 'inline-flex';
            } else {
                badge.style.display = 'none';
            }
            const items = data.notifications || [];
            if (!items.length) {
                list.innerHTML = '<div style="padding: 1.2rem; text-align: center; font-size: 0.82rem; color: #64748b;">Chưa có thông báo nào.</div>';
                return;
            }
            list.innerHTML = items.map(n => {
                const bg = n.is_read ? '#ffffff' : '#eff6ff';
                const tag = n.action_url ? 'a' : 'div';
                const hrefAttr = n.action_url ? `href="${n.action_url}"` : '';
                return `<${tag} ${hrefAttr} style="display: block; padding: 0.7rem 1rem; border-bottom: 1px solid #f1f5f9; background: ${bg}; text-decoration: none; color: #0f172a;">
                    <div style="font-size: 0.82rem; font-weight: 700; margin-bottom: 0.15rem;">${n.title}</div>
                    ${n.body ? `<div style="font-size: 0.76rem; color: #475569; line-height: 1.4;">${n.body}</div>` : ''}
                    <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.2rem;">${n.created_at || ''}</div>
                </${tag}>`;
            }).join('');
        }

        function fetchNotifications() {
            fetch('/api/notifications', { headers: { 'Accept': 'application/json' } })
                .then(r => r.ok ? r.json() : null)
                .then(res => { if (res && res.success) renderNotifications(res.data); })
                .catch(() => {});
        }

        function toggleNotifDropdown() {
            const dd = document.getElementById('notif-dropdown');
            if (!dd) return;
            const open = dd.style.display === 'block';
            dd.style.display = open ? 'none' : 'block';
            if (!open) fetchNotifications();
        }

        function markAllNotifsRead() {
            fetch('/api/notifications/read-all', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            }).then(() => fetchNotifications()).catch(() => {});
        }

        document.addEventListener('DOMContentLoaded', fetchNotifications);
        @endauth
    </script>

    {{-- Adsterra Social Bar Network (Disabled by default for clean showcase) --}}
    @php
        $isSocialBarEnabled = filter_var(\Application\Setting\Services\SettingService::get('adsterra_social_bar_enabled', false), FILTER_VALIDATE_BOOLEAN);
        $adsterraSocialBarUrl = \Application\Setting\Services\SettingService::get('adsterra_social_bar_script', '');
    @endphp
    @if($isSocialBarEnabled && !empty($adsterraSocialBarUrl))
        <script src="{{ $adsterraSocialBarUrl }}"></script>
    @endif
</body>
</html>
