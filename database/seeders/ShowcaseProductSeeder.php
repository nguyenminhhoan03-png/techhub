<?php

declare(strict_types=1);

namespace Database\Seeders;

use Domain\Showcase\Entities\ShowcaseProduct;
use Illuminate\Database\Seeder;

class ShowcaseProductSeeder extends Seeder
{
    /**
     * Seed clean showcase entries for Website, ToolFB Studio, and VideoFlow Studio.
     */
    public function run(): void
    {
        $products = [
            [
                'slug'                => 'website-ban-hang-thoi-trang-novawear',
                'name'                => 'NovaWear Store — Mẫu Website Bán Hàng Thời Trang Full Logic & Admin Demo',
                'product_type'        => 'website_template',
                'category'            => 'Website',
                'badge_text'          => 'LIVE DEMO',
                'tech_stack'          => ['HTML5 / CSS3', 'Vanilla JS', 'Laravel Core Ready', 'Responsive'],
                'price_from'          => 1200000,
                'pricing_note'        => 'Bàn giao source giao diện hoặc trọn gói có Backend Laravel',
                'demo_url'            => '/demo/nova-fashion-store',
                'video_url'           => null,
                'thumbnail_url'       => '/images/products/demo-nova-fashion.png',
                'packages'            => [
                    [
                        'name'        => 'Gói Source Giao Diện + Hướng Dẫn Cài Đặt',
                        'price'       => 1200000,
                        'description' => 'Bàn giao trọn bộ mã nguồn giao diện Storefront + Admin Demo kèm tài liệu cài đặt lên Hosting/VPS.',
                    ],
                    [
                        'name'        => 'Gói Fullstack Laravel + MySQL + Deploy VPS',
                        'price'       => 2600000,
                        'description' => 'Gắn trực tiếp giao diện NovaWear vào hệ thống quản trị Laravel thật, lưu DB MySQL, cấu hình SSL.',
                    ],
                ],
                'features'            => [
                    'Tìm kiếm sản phẩm theo thời gian thực, lọc theo danh mục và sắp xếp theo mức giá.',
                    'Xem nhanh chi tiết sản phẩm, chọn phân loại Size/Màu sắc và thêm vào giỏ hàng mượt mà.',
                    'Giỏ hàng slide-over tích hợp mã giảm giá (thử ngay mã NOVA10) và quy trình đặt hàng.',
                    'Đi kèm trang Admin Demo đồng bộ trực tiếp: quản lý đơn hàng, thêm/sửa/xóa sản phẩm.',
                ],
                'license_terms'       => 'Khách hàng được bàn giao mã nguồn sạch để triển khai cho shop/doanh nghiệp của mình; không sao chép phân phối lại gói gốc cho bên thứ ba.',
                'compliance_notice'   => 'Chỉ sử dụng cho hoạt động kinh doanh hàng hóa, dịch vụ hợp pháp theo quy định pháp luật Việt Nam.',
                'summary'             => 'Mẫu website bán hàng thời trang chuẩn responsive kèm đầy đủ trải nghiệm tìm kiếm, lọc giá, giỏ hàng, mã giảm giá NOVA10 và Admin Dashboard dùng thử trực tiếp.',
                'description_markdown' => "## 🛍️ Demo Tương Tác Trực Tiếp: NovaWear Store\n\nBấm nút **Xem Live Demo** phía trên để trải nghiệm toàn bộ giao diện khách hàng và trang **Admin Demo** trên cả Desktop, Tablet và Mobile.\n\n### ✨ Tính Năng Có Sẵn Trong Bản Demo\n- **Storefront:** Tìm kiếm tức thì, lọc danh mục, sắp xếp giá, chọn size/màu và giỏ hàng.\n- **Mã giảm giá dùng thử:** Nhập `NOVA10` trong giỏ hàng để giảm 10% đơn hàng.\n- **Admin Demo:** Chuyển tab *Admin Demo* ngay trên thanh xem thử để duyệt đơn vừa đặt hoặc thêm/sửa/xóa sản phẩm.",
                'zalo_contact'        => '0866655803',
                'telegram_contact'    => 'https://t.me/hoannm',
                'is_featured'         => true,
                'is_active'           => true,
                'sort_order'          => 1,
                'meta_title'          => 'NovaWear Store — Mẫu Website Bán Hàng Thời Trang Có Live Demo | TechHub',
                'meta_description'    => 'Xem live demo mẫu website bán hàng thời trang NovaWear đầy đủ giỏ hàng, voucher giảm giá và Admin Dashboard quản lý đơn hàng.',
            ],
            [
                'slug'                => 'thiet-ke-website-ban-hang-doanh-nghiep-laravel',
                'name'                => 'Thiết Kế Website Bán Hàng & Giới Thiệu Doanh Nghiệp Chuẩn SEO',
                'product_type'        => 'website_template',
                'category'            => 'Website',
                'badge_text'          => 'CHUẨN SEO',
                'tech_stack'          => ['Laravel 12', 'Blade / React', 'MySQL', 'Docker'],
                'price_from'          => 1500000,
                'pricing_note'        => 'Báo giá chi tiết theo chức năng thực tế',
                'demo_url'            => null,
                'video_url'           => null,
                'thumbnail_url'       => '/images/products/website-showcase.png',
                'packages'            => [
                    [
                        'name'        => 'Gói Source Code Mẫu + Hướng Dẫn Cài Đặt',
                        'price'       => 1500000,
                        'description' => 'Bàn giao mã nguồn sạch, cấu trúc chuẩn SEO, kèm tài liệu cài đặt lên VPS/Hosting.',
                    ],
                    [
                        'name'        => 'Gói Triển Khai Trọn Gói (Domain + VPS + Cài Đặt)',
                        'price'       => 2800000,
                        'description' => 'Cài đặt hoàn chỉnh trên server riêng, cấu hình SSL, tối ưu tốc độ và hướng dẫn quản trị.',
                    ],
                    [
                        'name'        => 'Thiết Kế & Tùy Biến Tính Năng Theo Yêu Cầu',
                        'price'       => 0,
                        'description' => 'Phát triển giao diện và nghiệp vụ riêng cho cửa hàng hoặc doanh nghiệp nhỏ.',
                    ],
                ],
                'features'            => [
                    'Giao diện responsive chuẩn mobile, tối ưu tốc độ tải trang và Core Web Vitals.',
                    'Tích hợp sẵn SEO On-page: Meta tags động, OpenGraph, Schema.org và Sitemap XML.',
                    'Trang quản trị Admin trực quan: quản lý sản phẩm, bài viết, danh mục và yêu cầu khách hàng.',
                    'Mã nguồn sạch theo kiến trúc phân lớp rõ ràng, dễ bảo trì và nâng cấp về sau.',
                ],
                'license_terms'       => 'Khách hàng được cấp quyền sử dụng mã nguồn cho dự án cá nhân hoặc doanh nghiệp của mình; không sao chép phân phối lại mã nguồn gốc cho bên thứ ba.',
                'compliance_notice'   => 'Chỉ triển khai cho các website kinh doanh hàng hóa, dịch vụ hợp pháp theo quy định pháp luật Việt Nam.',
                'summary'             => 'Giải pháp xây dựng website giới thiệu dịch vụ, landing page và cửa hàng bán lẻ chuẩn SEO trên nền tảng Laravel/React, giao diện gọn nhẹ và dễ quản trị.',
                'description_markdown' => "## 🌐 Giới Thiệu Giải Pháp Website Chuẩn SEO\n\nPhù hợp cho cá nhân kinh doanh, freelancer và doanh nghiệp nhỏ cần một website chuyên nghiệp, tải nhanh và dễ nâng cấp.\n\n### ✨ Hạng Mục Bàn Giao\n- Mã nguồn sạch, đầy đủ tài liệu hướng dẫn cài đặt và vận hành.\n- Hỗ trợ cấu hình SEO cơ bản (Sitemap XML, Robots.txt, Meta Tags).\n- Hướng dẫn sử dụng trang quản trị và sao lưu dữ liệu định kỳ.",
                'zalo_contact'        => '0866655803',
                'telegram_contact'    => 'https://t.me/hoannm',
                'is_featured'         => true,
                'is_active'           => true,
                'sort_order'          => 2,
                'meta_title'          => 'Thiết Kế Website Bán Hàng & Doanh Nghiệp Chuẩn SEO | TechHub',
                'meta_description'    => 'Dịch vụ thiết kế website và bàn giao source code Laravel/React chuẩn SEO, dễ quản trị, hỗ trợ cài đặt trực tiếp.',
            ],
            [
                'slug'                => 'toolfb-studio-quan-ly-noi-dung-affiliate-da-kenh',
                'name'                => 'ToolFB Studio — Phần Mềm Hỗ Trợ Đăng Bài & Quản Lý Nội Dung Affiliate',
                'product_type'        => 'desktop_tool',
                'category'            => 'Desktop Tool',
                'badge_text'          => 'PYTHON APP',
                'tech_stack'          => ['Python', 'Playwright', 'SQLite', 'Shopee Open API'],
                'price_from'          => 500000,
                'pricing_note'        => 'Tư vấn gói theo nhu cầu sử dụng cá nhân',
                'demo_url'            => null,
                'video_url'           => null,
                'thumbnail_url'       => '/images/products/toolfb-studio.png',
                'packages'            => [
                    [
                        'name'        => 'Gói Cá Nhân (1 Máy + Hướng Dẫn Sử Dụng)',
                        'price'       => 500000,
                        'description' => 'Bộ cài đặt hoàn chỉnh kèm tài liệu hướng dẫn cấu hình và sử dụng trên máy cá nhân.',
                    ],
                    [
                        'name'        => 'Gói Hỗ Trợ Cài Đặt & Tùy Biến Workflow',
                        'price'       => 1200000,
                        'description' => 'Hỗ trợ cài đặt trực tiếp qua UltraView/AnyDesk và tùy chỉnh mẫu nội dung theo ngách sản phẩm.',
                    ],
                ],
                'features'            => [
                    'Quản lý kho bài viết, sản phẩm và lịch sử đăng bài tập trung trên SQLite nội bộ.',
                    'Hỗ trợ đăng bài viết kèm hình ảnh/video đồng bộ trên trang hoặc Fanpage do bạn quản lý.',
                    'Tích hợp tạo liên kết tiếp thị liên kết chính thức qua Shopee Affiliate Open API (GraphQL) với SubID theo dõi hiệu quả.',
                    'Giao diện desktop trực quan, theo dõi nhật ký tiến trình chạy theo thời gian thực.',
                ],
                'license_terms'       => 'Cấp quyền sử dụng phần mềm cho cá nhân/đơn vị mua bản quyền; không chia sẻ key hoặc phân phối lại bộ cài công khai.',
                'compliance_notice'   => 'Phần mềm chỉ được thiết kế để hỗ trợ quản lý và đăng tải nội dung trên các tài khoản, Fanpage hoặc nhóm thuộc quyền sở hữu/quản trị hợp pháp của người dùng. Nghiêm cấm sử dụng để spam, giả mạo danh tính hoặc thu thập dữ liệu trái phép; người dùng tự chịu trách nhiệm tuân thủ Điều khoản dịch vụ của Meta, Shopee và pháp luật hiện hành.',
                'summary'             => 'Phần mềm desktop viết bằng Python hỗ trợ nhà sáng tạo nội dung và làm tiếp thị liên kết tổ chức kho bài viết, tạo link Shopee Open API có SubID và tự động hóa quy trình đăng bài trên trang chính chủ.',
                'description_markdown' => "## 🖥️ Giới Thiệu ToolFB Studio\n\n**ToolFB Studio** là ứng dụng desktop giúp tối ưu quy trình chuẩn bị nội dung và quản lý chiến dịch tiếp thị liên kết (Affiliate) cho cá nhân sáng tạo nội dung.\n\n### ⚙️ Chức Năng Chính\n- **Quản lý kho sản phẩm & mẫu bài:** Lưu trữ danh sách sản phẩm, hình ảnh và mẫu mô tả cục bộ bằng SQLite.\n- **Tạo liên kết Shopee Open API:** Hỗ trợ gắn SubID theo chiến dịch qua API chính thức của Shopee Affiliate để đo lường chuyển đổi.\n- **Đăng bài có kiểm soát:** Hỗ trợ soạn và đăng bài kèm media lên trang cá nhân/Fanpage chính chủ, lưu lại lịch sử tránh đăng trùng.\n\n### ⚖️ Nguyên Tắc Sử Dụng\n- Chỉ sử dụng trên tài khoản/trang do chính bạn sở hữu hoặc được ủy quyền quản lý.\n- Không dùng cho hành vi spam tin nhắn, bình luận hàng loạt gây phiền nhiễu hoặc vi phạm quy định nền tảng.",
                'zalo_contact'        => '0866655803',
                'telegram_contact'    => 'https://t.me/hoannm',
                'is_featured'         => true,
                'is_active'           => true,
                'sort_order'          => 2,
                'meta_title'          => 'ToolFB Studio — Phần Mềm Quản Lý Nội Dung & Shopee Affiliate | TechHub',
                'meta_description'    => 'Phần mềm desktop hỗ trợ quản lý kho bài viết, tạo link Shopee Affiliate Open API SubID và đăng nội dung lên trang chính chủ.',
            ],
            [
                'slug'                => 'videoflow-studio-ai-vietsub-thuyet-minh-dang-video',
                'name'                => 'VideoFlow Studio — Phần Mềm AI Phụ Đề Vietsub, Thuyết Minh & Lên Lịch Đăng Video',
                'product_type'        => 'desktop_tool',
                'category'            => 'Video & AI Tool',
                'badge_text'          => 'AI + FFMPEG',
                'tech_stack'          => ['Python', 'FFmpeg', 'Whisper AI', 'TTS', 'SQLite'],
                'price_from'          => 600000,
                'pricing_note'        => 'Hỗ trợ cài đặt & cấu hình AI/FFmpeg trên máy',
                'demo_url'            => null,
                'video_url'           => null,
                'thumbnail_url'       => '/images/products/videoflow-studio.png',
                'packages'            => [
                    [
                        'name'        => 'Gói Creator Cá Nhân',
                        'price'       => 600000,
                        'description' => 'Cài đặt ứng dụng xử lý phụ đề Whisper, lồng tiếng TTS và render FFmpeg trên máy cá nhân.',
                    ],
                    [
                        'name'        => 'Gói Studio + Hỗ Trợ Cấu Hình Đa Kênh',
                        'price'       => 1400000,
                        'description' => 'Hỗ trợ cài đặt trọn gói FFmpeg/GPU, cấu hình giọng đọc TTS và quy trình lên lịch đăng bài chính chủ.',
                    ],
                ],
                'features'            => [
                    'Nhận diện giọng nói tự động bằng Whisper AI và xuất/dịch phụ đề tiếng Việt chuẩn xác.',
                    'Tích hợp tổng hợp giọng nói AI (Text-to-Speech) với nhiều tùy chọn giọng đọc tự nhiên.',
                    'Biên tập video hàng loạt bằng FFmpeg: chèn phụ đề cứng, lồng nhạc nền, thêm intro/outro và khung hình dọc 9:16.',
                    'Lập lịch xuất bản video ngắn lên kênh TikTok, YouTube Shorts và Facebook Reels thuộc sở hữu của bạn.',
                ],
                'license_terms'       => 'Cấp quyền sử dụng phần mềm hợp pháp cho cá nhân/studio; không kèm theo nguồn video hay tài khoản bên thứ ba.',
                'compliance_notice'   => 'Phần mềm chỉ phục vụ biên tập phụ đề, lồng tiếng và quản lý lịch đăng cho các video do người dùng tự quay dựng, sở hữu bản quyền hoặc có giấy phép sử dụng hợp pháp. Nghiêm cấm sử dụng để tải xuống, chỉnh sửa hoặc đăng tải lại (reup) trái phép nội dung có bản quyền của cá nhân/tổ chức khác.',
                'summary'             => 'Ứng dụng desktop tự động tạo phụ đề AI (Whisper), lồng tiếng thuyết minh TTS, hậu kỳ video bằng FFmpeg và lên lịch đăng đa nền tảng cho nhà sáng tạo nội dung chính chủ.',
                'description_markdown' => "## 🎬 Giới Thiệu VideoFlow Studio\n\n**VideoFlow Studio** giúp các nhà sáng tạo nội dung rút ngắn thời gian làm hậu kỳ cho video ngắn (Short-form Video) trên máy tính cá nhân.\n\n### 🛠️ Quy Trình Xử Lý\n1. **Tạo & Dịch Phụ Đề AI:** Sử dụng mô hình Whisper nhận diện âm thanh từ video gốc của bạn và biên tập phụ đề tiếng Việt.\n2. **Thuyết Minh & Mix Âm Thanh:** Tạo giọng đọc AI (TTS) và tự động cân bằng âm lượng với nhạc nền hợp lệ qua FFmpeg.\n3. **Xuất Bản Đa Kênh:** Lên lịch đăng video thành phẩm lên các kênh TikTok, YouTube Shorts, Facebook Reels do bạn quản lý.\n\n### ⚖️ Cam Kết Tuân Thủ Bản Quyền\n- Công cụ chỉ xử lý tệp video hợp pháp của chính người dùng.\n- Người dùng hoàn toàn chịu trách nhiệm về quyền sở hữu trí tuệ và bản quyền âm thanh/hình ảnh đối với video xuất bản.",
                'zalo_contact'        => '0866655803',
                'telegram_contact'    => 'https://t.me/hoannm',
                'is_featured'         => true,
                'is_active'           => true,
                'sort_order'          => 3,
                'meta_title'          => 'VideoFlow Studio — Phần Mềm AI Phụ Đề, Thuyết Minh & Đăng Video | TechHub',
                'meta_description'    => 'Phần mềm desktop hỗ trợ tạo phụ đề Whisper AI, lồng tiếng TTS, dựng video FFmpeg và lên lịch đăng đa kênh cho nội dung chính chủ.',
            ],
            [
                'slug'                => 'nhan-thiet-ke-lap-trinh-website-tool-theo-yeu-cau',
                'name'                => 'Nhận Thiết Kế Website, Web App & Lập Trình Tool Theo Yêu Cầu',
                'product_type'        => 'custom_service',
                'category'            => 'Dịch Vụ Lập Trình',
                'badge_text'          => 'THEO YÊU CẦU',
                'tech_stack'          => ['Laravel / PHP', 'Node.js / NestJS', 'Python / AI', 'React / Next.js / Vue', 'WordPress', 'MySQL / PostgreSQL', 'Docker / VPS'],
                'price_from'          => 1000000,
                'pricing_note'        => 'Báo giá minh bạch theo phạm vi tính năng',
                'demo_url'            => null,
                'video_url'           => null,
                'thumbnail_url'       => '/images/products/website-showcase.png',
                'packages'            => [
                    [
                        'name'        => 'Landing Page / Web Giới Thiệu Chuẩn SEO',
                        'price'       => 1000000,
                        'description' => 'Thiết kế giao diện responsive, tối ưu tốc độ tải trang, tích hợp form liên hệ và deploy hoàn chỉnh lên hosting/VPS.',
                    ],
                    [
                        'name'        => 'Web Bán Hàng / Hệ Thống Quản Trị Trọn Gói',
                        'price'       => 2500000,
                        'description' => 'Phát triển fullstack Laravel/React/MySQL theo nghiệp vụ riêng, phân quyền Admin, bảo mật và cấu hình SSL.',
                    ],
                    [
                        'name'        => 'Lập Trình Tool Desktop / Automation / REST API',
                        'price'       => 800000,
                        'description' => 'Xây dựng công cụ xử lý dữ liệu, kết nối API chính thức và tự động hóa quy trình làm việc hợp pháp.',
                    ],
                ],
                'features'            => [
                    'Phân tích yêu cầu, thiết kế kiến trúc hệ thống và cơ sở dữ liệu rõ ràng ngay từ đầu.',
                    'Mã nguồn sạch, tuân thủ chuẩn bảo mật, dễ bảo trì và mở rộng tính năng về sau.',
                    'Hỗ trợ đóng gói Docker, cấu hình Nginx, SSL HTTPS và triển khai trực tiếp lên VPS.',
                    'Bàn giao đầy đủ mã nguồn gốc, tài liệu hướng dẫn vận hành và bảo hành lỗi kỹ thuật.',
                ],
                'license_terms'       => 'Khách hàng được bàn giao mã nguồn sạch và toàn quyền sử dụng cho dự án cá nhân hoặc doanh nghiệp theo thỏa thuận ban đầu.',
                'compliance_notice'   => 'Chỉ tiếp nhận thiết kế, lập trình website, phần mềm và hệ thống phục vụ mục đích kinh doanh, học tập và vận hành hợp pháp. Nghiêm cấm và từ chối mọi yêu cầu làm website cờ bạc, cá độ, lừa đảo (phishing), giả mạo tổ chức, phát tán mã độc hoặc thu thập dữ liệu trái phép.',
                'summary'             => 'Dịch vụ thiết kế website, phát triển web app fullstack (Laravel, React, Vue) và lập trình tool tự động hóa Python theo yêu cầu riêng cho cá nhân và doanh nghiệp nhỏ.',
                'description_markdown' => "## 💻 Dịch Vụ Thiết Kế Website & Lập Trình Phần Mềm Theo Yêu Cầu\n\nGiải pháp phát triển sản phẩm số linh hoạt từ giao diện Landing Page, hệ thống quản trị doanh nghiệp đến công cụ desktop tối ưu quy trình làm việc.\n\n### 🛠️ Hạng Mục Thực Hiện\n- **Website & Web App:** Xây dựng bằng Laravel 12, PHP 8.3, React/Vue, tối ưu SEO Onpage và tốc độ phản hồi.\n- **Tool & REST API:** Lập trình công cụ Python, xử lý tệp/ảnh/video, đồng bộ dữ liệu qua API chính thức.\n- **Triển Khai Production:** Đóng gói Docker, cấu hình Nginx/SSL và hướng dẫn sao lưu dữ liệu trên VPS.\n\n### ⚖️ Cam Kết Minh Bạch\n- Trao đổi rõ ràng từng đầu việc, tiến độ và chi phí trước khi bắt đầu.\n- Bàn giao source code sạch kèm hướng dẫn cài đặt chi tiết.",
                'zalo_contact'        => '0866655803',
                'telegram_contact'    => 'https://t.me/hoannm',
                'is_featured'         => true,
                'is_active'           => true,
                'sort_order'          => 4,
                'meta_title'          => 'Nhận Thiết Kế Website, Web App & Lập Trình Tool Theo Yêu Cầu | TechHub',
                'meta_description'    => 'Dịch vụ nhận thiết kế website chuẩn SEO, web app Laravel/React và lập trình tool Python theo yêu cầu, bàn giao source code sạch và deploy VPS.',
            ],
            [
                'slug'                => 'tu-van-ky-thuat-xay-dung-du-an-mau-do-an-cntt',
                'name'                => 'Tư Vấn Kỹ Thuật, Fix Bug & Xây Dựng Dự Án Mẫu Đồ Án CNTT',
                'product_type'        => 'custom_service',
                'category'            => 'Tư Vấn & Đồ Án CNTT',
                'badge_text'          => 'MENTOR 1-1',
                'tech_stack'          => ['Laravel / PHP', 'Node.js', 'Python / FastAPI', 'Java / Spring Boot', 'C# / .NET', 'React / Next.js', 'Flutter', 'MySQL / MongoDB'],
                'price_from'          => 500000,
                'pricing_note'        => 'Hỗ trợ 1-1 kèm giải thích source code chi tiết',
                'demo_url'            => null,
                'video_url'           => null,
                'thumbnail_url'       => '/images/products/website-showcase.png',
                'packages'            => [
                    [
                        'name'        => 'Gói Fix Bug, Tối Ưu Code & Review Kiến Trúc',
                        'price'       => 500000,
                        'description' => 'Hỗ trợ tìm nguyên nhân lỗi, sửa bug, tối ưu truy vấn CSDL và review luồng xử lý của dự án đang làm.',
                    ],
                    [
                        'name'        => 'Gói Xây Dựng Dự Án Mẫu / Prototype Tham Khảo + Giải Thích Code 1-1',
                        'price'       => 1200000,
                        'description' => 'Xây dựng ứng dụng mẫu tham khảo theo bài toán kỹ thuật, kèm buổi walkthrough 1-1 giúp bạn tự nắm vững luồng code.',
                    ],
                    [
                        'name'        => 'Gói Thiết Kế CSDL, Tích Hợp API & Deploy Live Demo',
                        'price'       => 800000,
                        'description' => 'Chuẩn hóa ERD/Schema SQL, kết nối API và triển khai bản demo chạy thực tế trên hosting/VPS kèm SSL.',
                    ],
                ],
                'features'            => [
                    'Tư vấn chọn đề tài, phân tích yêu cầu chức năng và thiết kế kiến trúc hệ thống phù hợp năng lực.',
                    'Hỗ trợ sửa lỗi (debug) Backend, Frontend, thiết kế ERD/CSDL MySQL/SQLite và tối ưu hiệu năng.',
                    'Xây dựng dự án mẫu (prototype) sạch sẽ kèm giải thích luồng chạy, cấu trúc thư mục và API 1-1.',
                    'Hướng dẫn cài đặt môi trường Docker/VPS để demo sản phẩm trực tiếp mượt mà.',
                ],
                'license_terms'       => 'Cung cấp dịch vụ tư vấn kỹ thuật, hướng dẫn lập trình và mã nguồn tham khảo để người học nghiên cứu, tự phát triển và làm chủ hệ thống của mình.',
                'compliance_notice'   => 'Dịch vụ chỉ cung cấp tư vấn kỹ thuật, hỗ trợ sửa lỗi (debug), xây dựng nguyên mẫu (prototype) tham khảo và hướng dẫn giải thích mã nguồn 1-1 để người học nắm vững kiến thức. Không nhận làm giả con dấu, chữ ký, hồ sơ học thuật hoặc thực hiện hành vi gian lận thi cử, nộp thay trái quy chế giáo dục.',
                'summary'             => 'Dịch vụ mentor kỹ thuật 1-1 cho sinh viên và người mới học CNTT: hỗ trợ sửa lỗi code, thiết kế cơ sở dữ liệu, xây dựng prototype tham khảo, deploy live demo và giải thích luồng hệ thống chi tiết.',
                'description_markdown' => "## 🎓 Tư Vấn Kỹ Thuật & Xây Dựng Dự Án Mẫu Đồ Án CNTT (1-1)\n\nGiúp bạn vượt qua điểm nghẽn kỹ thuật khi tự thực hiện đồ án website, ứng dụng di động/web app hoặc hệ thống phần mềm.\n\n### 📚 Nội Dung Hỗ Trợ\n- **Thiết Kế & Kiến Trúc:** Góp ý cấu trúc thư mục, chuẩn hóa lược đồ CSDL (ERD) và luồng REST API.\n- **Debug & Hoàn Thiện Chức Năng:** Xử lý các lỗi khó ở PHP/Laravel, Python, React/Vue, xác thực người dùng, phân quyền.\n- **Walkthrough 1-1 & Deploy Demo:** Giải thích chi tiết từng module code để bạn tự tin hiểu sâu bản chất và triển khai demo lên VPS.\n\n### ⚖️ Nguyên Tắc Đạo Đức Học Thuật\n- Chỉ đóng vai trò cố vấn kỹ thuật và cung cấp nguyên mẫu tham khảo phục vụ việc học.\n- Từ chối mọi yêu cầu gian lận học thuật hoặc làm giả giấy tờ, chữ ký xác nhận.",
                'zalo_contact'        => '0866655803',
                'telegram_contact'    => 'https://t.me/hoannm',
                'is_featured'         => true,
                'is_active'           => true,
                'sort_order'          => 5,
                'meta_title'          => 'Tư Vấn Kỹ Thuật, Fix Bug & Dự Án Mẫu Đồ Án CNTT 1-1 | TechHub',
                'meta_description'    => 'Hỗ trợ tư vấn kỹ thuật 1-1, sửa lỗi code, thiết kế CSDL, xây dựng prototype tham khảo và deploy demo đồ án CNTT Laravel, Python, React.',
            ],
        ];

        foreach ($products as $data) {
            ShowcaseProduct::updateOrCreate(
                ['slug' => $data['slug']],
                $data,
            );
        }
    }
}
