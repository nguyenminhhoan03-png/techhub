<?php

declare(strict_types=1);

use Domain\Showcase\Entities\ShowcaseProduct;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Seed 3 flagship full-stack Laravel website templates (VALENZO, Nha Khoa AURA, Azure Voyage)
     * with real desktop screenshots and placeholder subdomain demo URLs for later Docker/Traefik wiring.
     */
    public function up(): void
    {
        if (! Schema::hasTable('showcase_products')) {
            return;
        }

        $templates = [
            [
                'slug'                => 'valenzo-menswear-thoi-trang-nam-cao-cap',
                'name'                => 'VALENZO Menswear — Website Bán Hàng Thời Trang Nam Cao Cấp & Admin CMS',
                'product_type'        => 'website_template',
                'category'            => 'Website',
                'badge_text'          => 'FULL E-COMMERCE',
                'tech_stack'          => ['Laravel 12', 'Blade UI', 'SQLite / MySQL', 'Admin CMS'],
                'price_from'          => 2500000,
                'pricing_note'        => 'Bao gồm trọn bộ Source Code + Database + Trang Quản Trị Admin CMS',
                'demo_url'            => 'https://valenzo.muabanwebsite.io.vn',
                'video_url'           => null,
                'thumbnail_url'       => '/images/products/valenzo-menswear.png',
                'packages'            => [
                    [
                        'name'        => 'Gói Source Code Hoàn Chỉnh + Tài Liệu Cài Đặt',
                        'price'       => 2500000,
                        'description' => 'Bàn giao toàn bộ mã nguồn Laravel Storefront + Admin CMS + CSDL mẫu & hướng dẫn chạy Docker/VPS.',
                    ],
                    [
                        'name'        => 'Gói Triển Khai Trọn Gói Lên VPS & Gắn Tên Miền Riêng',
                        'price'       => 3800000,
                        'description' => 'Cài đặt hoàn chỉnh trên server riêng, cấu hình SSL HTTPS, đổi logo thương hiệu & hướng dẫn vận hành 1-1.',
                    ],
                    [
                        'name'        => 'Tùy Biến Giao Diện & Tích Hợp Cổng Thanh Toán Theo Yêu Cầu',
                        'price'       => 0,
                        'description' => 'Thiết kế riêng theo nhận diện thương hiệu và kết nối VNPay, MoMo hoặc vận chuyển GHN/GHTK.',
                    ],
                ],
                'features'            => [
                    'Giao diện Editorial Luxury tương phản đen–trắng chuẩn flagship: Hero Slider, Flash Sale Countdown, Bộ lọc bộ sưu tập, Chi tiết sản phẩm chọn Màu × Size.',
                    'Giỏ hàng thông minh, kiểm tra Voucher từ Database (`VALENZO10`, `VIP200K`), tính giá phía server và tự động trừ tồn kho theo biến thể.',
                    'Cổng thành viên VALENZO Privé (`/login`, `/register`, `/account`) tích điểm, lưu lịch sử đơn hàng và tra cứu vận đơn 4 bước.',
                    'Trang Quản Trị `/admin` đầy đủ: Dashboard doanh thu, xử lý đơn hàng (tự hoàn kho khi hủy), sửa tồn kho biến thể, Voucher, Banner, Review & Showroom.',
                ],
                'license_terms'       => 'Khách hàng được quyền sở hữu và sử dụng mã nguồn cho website kinh doanh cá nhân hoặc doanh nghiệp; không chia sẻ công khai mã nguồn gốc.',
                'compliance_notice'   => 'Hỗ trợ triển khai cho các thương hiệu và cửa hàng thời trang kinh doanh hợp pháp.',
                'summary'             => 'Mẫu website thương mại điện tử thời trang nam cao cấp full-stack Laravel: Giỏ hàng biến thể Màu × Size, kiểm tra tồn kho thực tế, Voucher, Tài khoản thành viên & Admin CMS.',
                'description_markdown' => "## 👔 VALENZO Menswear — Full-Stack Luxury E-Commerce\n\nGiải pháp website bán hàng thời trang hoàn chỉnh từ giao diện Storefront cao cấp đến hệ thống vận hành đơn hàng & kho biến thể.\n\n### ✨ Phân Hệ Nghiệp Vụ Đầy Đủ\n- **Storefront:** Trang chủ Hero Slider, Flash Sale đếm ngược, trang Bộ sưu tập có bộ lọc, trang Chi tiết sản phẩm chọn Màu × Size + Gallery.\n- **Giỏ hàng & Thanh toán:** Áp mã Voucher kiểm tra từ DB, tính tiền chống sửa giá client, trừ tồn kho từng biến thể.\n- **Tài khoản thành viên (`/account`) & Tra cứu đơn (`/orders/track`).**\n- **Admin CMS (`/admin`):** Dashboard KPIs, Đơn hàng, Sản phẩm & Tồn kho biến thể, Voucher, Banner, Đánh giá, Showroom.",
                'zalo_contact'        => '0866655803',
                'telegram_contact'    => 'https://t.me/hoannm',
                'is_featured'         => true,
                'is_active'           => true,
                'sort_order'          => 2,
                'meta_title'          => 'VALENZO Menswear — Mẫu Website Thời Trang Nam Cao Cấp Full-Stack | TechHub',
                'meta_description'    => 'Mẫu website bán hàng thời trang Laravel đầy đủ giỏ hàng, tồn kho biến thể, voucher, tài khoản thành viên và Admin CMS.',
            ],
            [
                'slug'                => 'nha-khoa-aura-dat-lich-kham-chuan-y-khoa',
                'name'                => 'Nha Khoa AURA — Website Phòng Khám Nha Khoa, Bảng Giá Trả Góp & Đặt Lịch Hẹn',
                'product_type'        => 'website_template',
                'category'            => 'Website',
                'badge_text'          => 'BOOKING Y KHOA',
                'tech_stack'          => ['Laravel 13', 'Blade UI', 'SQLite / MySQL', 'Admin CMS'],
                'price_from'          => 2200000,
                'pricing_note'        => 'Bao gồm trọn bộ Source Code + Bảng giá trả góp + Admin quản lý lịch hẹn',
                'demo_url'            => 'https://nhakhoa.muabanwebsite.io.vn',
                'video_url'           => null,
                'thumbnail_url'       => '/images/products/aura-dental.png',
                'packages'            => [
                    [
                        'name'        => 'Gói Source Code Hoàn Chỉnh + Tài Liệu Cài Đặt',
                        'price'       => 2200000,
                        'description' => 'Bàn giao full source Laravel + Database phòng khám, dịch vụ, bác sĩ, bảng giá & Admin CMS.',
                    ],
                    [
                        'name'        => 'Gói Triển Khai Trọn Gói Lên VPS & Gắn Tên Miền Riêng',
                        'price'       => 3500000,
                        'description' => 'Triển khai live trên server, cấu hình SSL, nhập sẵn thông tin chi nhánh/bác sĩ của phòng khám.',
                    ],
                    [
                        'name'        => 'Tùy Biến Chuyên Khoa & Tích Hợp Zalo OA / SMS Nhắc Lịch',
                        'price'       => 0,
                        'description' => 'Mở rộng theo chuỗi phòng khám, thẩm mỹ viện hoặc phòng khám đa khoa theo yêu cầu.',
                    ],
                ],
                'features'            => [
                    'Giao diện chuẩn y khoa uy tín (Navy #0A3D6E & Medical Blue #00529B), thanh trượt so sánh nụ cười Trước/Sau tương tác trực tiếp.',
                    'Trang Bảng giá phân nhóm có Mục lục thu gọn kèm **Công cụ tính Trả góp 0% lãi suất** theo số tháng ngay trên trang.',
                    'Hệ thống Chi nhánh lọc 2 cấp Tỉnh/Thành ➔ Quận/Huyện; Trang Đội ngũ Bác sĩ lọc theo chuyên khoa & đặt hẹn trực tiếp theo bác sĩ.',
                    'Đặt lịch hẹn (`/dat-lich-hen`), Tra cứu lịch hẹn 3 bước, Hồ sơ bệnh nhân AURA Care (`/account`) và Admin CMS điều phối lịch hẹn (`/admin`).',
                ],
                'license_terms'       => 'Khách hàng được quyền sử dụng mã nguồn cho phòng khám hoặc chuỗi nha khoa/thẩm mỹ viện của mình; không bán lại source gốc.',
                'compliance_notice'   => 'Phù hợp cho phòng khám nha khoa, thẩm mỹ viện, phòng khám chuyên khoa hoạt động hợp pháp.',
                'summary'             => 'Mẫu website nha khoa & thẩm mỹ viện chuẩn y khoa: Thanh trượt Before/After, Bảng giá + Máy tính trả góp 0%, Lọc chi nhánh 2 cấp, Đặt lịch hẹn theo bác sĩ & Admin CMS.',
                'description_markdown' => "## 🦷 Nha Khoa AURA — Website Phòng Khám & Đặt Lịch Hẹn\n\nThiết kế chuyên biệt cho phòng khám nha khoa, thẩm mỹ viện với tỷ lệ chuyển đổi lịch hẹn cao.\n\n### ✨ Tính Năng Nổi Bật\n- **Trải nghiệm Y khoa tin cậy:** Thống kê năng lực phòng khám, đội ngũ bác sĩ chuyên khoa, bài viết chuyên môn có Mục lục thu gọn.\n- **Công cụ chuyển đổi mạnh:** Thanh trượt Trước/Sau, Công cụ tính trả góp 0%, Thanh hỗ trợ trực tuyến nổi, Đặt hẹn chọn Chi nhánh + Bác sĩ + Khung giờ.\n- **Admin CMS (`/admin`):** Quản lý Lịch hẹn, Dịch vụ điều trị, Bảng giá niêm yết, Bác sĩ, Phòng khám và Bài viết.",
                'zalo_contact'        => '0866655803',
                'telegram_contact'    => 'https://t.me/hoannm',
                'is_featured'         => true,
                'is_active'           => true,
                'sort_order'          => 3,
                'meta_title'          => 'Nha Khoa AURA — Mẫu Website Nha Khoa & Đặt Lịch Khám Chuẩn Y Khoa | TechHub',
                'meta_description'    => 'Mẫu website phòng khám nha khoa đầy đủ bảng giá trả góp 0%, lọc chi nhánh, đặt lịch hẹn theo bác sĩ và trang quản trị Admin CMS.',
            ],
            [
                'slug'                => 'azure-voyage-dat-du-thuyen-resort-5-sao',
                'name'                => 'Azure Voyage — Nền Tảng Đặt Du Thuyền Hạ Long & Resort Nghỉ Dưỡng 5 Sao',
                'product_type'        => 'website_template',
                'category'            => 'Website',
                'badge_text'          => 'BOOKING DU LỊCH',
                'tech_stack'          => ['Laravel 13', 'Blade UI', 'SQLite / MySQL', 'Admin CMS'],
                'price_from'          => 2800000,
                'pricing_note'        => 'Bao gồm trọn bộ Source Code + Bộ lọc đa tiện ích + Bảng chọn Cabin tính giá + Admin CMS',
                'demo_url'            => 'https://dulich.muabanwebsite.io.vn',
                'video_url'           => null,
                'thumbnail_url'       => '/images/products/azure-voyage.png',
                'packages'            => [
                    [
                        'name'        => 'Gói Source Code Hoàn Chỉnh + Tài Liệu Cài Đặt',
                        'price'       => 2800000,
                        'description' => 'Bàn giao toàn bộ source code hệ thống đặt du thuyền/resort + database mẫu & tài liệu vận hành.',
                    ],
                    [
                        'name'        => 'Gói Triển Khai Trọn Gói Lên VPS & Gắn Tên Miền Riêng',
                        'price'       => 4200000,
                        'description' => 'Cài đặt hoàn chỉnh trên VPS riêng, cấu hình SSL, tùy chỉnh hotline & dữ liệu tour ban đầu.',
                    ],
                    [
                        'name'        => 'Mở Rộng Đặt Vé Máy Bay / Tour Đa Điểm / Thanh Toán Online',
                        'price'       => 0,
                        'description' => 'Phát triển thêm module quản lý công nợ đại lý, xuất vé PDF hoặc thanh toán trực tuyến.',
                    ],
                ],
                'features'            => [
                    'Ngôn ngữ thiết kế Aqua Teal (`#77DADA`) hiện đại: thanh tìm kiếm nổi, thẻ đánh giá sao vàng, bộ chuyển testimonial tương tác theo tên khách.',
                    'Trang tìm kiếm Du thuyền (`/tim-du-thuyen`) & Khách sạn (`/tim-khach-san`) lọc kết hợp Hạng sao + Đa tiện ích + Khoảng giá + Sắp xếp.',
                    'Trang chi tiết tích hợp **Bảng chọn hạng Cabin/Phòng (`- 0 +` stepper)** tính tổng tiền theo thời gian thực và Modal Đặt chỗ tính giá an toàn phía server.',
                    'Quản lý tài khoản khách hàng (`/account`), Tra cứu mã đặt tour 3 bước (`/tra-cuu-dat-tour`) và Admin CMS (`/admin`) duyệt giữ chỗ & quản lý du thuyền.',
                ],
                'license_terms'       => 'Khách hàng được cấp quyền sử dụng mã nguồn cho công ty lữ hành, đại lý du lịch hoặc chuỗi resort/du thuyền của mình.',
                'compliance_notice'   => 'Phù hợp cho doanh nghiệp du lịch, đặt phòng khách sạn, villa và tour nghỉ dưỡng hợp pháp.',
                'summary'             => 'Mẫu website đặt du thuyền & resort 5 sao phong cách Mixivivu: Bộ lọc đa tiện ích, Chọn nhiều hạng cabin tính giá live, Modal đặt chỗ, Tra cứu booking & Admin CMS.',
                'description_markdown' => "## ⚓ Azure Voyage — Nền Tảng Đặt Du Thuyền & Resort 5 Sao\n\nThiết kế chuyên nghiệp cho công ty du lịch, đại lý du thuyền Hạ Long/Lan Hạ và hệ thống resort nghỉ dưỡng.\n\n### ✨ Tính Năng Trọng Tâm\n- **Tìm kiếm & Lọc thông minh:** Lọc theo điểm đến, khoảng giá, xếp hạng sao và hàng loạt tiện ích (Bể bơi, Ban công riêng, Kayak, Buffet...).\n- **Chọn Cabin & Đặt chỗ thực tế:** Tăng giảm số lượng từng hạng Suite, tính tổng tiền tức thì, chuyển sang Modal Đặt phòng lưu thẳng vào Database.\n- **Admin CMS (`/admin`):** Thống kê doanh thu đặt chỗ, duyệt/cập nhật trạng thái giữ phòng, thêm sửa du thuyền/resort, duyệt đánh giá & đăng blog du lịch.",
                'zalo_contact'        => '0866655803',
                'telegram_contact'    => 'https://t.me/hoannm',
                'is_featured'         => true,
                'is_active'           => true,
                'sort_order'          => 4,
                'meta_title'          => 'Azure Voyage — Mẫu Website Đặt Du Thuyền Hạ Long & Resort 5 Sao | TechHub',
                'meta_description'    => 'Mẫu website booking du thuyền và resort Laravel đầy đủ bộ lọc đa điều kiện, chọn cabin tính giá live, đặt tour và Admin CMS.',
            ],
        ];

        foreach ($templates as $tpl) {
            ShowcaseProduct::query()->updateOrCreate(
                ['slug' => $tpl['slug']],
                $tpl
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('showcase_products')) {
            ShowcaseProduct::query()->whereIn('slug', [
                'valenzo-menswear-thoi-trang-nam-cao-cap',
                'nha-khoa-aura-dat-lich-kham-chuan-y-khoa',
                'azure-voyage-dat-du-thuyen-resort-5-sao',
            ])->forceDelete();
        }
    }
};
