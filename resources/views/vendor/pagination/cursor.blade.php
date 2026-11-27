@if ($paginator->hasPages())
    @php
        $currentPage = max(1, (int) request('page_num', 1));
        $prevPage = max(1, $currentPage - 1);
        $nextPage = $currentPage + 1;

        $rawPrevUrl = $paginator->previousPageUrl();
        $prevUrl = null;
        if ($rawPrevUrl) {
            $prevUrl = str_contains($rawPrevUrl, 'page_num=')
                ? preg_replace('/([?&])page_num=\d+/', '$1page_num=' . $prevPage, $rawPrevUrl)
                : $rawPrevUrl . (str_contains($rawPrevUrl, '?') ? '&' : '?') . 'page_num=' . $prevPage;
        }

        $rawNextUrl = $paginator->nextPageUrl();
        $nextUrl = null;
        if ($rawNextUrl) {
            $nextUrl = str_contains($rawNextUrl, 'page_num=')
                ? preg_replace('/([?&])page_num=\d+/', '$1page_num=' . $nextPage, $rawNextUrl)
                : $rawNextUrl . (str_contains($rawNextUrl, '?') ? '&' : '?') . 'page_num=' . $nextPage;
        }
    @endphp

    <nav class="cursor-pagination-nav" role="navigation" aria-label="Pagination Navigation">
        <div class="cursor-pagination-dock">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="cursor-btn cursor-btn-prev disabled" aria-disabled="true" title="{{ app()->getLocale() === 'en' ? 'You are on the first page' : 'Bạn đang ở trang đầu tiên' }}">
                    <span class="cursor-btn-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </span>
                    <span class="cursor-btn-text">{{ app()->getLocale() === 'en' ? 'Previous' : 'Trang trước' }}</span>
                </span>
            @else
                <a href="{{ $prevUrl }}" rel="prev" class="cursor-btn cursor-btn-prev" title="{{ app()->getLocale() === 'en' ? 'Previous page' : 'Về trang trước' }}">
                    <span class="cursor-btn-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </span>
                    <span class="cursor-btn-text">{{ app()->getLocale() === 'en' ? 'Previous' : 'Trang trước' }}</span>
                </a>
            @endif

            {{-- Center Status Badge --}}
            <div class="cursor-pagination-badge" title="{{ app()->getLocale() === 'en' ? 'Ultra-fast Keyset Navigation' : 'Duyệt dữ liệu siêu tốc < 5ms' }}">
                <span class="cursor-pulse-dot"></span>
                <span class="cursor-badge-text">
                    {{ app()->getLocale() === 'en' ? 'Page ' . $currentPage : 'Trang ' . $currentPage }}
                </span>
                <span class="cursor-badge-sep">•</span>
                <span class="cursor-badge-count">
                    {{ $paginator->count() }} {{ app()->getLocale() === 'en' ? 'items' : 'mục' }}
                </span>
            </div>

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $nextUrl }}" rel="next" class="cursor-btn cursor-btn-next active-next" title="{{ app()->getLocale() === 'en' ? 'Next page' : 'Sang trang tiếp theo' }}">
                    <span class="cursor-btn-text">{{ app()->getLocale() === 'en' ? 'Next' : 'Trang sau' }}</span>
                    <span class="cursor-btn-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </span>
                </a>
            @else
                <span class="cursor-btn cursor-btn-next disabled" aria-disabled="true" title="{{ app()->getLocale() === 'en' ? 'No more pages' : 'Đã đến trang cuối cùng' }}">
                    <span class="cursor-btn-text">{{ app()->getLocale() === 'en' ? 'Next' : 'Trang sau' }}</span>
                    <span class="cursor-btn-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </span>
                </span>
            @endif
        </div>
    </nav>

    <style>
        .cursor-pagination-nav {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 2.5rem 0 1rem;
            width: 100%;
        }

        .cursor-pagination-dock {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.45rem 0.6rem;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 9999px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.07), 0 8px 10px -6px rgba(0, 0, 0, 0.03);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        [data-theme="dark"] .cursor-pagination-dock,
        body.dark-mode .cursor-pagination-dock,
        .dark .cursor-pagination-dock {
            background: rgba(15, 23, 42, 0.85);
            border-color: rgba(255, 255, 255, 0.12);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
        }

        .cursor-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.52rem 1.15rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 700;
            text-decoration: none;
            user-select: none;
            transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
            line-height: 1;
        }

        .cursor-btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease;
        }

        .cursor-btn-icon svg {
            width: 15px;
            height: 15px;
            stroke-width: 2.5;
        }

        /* Previous Button */
        .cursor-btn-prev {
            background: #ffffff;
            color: #334155;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .cursor-btn-prev:hover:not(.disabled) {
            background: #f8fafc;
            color: #4f46e5;
            border-color: #cbd5e1;
            transform: translateX(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.12);
        }

        [data-theme="dark"] .cursor-btn-prev,
        body.dark-mode .cursor-btn-prev,
        .dark .cursor-btn-prev {
            background: rgba(30, 41, 59, 0.7);
            color: #cbd5e1;
            border-color: rgba(255, 255, 255, 0.1);
        }

        [data-theme="dark"] .cursor-btn-prev:hover:not(.disabled),
        body.dark-mode .cursor-btn-prev:hover:not(.disabled),
        .dark .cursor-btn-prev:hover:not(.disabled) {
            background: rgba(51, 65, 85, 0.85);
            color: #818cf8;
            border-color: rgba(129, 140, 248, 0.35);
        }

        /* Next Button (Primary Accent) */
        .cursor-btn-next.active-next {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #ffffff;
            border: 1px solid transparent;
            box-shadow: 0 4px 14px rgba(99, 102, 241, 0.35);
        }

        .cursor-btn-next.active-next:hover {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            transform: translateX(2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.55);
            color: #ffffff;
        }

        /* Disabled State */
        .cursor-btn.disabled {
            opacity: 0.42;
            cursor: not-allowed;
            pointer-events: none;
            background: #f1f5f9;
            color: #94a3b8;
            border: 1px solid #e2e8f0;
            box-shadow: none !important;
            transform: none !important;
        }

        [data-theme="dark"] .cursor-btn.disabled,
        body.dark-mode .cursor-btn.disabled,
        .dark .cursor-btn.disabled {
            background: rgba(30, 41, 59, 0.35);
            color: #64748b;
            border-color: rgba(255, 255, 255, 0.05);
        }

        /* Center Status Badge */
        .cursor-pagination-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.38rem 0.85rem;
            background: rgba(99, 102, 241, 0.08);
            border: 1px solid rgba(99, 102, 241, 0.18);
            border-radius: 9999px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #4f46e5;
            user-select: none;
        }

        [data-theme="dark"] .cursor-pagination-badge,
        body.dark-mode .cursor-pagination-badge,
        .dark .cursor-pagination-badge {
            background: rgba(99, 102, 241, 0.15);
            border-color: rgba(129, 140, 248, 0.25);
            color: #a5b4fc;
        }

        .cursor-pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #10b981;
            display: inline-block;
            box-shadow: 0 0 0 rgba(16, 185, 129, 0.4);
            animation: pulseCursorDot 2s infinite;
        }

        .cursor-badge-sep {
            opacity: 0.5;
            font-size: 0.7rem;
        }

        .cursor-badge-count {
            color: #059669;
            font-weight: 800;
        }

        [data-theme="dark"] .cursor-badge-count,
        body.dark-mode .cursor-badge-count,
        .dark .cursor-badge-count {
            color: #34d399;
        }

        @keyframes pulseCursorDot {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }
            70% {
                transform: scale(1);
                box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
            }
            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        @media (max-width: 640px) {
            .cursor-pagination-dock {
                gap: 0.4rem;
                padding: 0.35rem 0.5rem;
            }
            .cursor-btn {
                padding: 0.48rem 0.85rem;
                font-size: 0.82rem;
            }
            .cursor-pagination-badge {
                padding: 0.3rem 0.6rem;
                font-size: 0.72rem;
            }
        }
    </style>

    <script>
    (function() {
        if (window.__techhub_cursor_spa_registered) return;
        window.__techhub_cursor_spa_registered = true;

        async function loadPage(targetUrl, pushState = true) {
            const nav = document.querySelector('.cursor-pagination-nav');
            const grid = findGridForNav(nav);
            if (!grid) {
                window.location.href = targetUrl;
                return;
            }

            // Smooth fade transition
            grid.style.transition = 'opacity 0.2s ease, transform 0.2s ease';
            grid.style.opacity = '0.35';
            grid.style.pointerEvents = 'none';
            if (nav) {
                nav.style.opacity = '0.6';
                nav.style.pointerEvents = 'none';
            }

            try {
                const res = await fetch(targetUrl, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) throw new Error('Network error');

                const html = await res.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                const newNav = doc.querySelector('.cursor-pagination-nav');
                const newGrid = findGridForNav(newNav || doc);

                if (newGrid && grid) {
                    grid.innerHTML = newGrid.innerHTML;
                }

                const currentNav = document.querySelector('.cursor-pagination-nav');
                if (newNav && currentNav) {
                    currentNav.outerHTML = newNav.outerHTML;
                } else if (!newNav && currentNav) {
                    currentNav.remove();
                }

                if (pushState) {
                    window.history.pushState({ path: targetUrl }, '', targetUrl);
                }

                // Smooth scroll up to top of grid if scrolled past
                const rect = grid.getBoundingClientRect();
                if (rect.top < 60) {
                    window.scrollTo({
                        top: window.scrollY + rect.top - 80,
                        behavior: 'smooth'
                    });
                }

                // Fire event for any tooltips or animations to re-initialize
                window.dispatchEvent(new CustomEvent('techhub:page-swapped', { detail: { url: targetUrl } }));
            } catch (err) {
                console.error('SPA pagination error, falling back to standard navigation:', err);
                window.location.href = targetUrl;
            } finally {
                grid.style.opacity = '1';
                grid.style.pointerEvents = '';
                const activeNav = document.querySelector('.cursor-pagination-nav');
                if (activeNav) {
                    activeNav.style.opacity = '1';
                    activeNav.style.pointerEvents = '';
                }
            }
        }

        document.addEventListener('click', function(e) {
            const link = e.target.closest('.cursor-pagination-dock a.cursor-btn');
            if (!link || link.classList.contains('disabled')) return;
            e.preventDefault();
            loadPage(link.href, true);
        });

        window.addEventListener('popstate', function() {
            loadPage(window.location.href, false);
        });

        function findGridForNav(navElement) {
            const selectors = '.articles-grid, .deals-grid, .grid-cards, .games-grid, .admin-table-wrap, table';
            if (navElement) {
                let prev = navElement.parentElement ? navElement.parentElement.previousElementSibling : navElement.previousElementSibling;
                while (prev) {
                    if (prev.matches(selectors)) return prev;
                    const found = prev.querySelector(selectors);
                    if (found) return found;
                    prev = prev.previousElementSibling;
                }
                const container = navElement.closest('section') || navElement.closest('.container') || navElement.closest('main') || document.body;
                if (container) {
                    const found = container.querySelector(selectors);
                    if (found) return found;
                }
            }
            return document.querySelector(selectors);
        }
    })();
    </script>
@endif

