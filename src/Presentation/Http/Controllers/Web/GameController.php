<?php

declare(strict_types=1);

namespace Presentation\Http\Controllers\Web;

use Domain\Game\Repositories\GameRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

final class GameController
{
    public function __construct(
        private readonly GameRepositoryInterface $games,
    ) {}

    /**
     * Game listing portal with sidebar, search, and category sections.
     */
    public function index(Request $request): View
    {
        $categorySlug = $request->query('category');
        $search       = trim((string) $request->query('q', ''));
        $sort         = $request->query('sort', 'popular');
        $difficulty   = $request->query('difficulty');

        $categories    = $this->games->getCategories();
        $featuredGames = $this->games->getFeaturedGames(4);
        $viewAll       = $request->boolean('all') || $request->has('cursor');
        $games         = ($categorySlug || $search || $viewAll)
            ? $this->games->getPaginatedActive($categorySlug ?: null, $search ?: null, $sort, $difficulty ?: null, 18)
            : collect();

        $activeCategory = $categorySlug
            ? $categories->firstWhere('slug', $categorySlug)
            : null;

        $totalGamesCount = $categories->sum('games_count');

        // Fetch user's recently played games from Session
        $recentlyPlayed = collect();
        if (! $categorySlug && ! $search && ! $viewAll) {
            $recentIds = array_values(array_map('intval', (array) $request->session()->get('recent_games', [])));
            if (! empty($recentIds)) {
                $recentlyPlayed = \Domain\Game\Entities\Game::query()
                    ->select([
                        'id', 'category_id', 'slug', 'name', 'summary',
                        'thumbnail_url', 'difficulty', 'play_count', 'is_featured',
                    ])
                    ->whereIn('id', $recentIds)
                    ->where('is_active', true)
                    ->with('category')
                    ->get()
                    ->sortBy(fn($g) => array_search((int) $g->id, $recentIds, true))
                    ->values();
            }
        }

        return view('pages.games.index', compact(
            'games',
            'categories',
            'featuredGames',
            'recentlyPlayed',
            'activeCategory',
            'categorySlug',
            'search',
            'sort',
            'difficulty',
            'totalGamesCount'
        ));
    }

    /**
     * Asynchronously load next 8 games for a category shelf via Cursor Pagination.
     */
    public function loadMore(Request $request): \Illuminate\Http\JsonResponse
    {
        $categoryId = (int) $request->query('category_id');
        abort_if($categoryId <= 0, 400, 'Danh mục không hợp lệ.');

        $games = $this->games->getCategoryGamesCursor($categoryId, 8, $request->query('cursor'));
        $games->load('category');

        $html = '';
        foreach ($games as $game) {
            $html .= view('pages.games.partials.game_card', compact('game'))->render();
        }

        return response()->json([
            'success'     => true,
            'html'        => $html,
            'count'       => $games->count(),
            'has_more'    => $games->hasMorePages(),
            'next_cursor' => $games->nextCursor()?->encode(),
        ]);
    }

    /**
     * Individual game page (metadata + iframe embed).
     */
    public function show(string $slug): View
    {
        $game = Cache::remember("games:detail:{$slug}", 3600, fn() => $this->games->findBySlug($slug));

        abort_if($game === null, 404, 'Game không tồn tại.');

        $related = $this->games->getRelatedGames($game->category_id, $game->id, 4);

        $categories = $this->games->getCategories();

        return view('pages.games.show', compact('game', 'related', 'categories'));
    }

    /**
     * Increment play count and redirect back to game page.
     */
    public function play(string $slug, Request $request): RedirectResponse
    {
        $game = $this->games->findBySlug($slug);

        abort_if($game === null, 404);

        $this->games->incrementPlayCount($game);

        $recentIds = array_values(array_filter(
            array_map('intval', (array) $request->session()->get('recent_games', [])),
            fn (int $id): bool => $id !== (int) $game->id
        ));
        array_unshift($recentIds, (int) $game->id);
        $request->session()->put('recent_games', array_slice($recentIds, 0, 6));

        return redirect()->route('games.show', $slug);
    }
}
