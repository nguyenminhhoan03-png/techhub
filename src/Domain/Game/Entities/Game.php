<?php

declare(strict_types=1);

namespace Domain\Game\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

/**
 * @property int $id
 * @property int $category_id
 * @property string $slug
 * @property string $name
 * @property string $summary
 * @property string|null $description_markdown
 * @property string|null $thumbnail_url
 * @property string $engine_path
 * @property string $difficulty
 * @property string|null $controls_hint
 * @property int $play_count
 * @property bool $is_active
 * @property bool $is_featured
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property GameCategory $category
 */
class Game extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'games';

    protected $fillable = [
        'category_id',
        'slug',
        'name',
        'summary',
        'description_markdown',
        'thumbnail_url',
        'engine_path',
        'difficulty',
        'controls_hint',
        'play_count',
        'is_active',
        'is_featured',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'play_count'  => 'integer',
        'is_active'   => 'boolean',
        'is_featured' => 'boolean',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(GameCategory::class, 'category_id');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function getDisplayNameAttribute(): string
    {
        $key = 'games.' . $this->slug . '.name';
        return \Illuminate\Support\Facades\Lang::has($key) ? __($key) : $this->name;
    }

    public function getDisplaySummaryAttribute(): string
    {
        $key = 'games.' . $this->slug . '.summary';
        return \Illuminate\Support\Facades\Lang::has($key) ? __($key) : $this->summary;
    }

    public function getDisplayControlsHintAttribute(): ?string
    {
        $key = 'games.' . $this->slug . '.controls_hint';
        return \Illuminate\Support\Facades\Lang::has($key) ? __($key) : $this->controls_hint;
    }

    public function getDifficultyLabelAttribute(): string
    {
        $isEn = app()->getLocale() === 'en';
        return match ($this->difficulty) {
            'easy'   => $isEn ? 'Easy' : 'Dễ',
            'medium' => $isEn ? 'Medium' : 'Trung Bình',
            'hard'   => $isEn ? 'Hard' : 'Khó',
            default  => $isEn ? 'Easy' : 'Dễ',
        };
    }

    public function getDifficultyColorAttribute(): string
    {
        return match ($this->difficulty) {
            'easy'   => '#059669',
            'medium' => '#d97706',
            'hard'   => '#e11d48',
            default  => '#059669',
        };
    }

    public function incrementPlayCount(): void
    {
        $this->increment('play_count');
    }

    protected static function booted(): void
    {
        static::created(function (Game $game): void {
            if ($game->is_active) {
                Cache::forget('games:category_counts');
            }
        });

        static::deleted(function (Game $game): void {
            Cache::forget('games:category_counts');
            Cache::forget("games:detail:{$game->slug}");
            Cache::forget('games:featured_spotlight_4');
        });

        static::restored(function (Game $game): void {
            Cache::forget('games:category_counts');
            Cache::forget("games:detail:{$game->slug}");
            Cache::forget('games:featured_spotlight_4');
        });

        static::updated(function (Game $game): void {
            if ($game->wasChanged(['is_active', 'category_id'])) {
                Cache::forget('games:category_counts');
            }

            Cache::forget("games:detail:{$game->slug}");
            if ($game->wasChanged('slug')) {
                Cache::forget("games:detail:{$game->getOriginal('slug')}");
            }
            if ($game->wasChanged(['is_featured', 'is_active'])) {
                Cache::forget('games:featured_spotlight_4');
            }
        });
    }
}
