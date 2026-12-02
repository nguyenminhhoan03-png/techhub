<?php

declare(strict_types=1);

namespace Database\Seeders;

use Domain\Deal\Entities\DigitalDeal;
use Illuminate\Database\Seeder;

class DigitalDealSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $deals = [
            [
                'slug'                => 'gemini-pro-5tb-antigravity-1-nam',
                'name'                => 'Nâng Cấp Google AI Pro (Gemini Pro + 5TB + Antigravity) — 12 Tháng | Bảo Hành Full',
                'category'            => 'Google AI',
                'badge_text'          => 'RIÊNG TƯ',
                'sub_badge'           => 'AI & CLOUD',
                'tags'                => ['gemini pro', '5tb cloud', 'antigravity'],
                'price'               => 50000,
                'original_price'      => null,
                'discount_percentage' => 0,
                'rating'              => 5.0,
                'rating_count'        => 0,
                'sold_count'          => 0,
                'stock_status'        => 'in_stock',
                'thumbnail_url'       => '/images/deals/gemini-pro-5tb.png',
                'variants'            => [
                    [
                        'name'       => '1 Slot Add Family trên Email Cá Nhân (12 Tháng)',
                        'price'      => 50000,
                        'is_default' => true,
                    ],
                    [
                        'name'       => 'Tài Khoản Quản Lý Nhóm Family 12 Tháng (Tự Thêm 5 Slot)',
                        'price'      => 139000,
                        'is_default' => false,
                    ],
                ],
                'commitments' => [
                    [
                        'icon'  => '✅',
                        'title' => 'Test trước, OK mới thanh toán',
                        'desc'  => 'Kích hoạt xong kiểm tra đầy đủ tính năng rồi mới thanh toán',
                    ],
                    [
                        'icon'  => '🔒',
                        'title' => 'Dữ liệu riêng tư',
                        'desc'  => 'Dùng trên email riêng, độc lập dữ liệu hoàn toàn',
                    ],
                    [
                        'icon'  => '🛡️',
                        'title' => 'Bảo hành full 12 tháng',
                        'desc'  => 'Xử lý lỗi, cấp lại slot mới hoặc hoàn phần còn lại nếu gián đoạn',
                    ],
                ],
                'summary' => 'Nâng cấp gói Google AI Pro (Gemini Pro + 5TB Google Drive + Antigravity) thời hạn 12 tháng trên email cá nhân hoặc cấp tài khoản quản lý Family riêng. Hỗ trợ nâng cấp test trước, kiểm tra OK mới thanh toán, bảo hành full 12 tháng.',
                'description_markdown' => "## 🌟 Chi Tiết Gói Google AI Pro (Gemini Pro + 5TB + Antigravity)\n\nGiải pháp tiết kiệm cho lập trình viên, sinh viên và người làm nội dung cần sử dụng Gemini Pro, dung lượng lưu trữ lớn và Antigravity.\n\n### 🚀 Quyền Lợi Sử Dụng:\n- **Gemini Pro:** Truy cập các mô hình AI mới, ngữ cảnh lớn, hỗ trợ lập trình và xử lý tài liệu.\n- **5TB Google Drive / Photos:** Lưu trữ dự án, dữ liệu và hình ảnh thoải mái trên tài khoản riêng.\n- **Antigravity / AI Studio:** Phù hợp cho nhu cầu học tập, nghiên cứu và phát triển phần mềm.\n- **Riêng tư độc lập:** File Drive, Gmail và lịch sử chat của từng thành viên hoàn toàn tách biệt, không ai xem được của nhau.\n\n---\n\n## 🛠️ Phân Loại 2 Gói Lựa Chọn\n\n1. **1 Slot Add Family trên Email Cá Nhân (50.000đ / 12 tháng)**\n   - Gửi địa chỉ Gmail của bạn để được mời tham gia nhóm Family có sẵn gói 5TB + Gemini Pro.\n   - Dữ liệu cá nhân hoàn toàn độc lập, dùng trực tiếp trên mail quen thuộc của bạn.\n\n2. **Tài Khoản Quản Lý Nhóm Family 12 Tháng — Tự Thêm 5 Slot (139.000đ / 12 tháng)**\n   - Cấp tài khoản quản lý nhóm Family riêng, bạn có thể tự mời thêm tối đa 5 email khác để dùng chung hoặc chia sẻ với bạn bè/người thân.\n\n---\n\n## 📋 Quy Trình Test Trước – Thanh Toán Sau & Bảo Hành Full 12 Tháng\n1. **Gửi thông tin:** Nhắn Zalo hoặc Telegram gửi địa chỉ Gmail cần nâng cấp (hoặc yêu cầu tài khoản quản lý Family).\n2. **Kích hoạt & Tự kiểm tra trước (5 – 15 phút):** Bạn nhận lời mời tham gia nhóm / tài khoản và **tự kiểm tra trực tiếp** đầy đủ tính năng (Gemini Pro, 5TB Google Drive, Antigravity) ngay trên máy của mình.\n3. **Kiểm tra OK mới thanh toán:** Xác nhận hoạt động ổn định rồi mới thanh toán — **không cần đặt cọc trước**.\n4. **Bảo hành full 12 tháng:** Xử lý sự cố nhanh, cấp lại slot mới hoặc hoàn tiền theo thời gian còn lại nếu không khắc phục được.\n\n> **Lưu ý:** Đây là dịch vụ chia sẻ gói nhóm Family độc lập bởi cá nhân, không phải đại lý ủy quyền chính thức của Google. Mọi nhãn hiệu thuộc quyền sở hữu của chủ sở hữu tương ứng.",
                'zalo_contact'        => '0866655803',
                'telegram_contact'    => 'https://t.me/hoannm',
                'is_featured'         => true,
                'is_active'           => true,
                'sort_order'          => 1,
                'meta_title'          => 'Nâng Cấp Google AI Pro (Gemini Pro + 5TB + Antigravity) 12 Tháng | Bảo Hành Full',
                'meta_description'    => 'Nâng cấp tài khoản AI: Google AI Pro (Gemini Pro + 5TB Cloud + Antigravity) 12 tháng từ 50.000đ. Dùng trên email cá nhân, dữ liệu riêng tư, bảo hành full 12 tháng.',
            ],
        ];

        // Xóa 2 sản phẩm mẫu cũ nếu có trong DB
        DigitalDeal::whereIn('slug', [
            'chatgpt-plus-team-chinh-chu',
            'claude-pro-sonnet-chinh-chu',
        ])->delete();

        foreach ($deals as $dealData) {
            DigitalDeal::updateOrCreate(
                ['slug' => $dealData['slug']],
                $dealData,
            );
        }
    }
}
