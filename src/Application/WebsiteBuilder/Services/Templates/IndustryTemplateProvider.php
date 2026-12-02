<?php

declare(strict_types=1);

namespace Application\WebsiteBuilder\Services\Templates;

class IndustryTemplateProvider
{
    /**
     * @return array<string, array{label: string, icon: string, desc: string}>
     */
    public static function catalog(): array
    {
        return [
            'saas' => [
                'label' => 'Công Nghệ / SaaS & Startup',
                'icon'  => '🚀',
                'desc'  => 'Hero hiện đại, bảng tính năng 3 cột, bảng giá 3 gói, FAQ & form liên hệ.',
            ],
            'shop' => [
                'label' => 'Shop Bán Hàng & Mỹ Phẩm',
                'icon'  => '🛍️',
                'desc'  => 'Trưng bày sản phẩm nổi bật, ưu đãi, đánh giá khách hàng & đặt tư vấn.',
            ],
            'spa' => [
                'label' => 'Spa, Thẩm Mỹ & Làm Đẹp',
                'icon'  => '💆',
                'desc'  => 'Tông màu sang trọng, bảng dịch vụ làm đẹp, đặt lịch hẹn & bản đồ.',
            ],
            'realestate' => [
                'label' => 'Bất Động Sản & Dự Án',
                'icon'  => '🏢',
                'desc'  => 'Giới thiệu dự án, tiện ích 5 sao, mặt bằng & form nhận bảng giá.',
            ],
            'fnb' => [
                'label' => 'Nhà Hàng, Cafe & Ẩm Thực',
                'icon'  => '☕',
                'desc'  => 'Thực đơn món nổi bật, câu chuyện thương hiệu, giờ mở cửa & đặt bàn.',
            ],
            'course' => [
                'label' => 'Khóa Học, Đào Tạo & Coach',
                'icon'  => '🎓',
                'desc'  => 'Lộ trình học tập, giảng viên, học phí ưu đãi & đăng ký học thử.',
            ],
        ];
    }

