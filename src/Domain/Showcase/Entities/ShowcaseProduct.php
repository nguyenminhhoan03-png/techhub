<?php

declare(strict_types=1);

namespace Domain\Showcase\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * @property int $id
 * @property string $slug
 * @property string $name
 * @property string $product_type
 * @property string $category
 * @property string|null $badge_text
 * @property array<int, string>|null $tech_stack
 * @property int $price_from
 * @property string|null $pricing_note
 * @property string|null $demo_url
 * @property string|null $video_url
 * @property string|null $thumbnail_url
 * @property array<int, array{name: string, price: int, description?: string}>|null $packages
 * @property array<int, string>|null $features
 * @property string|null $license_terms
 * @property string|null $compliance_notice
 * @property string|null $summary
 * @property string|null $description_markdown
 * @property string|null $zalo_contact
 * @property string|null $telegram_contact
 * @property bool $is_featured
 * @property bool $is_active
 * @property int $sort_order
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property-read string $formatted_price_from
 * @property-read string $type_label
 * @property-read string $zalo_url
 * @property-read string $telegram_url
 * @property-read string|null $local_demo_slug
 */
class ShowcaseProduct extends Model
{
    use HasFactory;
    use SoftDeletes;

    /** @var array<string, string> */
    public const TYPES = [
        'website_template' => 'Website Mẫu & Source Code',
        'desktop_tool'     => 'Phần Mềm & Tool Desktop',
        'source_code'      => 'Source Code / Script',
        'custom_service'   => 'Thiết Kế & Code Theo Yêu Cầu',
    ];

    protected $table = 'showcase_products';

    protected $fillable = [
        'slug',
        'name',
        'product_type',
        'category',
        'badge_text',
        'tech_stack',
        'price_from',
        'pricing_note',
        'demo_url',
        'video_url',
        'thumbnail_url',
        'packages',
        'features',
        'license_terms',
        'compliance_notice',
        'summary',
        'description_markdown',
        'zalo_contact',
        'telegram_contact',
        'is_featured',
        'is_active',
        'sort_order',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'tech_stack'  => 'array',
        'packages'    => 'array',
        'features'    => 'array',
        'price_from'  => 'integer',
        'is_featured' => 'boolean',
        'is_active'   => 'boolean',
        'sort_order'  => 'integer',
    ];

    /**
     * @return HasMany<ProductInquiry, $this>
     */
    public function inquiries(): HasMany
    {
        return $this->hasMany(ProductInquiry::class, 'showcase_product_id');
    }

    public function getFormattedPriceFromAttribute(): string
    {
        if ($this->price_from <= 0) {
            return 'Liên hệ báo giá';
        }

        return number_format($this->price_from, 0, ',', '.') . '₫';
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->product_type] ?? $this->category;
    }

    public function getZaloUrlAttribute(): string
    {
        $phone = preg_replace('/[^0-9]/', '', (string) ($this->zalo_contact ?: '0866655803'));

        return 'https://zalo.me/' . $phone;
    }

    public function getTelegramUrlAttribute(): string
    {
        $tele = trim((string) ($this->telegram_contact ?: 'https://t.me/hoannm'));
        if (! str_starts_with($tele, 'http')) {
            $tele = 'https://t.me/' . ltrim($tele, '@');
        }

        return $tele;
    }

    public function getLocalDemoSlugAttribute(): ?string
    {
        $raw = trim((string) $this->demo_url);
        if ('' === $raw) {
            return null;
        }

        $path = (string) (parse_url($raw, PHP_URL_PATH) ?: $raw);
        if (preg_match('#^/(?:demo|demos)/([a-z0-9\-]+)/?$#', $path, $matches) !== 1) {
            return null;
        }

        $slug = $matches[1];

        return is_file(public_path("demos/{$slug}/index.html")) ? $slug : null;
    }

    public static function booted(): void
    {
        static::saved(function (self $product): void {
            $product->forgetCache();
        });
        static::deleted(function (self $product): void {
            $product->forgetCache();
        });
    }

    protected function forgetCache(): void
    {
        Cache::forget('showcase:categories_active');
        Cache::forget("showcase:detail:{$this->slug}");
    }
}
