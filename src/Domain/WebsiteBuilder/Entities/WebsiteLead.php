<?php

declare(strict_types=1);

namespace Domain\WebsiteBuilder\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $website_id
 * @property string|null $page_slug
 * @property string $customer_name
 * @property string|null $phone
 * @property string|null $email
 * @property string $message
 * @property string $status
 * @property string|null $ip_address
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Website $website
 */
class WebsiteLead extends Model
{
    protected $table = 'website_leads';

    protected $fillable = [
        'website_id',
        'page_slug',
        'customer_name',
        'phone',
        'email',
        'message',
        'status',
        'ip_address',
    ];

    /**
     * @return BelongsTo<Website, $this>
     */
    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class, 'website_id');
    }
}
