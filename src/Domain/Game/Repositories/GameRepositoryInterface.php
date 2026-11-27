<?php

declare(strict_types=1);

namespace Domain\Game\Repositories;

use Domain\Game\Entities\Game;
use Domain\Game\Entities\GameCategory;
use Illuminate\Database\Eloquent\Collection;

interface GameRepositoryInterface
{
    /** @return Collection<GameCategory> */
    public function getCategories(): Collection;

    /** @return Collection<Game> */
    public function getFeaturedGames(int $limit = 4): Collection;

    /** @return Collection<Game> */
    public function getAllActive(?string $categorySlug = null, ?string $search = null, ?string $sort = null, ?string $difficulty = null): Collection;

    public function getPaginatedActive(?string $categorySlug = null, ?string $search = null, ?string $sort = null, ?string $difficulty = null, int $perPage = 18): \Illuminate\Contracts\Pagination\CursorPaginator;

    public function findBySlug(string $slug): ?Game;

    public function getCategoryGamesCursor(int $categoryId, int $limit = 8, ?string $cursor = null): \Illuminate\Contracts\Pagination\CursorPaginator;

    /** @return Collection<Game> */
    public function getRelatedGames(int $categoryId, int $excludeGameId, int $limit = 4): Collection;

    public function incrementPlayCount(Game $game): void;
}
