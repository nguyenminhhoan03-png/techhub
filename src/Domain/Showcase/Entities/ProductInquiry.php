<?php

declare(strict_types=1);

namespace Domain\Showcase\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $showcase_product_id
 * @property string|null $product_name
 * @property string|null $selected_package
 * @property string $customer_name
 * @property string $contact_channel
 * @property string $contact_value
 * @property string|null $budget_range
 * @property string $message
 * @property string $status
 * @property string|null $admin_note
 * @property string|null $ip_address
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class ProductInquiry extends Model
{
    use HasFactory;

    /** @var array<string, string> */
    public const STATUSES = [
        'new'       => 'Mới nhận',
        'contacted' => 'Đã liên hệ',
        'quoted'    => 'Đã báo giá',
        'closed'    => 'Hoàn tất / Đóng',
    ];

    /** @var array<string, string> */
    public const CHANNELS = [
        'zalo'     => 'Zalo',
        'telegram' => 'Telegram',
        'email'    => 'Email',
        'phone'    => 'Điện thoại',
    ];

    protected $table = 'product_inquiries';

    protected $fillable = [
        'showcase_product_id',
        'product_name',
        'selected_package',
        'customer_name',
        'contact_channel',
        'contact_value',
        'budget_range',
        'message',
        'status',
        'admin_note',
        'ip_address',
    ];

    /**
     * @return BelongsTo<ShowcaseProduct, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(ShowcaseProduct::class, 'showcase_product_id');
    }
}