    /**
     * @return array{gjs_html: string, gjs_css: string}|null
     */
    public static function build(string $templateKey, string $siteName): ?array
    {
        $presets = [
            'saas' => [
                'primary' => '#2563eb',
                'accent'  => '#06b6d4',
                'bgHero'  => 'linear-gradient(135deg,#0f172a 0%,#1e1b4b 100%)',
                'badge'   => '🚀 NỀN TẢNG CÔNG NGHỆ HIỆN ĐẠI',
                'h1'      => "Tăng Tốc Vận Hành Doanh Nghiệp Cùng {$siteName}",
                'sub'     => 'Giải pháp số hóa quy trình, quản lý khách hàng và báo cáo tự động theo thời gian thực.',
                'cta1'    => 'Dùng Thử Miễn Phí',
                'cta2'    => 'Xem Bảng Giá',
                'items'   => [
                    ['⚡', 'Triển Khai Trong 5 Phút', 'Khởi tạo không gian làm việc tức thì, không cần cài đặt phức tạp.'],
                    ['📊', 'Báo Cáo Thời Gian Thực', 'Theo dõi doanh thu, hiệu suất đội ngũ trực quan trên 1 màn hình.'],
                    ['🔒', 'Bảo Mật Chuẩn Doanh Nghiệp', 'Mã hóa dữ liệu đa lớp, sao lưu tự động hàng ngày trên Cloud.'],
                ],
                'plans'   => [
                    ['Starter', '0₫', '/tháng', ['1 người dùng', 'Báo cáo cơ bản', 'Hỗ trợ qua Email']],
                    ['Pro Growth', '299.000₫', '/tháng', ['10 người dùng', 'Tự động hóa quy trình', 'Hỗ trợ ưu tiên 24/7']],
                    ['Enterprise', 'Liên hệ', '', ['Không giới hạn user', 'Triển khai Server riêng', 'Kỹ sư đồng hành 1-1']],
                ],
            ],
            'shop' => [
                'primary' => '#e11d48',
                'accent'  => '#f59e0b',
                'bgHero'  => 'linear-gradient(135deg,#881337 0%,#be123c 100%)',
                'badge'   => '🛍️ BỘ SƯU TẬP MỚI NHẤT 2026',
                'h1'      => "{$siteName} — Chất Lượng Tạo Nên Phong Cách",
                'sub'     => 'Sản phẩm chính hãng tuyển chọn kỹ lưỡng, giao hàng toàn quốc và đổi trả linh hoạt trong 7 ngày.',
                'cta1'    => 'Khám Phá Sản Phẩm',
                'cta2'    => 'Nhận Tư Vấn Ngay',
                'items'   => [
                    ['✨', 'Cam Kết Chính Hãng', 'Nguồn hàng minh bạch, kiểm định chất lượng kỹ trước khi giao.'],
                    ['🚚', 'Giao Nhanh Toàn Quốc', 'Đóng gói cẩn thận, nhận hàng kiểm tra thoải mái trước khi thanh toán.'],
                    ['💝', 'Đổi Trả Trong 7 Ngày', 'Hỗ trợ đổi size/mẫu nhanh chóng khi sản phẩm còn nguyên tem mác.'],
                ],
                'plans'   => [
                    ['Combo Tiết Kiệm', '299.000₫', '/bộ', ['2 sản phẩm bán chạy', 'Freeship toàn quốc', 'Tặng kèm quà mini']],
                    ['Combo Chăm Sóc Toàn Diện', '549.000₫', '/bộ', ['4 sản phẩm full size', 'Giảm thêm 15%', 'Thẻ thành viên VIP']],
                    ['Đơn Sỉ / Quà Doanh Nghiệp', 'Báo giá riêng', '', ['Chiết khấu theo số lượng', 'In thiệp theo yêu cầu', 'Xuất hóa đơn đầy đủ']],
                ],
            ],
            'spa' => [
                'primary' => '#0d9488',
                'accent'  => '#14b8a6',
                'bgHero'  => 'linear-gradient(135deg,#134e4a 0%,#0f172a 100%)',
                'badge'   => '💆 KHÔNG GIAN THƯ GIÃN & CHĂM SÓC DA CHUẨN Y KHOA',
                'h1'      => "Đánh Thức Vẻ Đẹp Tự Nhiên Tại {$siteName}",
                'sub'     => 'Liệu trình cá nhân hóa theo tình trạng da, kỹ thuật viên giàu kinh nghiệm và mỹ phẩm lành tính.',
                'cta1'    => 'Đặt Lịch Hẹn Ngay',
                'cta2'    => 'Xem Bảng Dịch Vụ',
                'items'   => [
                    ['🌿', 'Dược Mỹ Phẩm Lành Tính', 'An toàn cho cả làn da nhạy cảm, không gây kích ứng sau liệu trình.'],
                    ['👩‍⚕️', 'Soi Da & Tư Vấn 1-1', 'Phân tích chuyên sâu miễn phí trước khi lên phác đồ chăm sóc.'],
                    ['🕯️', 'Không Gian Riêng Tư', 'Phòng trị liệu yên tĩnh, vô trùng sạch sẽ theo tiêu chuẩn cao.'],
                ],
                'plans'   => [
                    ['Chăm Sóc Da Cơ Bản', '290.000₫', '/buổi', ['Làm sạch sâu & xông hơi', 'Đắp mặt nạ phục hồi', 'Massage thư giãn cổ vai']],
                    ['Liệu Trình Chuyên Sâu', '690.000₫', '/buổi', ['Điện di tinh chất cao cấp', 'Ánh sáng sinh học LED', 'Tặng 1 lần soi da']],
                    ['Thẻ Thành Viên 10 Buổi', '4.900.000₫', '/gói', ['Tiết kiệm đến 30%', 'Ưu tiên đặt lịch cuối tuần', 'Tặng bộ dưỡng tại nhà']],
                ],
            ],
            'realestate' => [
                'primary' => '#b45309',
                'accent'  => '#f59e0b',
                'bgHero'  => 'linear-gradient(135deg,#1e293b 0%,#0f172a 100%)',
                'badge'   => '🏢 DỰ ÁN TRỌNG ĐIỂM — PHÁP LÝ MINH BẠCH',
                'h1'      => "{$siteName} — An Cư Đẳng Cấp, Đầu Tư Bền Vững",
                'sub'     => 'Vị trí kết nối trung tâm, hệ tiện ích nội khu đồng bộ và chính sách thanh toán linh hoạt.',
                'cta1'    => 'Nhận Bảng Giá Gốc',
                'cta2'    => 'Đăng Ký Tham Quan',
                'items'   => [
                    ['📍', 'Vị Trí Kết Nối Vàng', 'Di chuyển thuận tiện tới trung tâm hành chính, trường học và bệnh viện.'],
                    ['📜', 'Pháp Lý Rõ Ràng', 'Hồ sơ minh bạch, hỗ trợ thủ tục sang tên nhanh gọn.'],
                    ['🌳', 'Tiện Ích Nội Khu Xanh', 'Công viên cây xanh, hồ bơi, phòng gym và an ninh 24/7.'],
                ],
                'plans'   => [
                    ['Căn Hộ Studio / 1PN', 'Từ 1,8 Tỷ', '', ['Diện tích 35 – 48m²', 'Bàn giao nội thất cơ bản', 'Hỗ trợ vay ân hạn gốc']],
                    ['Căn Hộ 2PN Gia Đình', 'Từ 2,9 Tỷ', '', ['Diện tích 68 – 78m²', 'Ban công thoáng mát', 'Chiết khấu thanh toán sớm']],
                    ['Shophouse / Penthouse', 'Liên hệ', '', ['Mặt tiền kinh doanh sầm uất', 'Diện tích 120 – 200m²', 'Quà tặng gói nội thất']],
                ],
            ],
            'fnb' => [
                'primary' => '#ea580c',
                'accent'  => '#facc15',
                'bgHero'  => 'linear-gradient(135deg,#431407 0%,#7c2d12 100%)',
                'badge'   => '☕ HƯƠNG VỊ NGUYÊN BẢN — KHÔNG GIAN ẤM CÚNG',
                'h1'      => "Thưởng Thức Trọn Vẹn Hương Vị Tại {$siteName}",
                'sub'     => 'Nguyên liệu tươi ngon tuyển chọn mỗi sáng, pha chế thủ công và không gian check-in lý tưởng.',
                'cta1'    => 'Đặt Bàn Ngay',
                'cta2'    => 'Khám Phá Menu',
                'items'   => [
                    ['🥗', 'Nguyên Liệu Tươi Mỗi Ngày', 'Không chất bảo quản, đảm bảo vệ sinh an toàn thực phẩm.'],
                    ['👨‍🍳', 'Công Thức Độc Quyền', 'Đội ngũ đầu bếp & barista tâm huyết tạo nên hương vị riêng biệt.'],
                    ['🎶', 'Không Gian Chill & Tiện Nghi', 'Phù hợp gặp gỡ bạn bè, làm việc từ xa và đặt tiệc nhỏ.'],
                ],
                'plans'   => [
                    ['Combo Sáng Năng Lượng', '69.000₫', '/suất', ['1 Cà phê / Trà đặc biệt', '1 Bánh mì hoặc Bánh ngọt', 'Phục vụ từ 7:00 – 10:30']],
                    ['Set Tiệc Nhóm 4 Người', '499.000₫', '/bàn', ['4 món chính signature', '1 bình trà trái cây lớn', 'Tặng tráng miệng']],
                    ['Đặt Tiệc / Teabreak', 'Theo yêu cầu', '', ['Phục vụ 20 – 200 khách', 'Menu thiết kế riêng', 'Giao tận nơi đúng giờ']],
                ],
            ],
            'course' => [
                'primary' => '#4f46e5',
                'accent'  => '#10b981',
                'bgHero'  => 'linear-gradient(135deg,#1e1b4b 0%,#312e81 100%)',
                'badge'   => '🎓 LỘ TRÌNH THỰC CHIẾN — CẦM TAY CHỈ VIỆC',
                'h1'      => "Làm Chủ Kỹ Năng Thực Chiến Tại {$siteName}",
                'sub'     => 'Học qua dự án thực tế, được mentor sửa bài trực tiếp 1-1 và hỗ trợ nghề nghiệp trọn đời.',
                'cta1'    => 'Đăng Ký Học Thử',
                'cta2'    => 'Xem Học Phí',
                'items'   => [
                    ['💻', '80% Thực Hành Dự Án', 'Làm sản phẩm thật ngay trong khóa học, không học lý thuyết suông.'],
                    ['🧑‍🏫', 'Mentor Đồng Hành 1-1', 'Giải đáp trực tiếp khi gặp lỗi và review bài tập hàng tuần.'],
                    ['🏆', 'Cập Nhật Kiến Thức Mới', 'Truy cập kho video ghi hình và cộng đồng học viên trọn đời.'],
                ],
                'plans'   => [
                    ['Gói Tự Học Video', '790.000₫', '/khóa', ['Toàn bộ 40+ bài giảng HD', 'Source code & tài liệu mẫu', 'Tham gia cộng đồng hỏi đáp']],
                    ['Gói Lớp Zoom Kèm 1-1', '2.490.000₫', '/khóa', ['Học trực tiếp 16 buổi', 'Mentor sửa bài hàng tuần', 'Chứng nhận hoàn thành']],
                    ['Đào Tạo Doanh Nghiệp', 'Liên hệ', '', ['Thiết kế giáo trình riêng', 'Đào tạo tại công ty/Online', 'Hỗ trợ áp dụng vào dự án thật']],
                ],
            ],
        ];

        if (! isset($presets[$templateKey])) {
            return null;
        }

        $p = $presets[$templateKey];
        $safeName = htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8');

        $featuresHtml = '';
        foreach ($p['items'] as $item) {
            $featuresHtml .= <<<HTML
            <div class="tpl-card">
                <div class="tpl-icon">{$item[0]}</div>
                <h3>{$item[1]}</h3>
                <p>{$item[2]}</p>
            </div>
HTML;
        }

        $plansHtml = '';
        foreach ($p['plans'] as $idx => $plan) {
            $highlightClass = $idx === 1 ? ' tpl-plan-featured' : '';
            $bullets = '';
            foreach ($plan[3] as $b) {
                $bullets .= "<li>✓ {$b}</li>";
            }
            $plansHtml .= <<<HTML
            <div class="tpl-plan{$highlightClass}">
                <div class="tpl-plan-name">{$plan[0]}</div>
                <div class="tpl-plan-price">{$plan[1]}<span>{$plan[2]}</span></div>
                <ul class="tpl-plan-list">{$bullets}</ul>
                <a href="#contact" class="tpl-btn-primary">Chọn Gói Này</a>
            </div>
HTML;
        }

        $html = <<<HTML
<header class="tpl-navbar">
    <div class="tpl-wrap tpl-nav-inner">
        <a href="#hero" class="tpl-logo">{$safeName}</a>
        <nav class="tpl-nav-links" id="tplNavLinks">
            <a href="#features">Ưu Điểm</a>
            <a href="#pricing">Bảng Giá</a>
            <a href="#faq">Hỏi Đáp</a>
            <a href="#contact" class="tpl-nav-cta">Liên Hệ</a>
        </nav>
    </div>
</header>

<section id="hero" class="tpl-hero">
    <div class="tpl-wrap tpl-hero-inner">
        <span class="tpl-badge">{$p['badge']}</span>
        <h1>{$p['h1']}</h1>
        <p>{$p['sub']}</p>
        <div class="tpl-hero-actions">
            <a href="#contact" class="tpl-btn-primary">{$p['cta1']} →</a>
            <a href="#pricing" class="tpl-btn-ghost">{$p['cta2']}</a>
        </div>
    </div>
</section>

<section id="features" class="tpl-section">
    <div class="tpl-wrap">
        <div class="tpl-sec-head">
            <h2>Vì Sao Khách Hàng Tin Chọn {$safeName}?</h2>
            <p>Quy trình rõ ràng, chất lượng đảm bảo và hỗ trợ tận tâm.</p>
        </div>
        <div class="tpl-grid-3">{$featuresHtml}</div>
    </div>
</section>

<section id="pricing" class="tpl-section tpl-section-alt">
    <div class="tpl-wrap">
        <div class="tpl-sec-head">
            <h2>Bảng Giá &amp; Gói Dịch Vụ</h2>
            <p>Lựa chọn gói phù hợp với nhu cầu thực tế của bạn.</p>
        </div>
        <div class="tpl-grid-3">{$plansHtml}</div>
    </div>
</section>

<section id="faq" class="tpl-section">
    <div class="tpl-wrap tpl-narrow">
        <div class="tpl-sec-head">
            <h2>Câu Hỏi Thường Gặp</h2>
        </div>
        <details class="tpl-faq" open>
            <summary>Thời gian triển khai hoặc nhận hàng mất bao lâu?</summary>
            <p>Chúng tôi phản hồi và xử lý ngay trong ngày sau khi tiếp nhận yêu cầu chi tiết từ bạn.</p>
        </details>
        <details class="tpl-faq">
            <summary>Tôi có được tư vấn miễn phí trước khi quyết định không?</summary>
            <p>Có. Hãy để lại thông tin ở biểu mẫu bên dưới để được tư vấn cụ thể hoàn toàn miễn phí.</p>
        </details>
    </div>
</section>

<section id="contact" class="tpl-section tpl-section-alt">
    <div class="tpl-wrap tpl-narrow">
        <div class="tpl-sec-head">
            <h2>Liên Hệ Tư Vấn &amp; Báo Giá</h2>
            <p>Để lại thông tin, {$safeName} sẽ phản hồi bạn trong thời gian sớm nhất.</p>
        </div>
        <form action="{{SITE_LEAD_ENDPOINT}}" method="POST" class="tpl-form">
            <input type="text" name="customer_name" required placeholder="Họ và tên của bạn *">
            <div class="tpl-form-row">
                <input type="text" name="phone" placeholder="Số điện thoại / Zalo">
                <input type="email" name="email" placeholder="Email liên hệ">
            </div>
            <textarea name="message" rows="4" required placeholder="Mô tả nhu cầu của bạn..."></textarea>
            <button type="submit" class="tpl-btn-primary">📩 Gửi Yêu Cầu Ngay</button>
        </form>
    </div>
</section>

<footer class="tpl-footer">
    <div class="tpl-wrap tpl-footer-grid">
        <div>
            <h4>{$safeName}</h4>
            <p>{$p['sub']}</p>
        </div>
        <div>
            <h5>Liên Kết</h5>
            <a href="#features">Ưu Điểm</a>
            <a href="#pricing">Bảng Giá</a>
            <a href="#contact">Liên Hệ</a>
        </div>
        <div>
            <h5>Hỗ Trợ</h5>
            <a href="#faq">Câu Hỏi Thường Gặp</a>
            <a href="#contact">Nhận Tư Vấn</a>
        </div>
    </div>
</footer>
HTML;

        $css = <<<CSS
:root { --tpl-primary: {$p['primary']}; --tpl-accent: {$p['accent']}; }
* { box-sizing: border-box; }
body { margin: 0; font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; color: #0f172a; line-height: 1.6; }
.tpl-wrap { max-width: 1140px; margin: 0 auto; padding: 0 20px; }
.tpl-narrow { max-width: 760px; }
.tpl-navbar { position: sticky; top: 0; z-index: 50; background: rgba(255,255,255,0.96); border-bottom: 1px solid #e2e8f0; backdrop-filter: blur(10px); }
.tpl-nav-inner { display: flex; align-items: center; justify-content: space-between; height: 68px; gap: 16px; }
.tpl-logo { font-size: 1.2rem; font-weight: 800; color: #0f172a; text-decoration: none; }
.tpl-nav-links { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; }
.tpl-nav-links a { color: #475569; text-decoration: none; font-weight: 600; font-size: 0.92rem; }
.tpl-nav-cta { background: var(--tpl-primary); color: #fff !important; padding: 8px 18px; border-radius: 999px; }
.tpl-hero { background: {$p['bgHero']}; color: #ffffff; padding: 88px 0; text-align: center; }
.tpl-badge { display: inline-block; background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.28); padding: 6px 14px; border-radius: 999px; font-size: 0.78rem; font-weight: 700; margin-bottom: 18px; }
.tpl-hero h1 { font-size: clamp(1.9rem, 4vw, 3rem); font-weight: 900; line-height: 1.2; margin: 0 0 16px; }
.tpl-hero p { max-width: 680px; margin: 0 auto 28px; color: #e2e8f0; font-size: 1.05rem; }
.tpl-hero-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
.tpl-btn-primary { display: inline-block; background: var(--tpl-primary); color: #fff; text-decoration: none; border: none; padding: 12px 24px; border-radius: 10px; font-weight: 700; cursor: pointer; font-size: 0.95rem; }
.tpl-btn-ghost { display: inline-block; background: rgba(255,255,255,0.12); color: #fff; border: 1px solid rgba(255,255,255,0.3); text-decoration: none; padding: 12px 24px; border-radius: 10px; font-weight: 700; }
.tpl-section { padding: 72px 0; background: #ffffff; }
.tpl-section-alt { background: #f8fafc; }
.tpl-sec-head { text-align: center; margin-bottom: 40px; }
.tpl-sec-head h2 { font-size: 1.9rem; font-weight: 800; margin: 0 0 8px; }
.tpl-sec-head p { color: #64748b; margin: 0; }
.tpl-grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr)); gap: 22px; }
.tpl-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 26px; box-shadow: 0 6px 20px rgba(15,23,42,0.04); }
.tpl-icon { font-size: 2rem; margin-bottom: 12px; }
.tpl-card h3 { margin: 0 0 8px; font-size: 1.12rem; }
.tpl-card p { margin: 0; color: #64748b; font-size: 0.92rem; }
.tpl-plan { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 28px; display: flex; flex-direction: column; gap: 14px; }
.tpl-plan-featured { border: 2px solid var(--tpl-primary); box-shadow: 0 16px 35px rgba(37,99,235,0.12); }
.tpl-plan-name { font-weight: 800; font-size: 1.1rem; }
.tpl-plan-price { font-size: 1.8rem; font-weight: 900; color: var(--tpl-primary); }
.tpl-plan-price span { font-size: 0.85rem; color: #64748b; font-weight: 600; }
.tpl-plan-list { list-style: none; padding: 0; margin: 0 0 8px; display: flex; flex-direction: column; gap: 8px; color: #475569; font-size: 0.92rem; }
.tpl-faq { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 18px; margin-bottom: 12px; }
.tpl-faq summary { font-weight: 700; cursor: pointer; }
.tpl-faq p { margin: 8px 0 0; color: #475569; font-size: 0.92rem; }
.tpl-form { display: flex; flex-direction: column; gap: 12px; background: #fff; padding: 26px; border-radius: 16px; border: 1px solid #e2e8f0; }
.tpl-form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 200px), 1fr)); gap: 12px; }
.tpl-form input, .tpl-form textarea { width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 0.94rem; font-family: inherit; }
.tpl-footer { background: #0f172a; color: #cbd5e1; padding: 48px 0; }
.tpl-footer-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 200px), 1fr)); gap: 24px; }
.tpl-footer h4, .tpl-footer h5 { color: #fff; margin: 0 0 10px; }
.tpl-footer a { display: block; color: #94a3b8; text-decoration: none; margin-bottom: 6px; font-size: 0.9rem; }
CSS;

        return [
            'gjs_html' => $html,
            'gjs_css'  => $css,
        ];
    }
}
