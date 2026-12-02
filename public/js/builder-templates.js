/**
 * TechHub Website Builder — Industry Templates, Modular Sections & Global Theme Presets
 */
window.TechHubBuilderLibrary = (function () {
    const THEMES = [
        { id: 'ocean',   name: 'Ocean Blue (Mặc định)', primary: '#2563eb', accent: '#06b6d4', dark: '#0f172a', soft: '#eff6ff' },
        { id: 'emerald', name: 'Emerald Trust',         primary: '#059669', accent: '#10b981', dark: '#064e3b', soft: '#ecfdf5' },
        { id: 'rose',    name: 'Luxury Rose & Spa',     primary: '#be185d', accent: '#f43f5e', dark: '#4c0519', soft: '#fff1f2' },
        { id: 'amber',   name: 'Gold & Real Estate',    primary: '#b45309', accent: '#f59e0b', dark: '#451a03', soft: '#fffbeb' },
        { id: 'violet',  name: 'Modern AI Violet',      primary: '#7c3aed', accent: '#a855f7', dark: '#2e1065', soft: '#f5f3ff' },
        { id: 'slate',   name: 'Minimal Monochrome',    primary: '#0f172a', accent: '#334155', dark: '#020617', soft: '#f8fafc' },
    ];

    const FONTS = [
        { id: 'jakarta', name: 'Plus Jakarta Sans (Hiện đại)', family: "'Plus Jakarta Sans', 'Inter', sans-serif" },
        { id: 'inter',   name: 'Inter (Sạch & Chuẩn SaaS)',    family: "'Inter', system-ui, sans-serif" },
        { id: 'bevietnam', name: 'Be Vietnam Pro (Chuẩn Tiếng Việt)', family: "'Be Vietnam Pro', 'Inter', sans-serif" },
        { id: 'merriweather', name: 'Playfair & Merriweather (Sang trọng)', family: "'Playfair Display', Georgia, serif" },
    ];

    function buildIndustryPage(key, siteName, websiteId) {
        const name = siteName || 'Doanh Nghiệp Của Bạn';
        const leadUrl = `/api/sites/${websiteId}/leads`;

        const presets = {
            saas: {
                primary: '#2563eb', accent: '#06b6d4', heroBg: 'linear-gradient(135deg,#0f172a 0%,#1e1b4b 100%)',
                badge: '🚀 NỀN TẢNG CÔNG NGHỆ HIỆN ĐẠI',
                h1: `Tăng Tốc Vận Hành Doanh Nghiệp Cùng ${name}`,
                sub: 'Giải pháp số hóa quy trình, quản lý khách hàng và báo cáo tự động theo thời gian thực.',
                cta1: 'Dùng Thử Miễn Phí', cta2: 'Xem Bảng Giá',
                items: [
                    ['⚡', 'Triển Khai Trong 5 Phút', 'Khởi tạo không gian làm việc tức thì, không cần cài đặt phức tạp.'],
                    ['📊', 'Báo Cáo Thời Gian Thực', 'Theo dõi doanh thu, hiệu suất đội ngũ trực quan trên 1 màn hình.'],
                    ['🔒', 'Bảo Mật Chuẩn Quốc Tế', 'Mã hóa dữ liệu nhiều lớp và sao lưu tự động hàng ngày.'],
                ],
                plans: [
                    { name: 'Khởi Đầu', price: '299.000đ/tháng', feats: ['Tối đa 5 thành viên', '10GB lưu trữ SSD', 'Hỗ trợ Email 24/7'] },
                    { name: 'Tăng Trưởng', price: '699.000đ/tháng', featured: true, feats: ['Không giới hạn thành viên', '100GB lưu trữ Cloud', 'Tự động hóa API & Webhook'] },
                    { name: 'Doanh Nghiệp', price: '1.490.000đ/tháng', feats: ['Server riêng & SLA 99.9%', 'Tích hợp ERP/CRM theo yêu cầu', 'Kỹ sư đồng hành 1:1'] },
                ],
            },
            shop: {
                primary: '#e11d48', accent: '#f59e0b', heroBg: 'linear-gradient(135deg,#4c0519 0%,#9f1239 100%)',
                badge: '🛍️ BỘ SƯU TẬP MỚI NHẤT 2026',
                h1: `Mua Sắm Chính Hãng & Ưu Đãi Tại ${name}`,
                sub: 'Cam kết 100% sản phẩm chất lượng cao, đổi trả linh hoạt trong 7 ngày và giao hàng toàn quốc.',
                cta1: 'Khám Phá Sản Phẩm', cta2: 'Nhận Mã Giảm Giá',
                items: [
                    ['🎁', 'Ưu Đãi Thành Viên Mới', 'Giảm ngay 15% cho đơn hàng đầu tiên và tích điểm trọn đời.'],
                    ['🚚', 'Giao Nhanh 2 Giờ', 'Miễn phí vận chuyển nội thành cho đơn từ 399.000đ.'],
                    ['✅', 'Bảo Hành Chính Hãng', 'Kiểm tra hàng trước khi thanh toán, hỗ trợ đổi size miễn phí.'],
                ],
                plans: [
                    { name: 'Combo Tiết Kiệm', price: '399.000đ', feats: ['2 sản phẩm bán chạy', 'Freeship toàn quốc', 'Tặng kèm túi canvas'] },
                    { name: 'Combo Best-Seller', price: '699.000đ', featured: true, feats: ['4 sản phẩm cao cấp', 'Giảm thêm 20%', 'Bảo hành 1 đổi 1'] },
                    { name: 'Combo Quà Tặng VIP', price: '1.190.000đ', feats: ['Hộp quà thiết kế riêng', 'Thiệp viết tay', 'Ưu tiên giao hỏa tốc'] },
                ],
            },
            spa: {
                primary: '#be185d', accent: '#ec4899', heroBg: 'linear-gradient(135deg,#500724 0%,#831843 100%)',
                badge: '💆 CHĂM SÓC SẮC ĐẸP CHUẨN Y KHOA',
                h1: `Đánh Thức Vẻ Đẹp Tự Nhiên Tại ${name}`,
                sub: 'Không gian thư giãn 5 sao, công nghệ chăm sóc da hiện đại cùng đội ngũ chuyên viên giàu kinh nghiệm.',
                cta1: 'Đặt Lịch Tư Vấn', cta2: 'Xem Bảng Dịch Vụ',
                items: [
                    ['✨', 'Liệu Trình Cá Nhân Hóa', 'Soi da chuyên sâu và thiết kế phác đồ riêng cho từng khách hàng.'],
                    ['🌿', 'Dược Mỹ Phẩm An Toàn', '100% tinh chất nhập khẩu chính ngạch, lành tính cho mọi loại da.'],
                    ['💎', 'Cam Kết Hiệu Quả', 'Theo dõi tiến trình sau mỗi buổi chăm sóc, không phát sinh chi phí.'],
                ],
                plans: [
                    { name: 'Chăm Sóc Cơ Bản', price: '450.000đ', feats: ['Làm sạch sâu 7 bước', 'Massage thư giãn cổ vai gáy', 'Đắp mặt nạ cấp ẩm'] },
                    { name: 'Trẻ Hóa Chuyên Sâu', price: '1.250.000đ', featured: true, feats: ['Công nghệ Laser/HIFU dịu nhẹ', 'Cấy tinh chất phục hồi', 'Tặng 1 buổi soi da'] },
                    { name: 'Thẻ Thành Viên VIP', price: '4.900.000đ', feats: ['5 buổi liệu trình toàn diện', 'Phòng VIP riêng tư', 'Ưu đãi 25% mỹ phẩm'] },
                ],
            },
            realestate: {
                primary: '#b45309', accent: '#f59e0b', heroBg: 'linear-gradient(135deg,#1c1917 0%,#451a03 100%)',
                badge: '🏢 BẤT ĐỘNG SẢN VỊ TRÍ VÀNG',
                h1: `Kiến Tạo Chuẩn Sống Thịnh Vượng Cùng ${name}`,
                sub: 'Pháp lý minh bạch, sổ hồng lâu dài, hỗ trợ vay ngân hàng lãi suất ưu đãi và tiềm năng sinh lời bền vững.',
                cta1: 'Nhận Bảng Giá & Mặt Bằng', cta2: 'Đăng Ký Tham Quan',
                items: [
                    ['📍', 'Vị Trí Kết Nối Trung Tâm', 'Liền kề tuyến giao thông huyết mạch, trường học và bệnh viện quốc tế.'],
                    ['🌳', 'Tiện Ích Nội Khu Đẳng Cấp', 'Hồ bơi vô cực, công viên cây xanh, gym & trung tâm thương mại.'],
                    ['🏦', 'Thanh Toán Linh Hoạt', 'Chỉ từ 20% nhận nhà, ân hạn nợ gốc đến 24 tháng.'],
                ],
                plans: [
                    { name: 'Căn Hộ Studio / 1PN', price: 'Từ 2.1 Tỷ', feats: ['Diện tích 42–52m²', 'Bàn giao nội thất cơ bản', 'View công viên xanh'] },
                    { name: 'Căn Hộ Gia Đình 2PN', price: 'Từ 3.4 Tỷ', featured: true, feats: ['Diện tích 70–78m²', '2 ban công thoáng mát', 'Chiết khấu 5% thanh toán nhanh'] },
                    { name: 'Penthouse / Shophouse', price: 'Liên Hệ', feats: ['Diện tích 120–200m²', 'Mặt tiền kinh doanh sầm uất', 'Đặc quyền chỗ đỗ xe riêng'] },
                ],
            },
            fnb: {
                primary: '#d97706', accent: '#ea580c', heroBg: 'linear-gradient(135deg,#27170e 0%,#78350f 100%)',
                badge: '☕ HƯƠNG VỊ NGUYÊN BẢN MỖI NGÀY',
                h1: `Trải Nghiệm Ẩm Thực Tinh Tế Tại ${name}`,
                sub: 'Nguyên liệu tươi ngon chọn lọc mỗi sáng, không gian ấm cúng cho gia đình, gặp gỡ đối tác và bạn bè.',
                cta1: 'Đặt Bàn Ngay', cta2: 'Xem Thực Đơn',
                items: [
                    ['🍽️', 'Đầu Bếp Giàu Tâm Huyết', 'Thực đơn kết hợp hương vị truyền thống và phong cách trình bày hiện đại.'],
                    ['☕', 'Nguyên Liệu Tươi Sạch', 'Truy xuất nguồn gốc rõ ràng, pha chế thủ công theo khẩu vị riêng.'],
                    ['🎉', 'Không Gian Đặt Tiệc', 'Nhận tổ chức sinh nhật, họp mặt công ty với ưu đãi đến 15%.'],
                ],
                plans: [
                    { name: 'Combo Cặp Đôi', price: '289.000đ', feats: ['2 món chính tự chọn', '2 đồ uống đặc biệt', 'Tráng miệng miễn phí'] },
                    { name: 'Set Gia Đình 4 Người', price: '599.000đ', featured: true, feats: ['5 món đặc trưng nhà hàng', '1 bình trà thảo mộc', 'Giảm 10% đặt bàn trước'] },
                    { name: 'Tiệc Liên Hoan 10+ Khách', price: 'Từ 199k/khách', feats: ['Thực đơn thiết kế riêng', 'Trang trí bàn tiệc cơ bản', 'Âm thanh & máy chiếu'] },
                ],
            },
            course: {
                primary: '#7c3aed', accent: '#2563eb', heroBg: 'linear-gradient(135deg,#1e1b4b 0%,#4c1d95 100%)',
                badge: '🎓 ĐÀO TẠO THỰC CHIẾN CÙNG CHUYÊN GIA',
                h1: `Làm Chủ Kỹ Năng Nghề Nghiệp Tại ${name}`,
                sub: 'Lộ trình bài bản từ con số 0 đến thực chiến dự án thật, có giảng viên đồng hành chấm bài 1:1.',
                cta1: 'Đăng Ký Học Thử', cta2: 'Xem Lộ Trình',
                items: [
                    ['📚', 'Giáo Trình Thực Chiến 80%', 'Học qua bài tập tình huống thực tế và xây dựng Portfolio cá nhân.'],
                    ['👨‍🏫', 'Mentor Đồng Hành 1:1', 'Giải đáp thắc mắc trực tiếp hàng tuần và sửa lỗi chi tiết.'],
                    ['🏆', 'Chứng Nhận & Kết Nối Việc Làm', 'Cấp chứng nhận hoàn thành và giới thiệu cơ hội thực tập, việc làm.'],
                ],
                plans: [
                    { name: 'Khóa Tự Học Video', price: '790.000đ', feats: ['Truy cập trọn đời 40+ video', 'Tài liệu & Source code mẫu', 'Cộng đồng học viên'] },
                    { name: 'Lớp Thực Chiến Mentor', price: '2.490.000đ', featured: true, feats: ['Học trực tuyến tương tác 12 buổi', 'Chấm bài 1:1 với giảng viên', 'Hỗ trợ review CV'] },
                    { name: 'Coaching 1-1 Chuyên Sâu', price: '5.900.000đ', feats: ['Lộ trình riêng theo mục tiêu', 'Đồng hành dự án thực tế', 'Cam kết đầu ra bằng văn bản'] },
                ],
            },
        };

        const p = presets[key] || presets.saas;

        const html = `
<header class="th-navbar">
  <div class="th-container th-nav-inner">
    <a href="#top" class="th-brand">${name}</a>
    <nav class="th-nav-links" aria-label="Menu chính">
      <a href="#features">Lợi Ích</a>
      <a href="#pricing">Bảng Giá</a>
      <a href="#faq">Hỏi Đáp</a>
      <a href="#contact" class="th-btn-nav">Liên Hệ</a>
    </nav>
  </div>
</header>

<section id="top" class="th-hero">
  <div class="th-container th-hero-inner">
    <span class="th-badge">${p.badge}</span>
    <h1 class="th-h1">${p.h1}</h1>
    <p class="th-lead">${p.sub}</p>
    <div class="th-hero-actions">
      <a href="#contact" class="th-btn-primary">${p.cta1}</a>
      <a href="#pricing" class="th-btn-ghost">${p.cta2}</a>
    </div>
  </div>
</section>

<section id="features" class="th-section">
  <div class="th-container">
    <h2 class="th-h2">Giá Trị Nổi Bật Dành Cho Khách Hàng</h2>
    <p class="th-sub">Thiết kế tối ưu trải nghiệm, tốc độ tải nhanh và chuẩn SEO trên mọi thiết bị.</p>
    <div class="th-grid-3">
      ${p.items.map(item => `
      <div class="th-card">
        <div class="th-icon">${item[0]}</div>
        <h3 class="th-h3">${item[1]}</h3>
        <p class="th-text">${item[2]}</p>
      </div>`).join('')}
    </div>
  </div>
</section>

<section id="pricing" class="th-section th-bg-soft">
  <div class="th-container">
    <h2 class="th-h2">Bảng Giá &amp; Gói Dịch Vụ</h2>
    <p class="th-sub">Minh bạch chi phí, dễ dàng tùy chỉnh và nâng cấp bất kỳ lúc nào.</p>
    <div class="th-grid-3">
      ${p.plans.map(plan => `
      <div class="th-price-card ${plan.featured ? 'th-price-featured' : ''}">
        ${plan.featured ? '<span class="th-popular-tag">Phổ biến nhất</span>' : ''}
        <h3 class="th-h3">${plan.name}</h3>
        <div class="th-price-val">${plan.price}</div>
        <ul class="th-feat-list">
          ${plan.feats.map(f => `<li>✓ ${f}</li>`).join('')}
        </ul>
        <a href="#contact" class="th-btn-primary" style="width:100%;text-align:center;">Chọn Gói Này</a>
      </div>`).join('')}
    </div>
  </div>
</section>

<section id="faq" class="th-section">
  <div class="th-container" style="max-width:820px;">
    <h2 class="th-h2">Câu Hỏi Thường Gặp</h2>
    <div class="th-faq-list">
      <details class="th-faq-item" open>
        <summary>Tôi có thể tự chỉnh sửa nội dung và hình ảnh sau khi tạo không?</summary>
        <p>Hoàn toàn được. Bạn chỉ cần nhấp trực tiếp vào từng dòng chữ hoặc hình ảnh trong trình chỉnh sửa để thay đổi theo ý muốn.</p>
      </details>
      <details class="th-faq-item">
        <summary>Website xuất bản có hiển thị tốt trên điện thoại và chuẩn SEO Google không?</summary>
        <p>Mọi bố cục đều tối ưu responsive cho di động, có thẻ tiêu đề H1-H3 rõ ràng, meta SEO và tốc độ tải trang cao.</p>
      </details>
      <details class="th-faq-item">
        <summary>Khách hàng điền form liên hệ sẽ được gửi về đâu?</summary>
        <p>Thông tin khách hàng được lưu trực tiếp trong Dashboard quản lý Lead của TechHub và gửi thông báo ngay lập tức.</p>
      </details>
    </div>
  </div>
</section>

<section id="contact" class="th-section th-bg-soft">
  <div class="th-container" style="max-width:680px;">
    <div class="th-contact-box">
      <h2 class="th-h2" style="margin-bottom:8px;">Đăng Ký Tư Vấn Miễn Phí</h2>
      <p class="th-sub" style="margin-bottom:24px;">Để lại thông tin của bạn, đội ngũ tư vấn sẽ liên hệ lại trong vòng 15 phút.</p>
      <form class="th-lead-form" action="${leadUrl}" method="POST" onsubmit="event.preventDefault();var f=this,b=f.querySelector('button[type=submit]'),msg=f.querySelector('.th-form-status');if(b){b.disabled=true;b.innerText='Đang gửi...';}fetch(f.getAttribute('action'),{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify({customer_name:f.customer_name.value,phone:f.phone.value,email:f.email.value,message:f.message.value,page_slug:location.pathname,hp_field:f.hp_field?f.hp_field.value:''})}).then(function(r){return r.json().then(function(d){return{ok:r.ok,d:d}})}).then(function(res){if(res.ok&&res.d.success){if(msg){msg.style.color='#059669';msg.innerText=res.d.message||'Đã gửi thành công!';}f.reset();}else{if(msg){msg.style.color='#dc2626';msg.innerText=res.d.message||'Vui lòng kiểm tra lại thông tin.';}}}).catch(function(){if(msg){msg.style.color='#dc2626';msg.innerText='Lỗi kết nối, vui lòng thử lại.';}}).finally(function(){if(b){b.disabled=false;b.innerText='Gửi Yêu Cầu Ngay →';}});">
        <input type="text" name="hp_field" value="" style="display:none;" tabindex="-1" autocomplete="off" />
        <div class="th-form-row">
          <input type="text" name="customer_name" required placeholder="Họ và tên *" class="th-input" />
          <input type="tel" name="phone" required placeholder="Số điện thoại / Zalo *" class="th-input" />
        </div>
        <input type="email" name="email" placeholder="Email (không bắt buộc)" class="th-input" style="margin-bottom:12px;" />
        <textarea name="message" rows="3" placeholder="Nhu cầu tư vấn của bạn..." class="th-input" style="margin-bottom:16px;"></textarea>
        <button type="submit" class="th-btn-primary" style="width:100%;border:none;cursor:pointer;">Gửi Yêu Cầu Ngay →</button>
        <div class="th-form-status" style="margin-top:12px;font-size:14px;font-weight:700;text-align:center;"></div>
      </form>
    </div>
  </div>
</section>

<footer class="th-footer">
  <div class="th-container th-footer-inner">
    <div>
      <strong style="font-size:18px;color:#fff;">${name}</strong>
      <p style="margin-top:8px;color:#94a3b8;font-size:14px;max-width:340px;">Đồng hành cùng khách hàng kiến tạo giá trị bền vững với giải pháp chuyên nghiệp.</p>
    </div>
    <div style="font-size:14px;color:#94a3b8;">
      <div>Hotline: 0866 655 803</div>
      <div style="margin-top:6px;">Email: contact@muabanwebsite.io.vn</div>
    </div>
  </div>
  <div style="text-align:center;margin-top:24px;padding-top:16px;border-top:1px solid #1e293b;color:#64748b;font-size:13px;">
    © 2026 ${name}. Thiết kế nhanh trên TechHub Website Builder.
  </div>
</footer>`;

        const css = `
:root { --th-primary: ${p.primary}; --th-accent: ${p.accent}; --th-font: 'Plus Jakarta Sans', 'Inter', sans-serif; }
body { font-family: var(--th-font); margin: 0; color: #0f172a; line-height: 1.65; }
.th-container { max-width: 1120px; margin: 0 auto; padding: 0 20px; }
.th-navbar { position: sticky; top: 0; z-index: 40; background: rgba(255,255,255,0.94); backdrop-filter: blur(10px); border-bottom: 1px solid #e2e8f0; }
.th-nav-inner { display: flex; align-items: center; justify-content: space-between; min-height: 68px; gap: 16px; flex-wrap: wrap; }
.th-brand { font-size: 20px; font-weight: 800; color: #0f172a; text-decoration: none; letter-spacing: -0.02em; }
.th-nav-links { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; }
.th-nav-links a { color: #334155; text-decoration: none; font-weight: 600; font-size: 14px; }
.th-btn-nav { background: var(--th-primary); color: #fff !important; padding: 9px 18px; border-radius: 999px; font-weight: 700 !important; }
.th-hero { background: ${p.heroBg}; color: #fff; padding: 84px 0; text-align: center; }
.th-hero-inner { max-width: 820px; }
.th-badge { display: inline-block; padding: 6px 14px; border-radius: 999px; background: rgba(255,255,255,0.14); font-size: 13px; font-weight: 700; margin-bottom: 18px; }
.th-h1 { font-size: 42px; font-weight: 800; line-height: 1.18; margin: 0 0 18px; }
.th-lead { font-size: 18px; color: rgba(255,255,255,0.88); max-width: 650px; margin: 0 auto 30px; }
.th-hero-actions { display: flex; justify-content: center; gap: 14px; flex-wrap: wrap; }
.th-btn-primary { display: inline-block; padding: 13px 26px; border-radius: 10px; background: var(--th-primary); color: #fff; text-decoration: none; font-weight: 700; box-sizing: border-box; }
.th-btn-ghost { display: inline-block; padding: 13px 26px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.4); color: #fff; text-decoration: none; font-weight: 700; }
.th-section { padding: 72px 0; }
.th-bg-soft { background: #f8fafc; }
.th-h2 { font-size: 30px; font-weight: 800; text-align: center; margin: 0 0 12px; color: #0f172a; }
.th-sub { text-align: center; color: #475569; max-width: 620px; margin: 0 auto 40px; font-size: 15.5px; }
.th-grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px; }
.th-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 28px; box-shadow: 0 4px 16px rgba(15,23,42,0.04); }
.th-icon { font-size: 30px; margin-bottom: 12px; }
.th-h3 { font-size: 19px; font-weight: 700; margin: 0 0 10px; color: #0f172a; }
.th-text { color: #475569; margin: 0; font-size: 14.5px; }
.th-price-card { position: relative; background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 28px; display: flex; flex-direction: column; justify-content: space-between; }
.th-price-featured { border: 2px solid var(--th-primary); box-shadow: 0 16px 32px rgba(37,99,235,0.12); }
.th-popular-tag { position: absolute; top: -12px; right: 20px; background: var(--th-primary); color: #fff; font-size: 12px; font-weight: 700; padding: 4px 12px; border-radius: 999px; }
.th-price-val { font-size: 28px; font-weight: 800; color: var(--th-primary); margin: 8px 0 18px; }
.th-feat-list { list-style: none; padding: 0; margin: 0 0 24px; color: #334155; font-size: 14.5px; }
.th-feat-list li { margin-bottom: 8px; }
.th-faq-list { display: flex; flex-direction: column; gap: 12px; margin-top: 28px; }
.th-faq-item { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; }
.th-faq-item summary { font-weight: 700; cursor: pointer; color: #0f172a; font-size: 15.5px; }
.th-faq-item p { margin: 10px 0 0; color: #475569; font-size: 14.5px; }
.th-contact-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 36px; box-shadow: 0 10px 28px rgba(15,23,42,0.06); }
.th-form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; margin-bottom: 12px; }
.th-input { width: 100%; box-sizing: border-box; padding: 12px 14px; border-radius: 10px; border: 1px solid #cbd5e1; font-family: inherit; font-size: 14.5px; }
.th-footer { background: #0f172a; color: #fff; padding: 48px 0 28px; }
.th-footer-inner { display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; flex-wrap: wrap; }
@media (max-width: 768px) {
  .th-h1 { font-size: 30px; }
  .th-hero { padding: 56px 0; }
  .th-section { padding: 52px 0; }
  .th-contact-box { padding: 24px; }
}`;

        return { html, css };
    }

    function getModularSections(websiteId, siteName) {
        const name = siteName || 'TechHub Site';
        const leadUrl = `/api/sites/${websiteId}/leads`;
        return [
            {
                id: 'pro-sec-navbar',
                label: 'Navbar Sticky (Responsive)',
                category: '🧩 Section Pro (VN)',
                media: '<div style="font-size:1.3rem;">🧭</div>',
                content: `
                <header style="position:sticky;top:0;z-index:40;background:#ffffff;border-bottom:1px solid #e2e8f0;padding:14px 20px;">
                  <div style="max-width:1120px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                    <a href="#top" style="font-weight:800;font-size:20px;color:#0f172a;text-decoration:none;">${name}</a>
                    <nav style="display:flex;align-items:center;gap:20px;flex-wrap:wrap;">
                      <a href="#features" style="color:#334155;font-weight:600;text-decoration:none;font-size:14px;">Tính năng</a>
                      <a href="#pricing" style="color:#334155;font-weight:600;text-decoration:none;font-size:14px;">Bảng giá</a>
                      <a href="#faq" style="color:#334155;font-weight:600;text-decoration:none;font-size:14px;">FAQ</a>
                      <a href="#contact" style="background:var(--th-primary,#2563eb);color:#fff;padding:8px 18px;border-radius:999px;font-weight:700;text-decoration:none;font-size:14px;">Tư vấn ngay</a>
                    </nav>
                  </div>
                </header>`
            },
            {
                id: 'pro-sec-hero-split',
                label: 'Hero 2 Cột (Chữ + Ảnh)',
                category: '🧩 Section Pro (VN)',
                media: '<div style="font-size:1.3rem;">🚀</div>',
                content: `
                <section style="padding:72px 20px;background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 100%);color:#fff;">
                  <div style="max-width:1120px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:36px;align-items:center;">
                    <div>
                      <span style="display:inline-block;padding:5px 14px;border-radius:999px;background:rgba(56,189,248,0.18);color:#7dd3fc;font-size:13px;font-weight:700;margin-bottom:14px;">✨ GIẢI PHÁP NỔI BẬT 2026</span>
                      <h1 style="font-size:38px;line-height:1.2;font-weight:800;margin:0 0 16px;">Nâng Tầm Thương Hiệu &amp; Bứt Phá Doanh Số</h1>
                      <p style="color:#cbd5e1;font-size:16.5px;line-height:1.65;margin:0 0 24px;">Giao diện chuẩn SEO, tải siêu nhanh trên điện thoại và tích hợp thu Lead khách hàng tự động.</p>
                      <div style="display:flex;gap:12px;flex-wrap:wrap;">
                        <a href="#contact" style="background:var(--th-primary,#2563eb);color:#fff;padding:12px 24px;border-radius:10px;font-weight:700;text-decoration:none;">Bắt Đầu Ngay</a>
                        <a href="#features" style="border:1px solid rgba(255,255,255,0.35);color:#fff;padding:12px 24px;border-radius:10px;font-weight:700;text-decoration:none;">Tìm Hiểu Thêm</a>
                      </div>
                    </div>
                    <div>
                      <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=900&q=80" alt="Minh họa giải pháp kinh doanh" style="width:100%;border-radius:18px;box-shadow:0 20px 40px rgba(0,0,0,0.35);display:block;" />
                    </div>
                  </div>
                </section>`
            },
            {
                id: 'pro-sec-stats',
                label: 'Thanh Con Số Ấn Tượng',
                category: '🧩 Section Pro (VN)',
                media: '<div style="font-size:1.3rem;">📈</div>',
                content: `
                <section style="padding:48px 20px;background:#ffffff;border-bottom:1px solid #e2e8f0;">
                  <div style="max-width:1120px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:20px;text-align:center;">
                    <div style="padding:16px;"><div style="font-size:34px;font-weight:800;color:var(--th-primary,#2563eb);">1.500+</div><div style="color:#475569;font-size:14px;font-weight:600;">Khách hàng tin dùng</div></div>
                    <div style="padding:16px;"><div style="font-size:34px;font-weight:800;color:var(--th-primary,#2563eb);">99.9%</div><div style="color:#475569;font-size:14px;font-weight:600;">Uptime ổn định</div></div>
                    <div style="padding:16px;"><div style="font-size:34px;font-weight:800;color:var(--th-primary,#2563eb);">24/7</div><div style="color:#475569;font-size:14px;font-weight:600;">Hỗ trợ kỹ thuật</div></div>
                    <div style="padding:16px;"><div style="font-size:34px;font-weight:800;color:var(--th-primary,#2563eb);">4.9/5★</div><div style="color:#475569;font-size:14px;font-weight:600;">Đánh giá hài lòng</div></div>
                  </div>
                </section>`
            },
            {
                id: 'pro-sec-features',
                label: 'Lưới 3 Cột Tính Năng',
                category: '🧩 Section Pro (VN)',
                media: '<div style="font-size:1.3rem;">⚡</div>',
                content: `
                <section id="features" style="padding:68px 20px;background:#f8fafc;">
                  <div style="max-width:1120px;margin:0 auto;">
                    <h2 style="text-align:center;font-size:30px;font-weight:800;color:#0f172a;margin:0 0 12px;">Vì Sao Khách Hàng Chọn Chúng Tôi?</h2>
                    <p style="text-align:center;color:#475569;max-width:600px;margin:0 auto 38px;">Quy trình minh bạch, tối ưu chi phí và cam kết đồng hành lâu dài.</p>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px;">
                      <div style="background:#fff;padding:28px;border-radius:16px;border:1px solid #e2e8f0;"><div style="font-size:28px;margin-bottom:10px;">⚡</div><h3 style="font-size:18px;font-weight:700;margin:0 0 8px;">Tốc Độ Vượt Trội</h3><p style="margin:0;color:#475569;font-size:14.5px;">Trang web tĩnh tối ưu hóa hình ảnh, điểm Core Web Vitals cao giúp giữ chân khách hàng.</p></div>
                      <div style="background:#fff;padding:28px;border-radius:16px;border:1px solid #e2e8f0;"><div style="font-size:28px;margin-bottom:10px;">🎯</div><h3 style="font-size:18px;font-weight:700;margin:0 0 8px;">Chuẩn SEO Google</h3><p style="margin:0;color:#475569;font-size:14.5px;">Tự động tạo sitemap, thẻ meta mô tả, Open Graph và JSON-LD cho từng trang.</p></div>
                      <div style="background:#fff;padding:28px;border-radius:16px;border:1px solid #e2e8f0;"><div style="font-size:28px;margin-bottom:10px;">🛡️</div><h3 style="font-size:18px;font-weight:700;margin:0 0 8px;">Bảo Hành Toàn Diện</h3><p style="margin:0;color:#475569;font-size:14.5px;">Đội ngũ kỹ thuật sẵn sàng hỗ trợ tùy chỉnh và xử lý sự cố nhanh chóng.</p></div>
                    </div>
                  </div>
                </section>`
            },
            {
                id: 'pro-sec-pricing',
                label: 'Bảng Giá 3 Gói Nổi Bật',
                category: '🧩 Section Pro (VN)',
                media: '<div style="font-size:1.3rem;">💎</div>',
                content: `
                <section id="pricing" style="padding:70px 20px;background:#ffffff;">
                  <div style="max-width:1120px;margin:0 auto;">
                    <h2 style="text-align:center;font-size:30px;font-weight:800;color:#0f172a;margin:0 0 36px;">Bảng Giá Minh Bạch</h2>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px;">
                      <div style="border:1px solid #e2e8f0;border-radius:16px;padding:28px;"><h3 style="margin:0;font-size:18px;font-weight:700;">Gói Cơ Bản</h3><div style="font-size:28px;font-weight:800;color:var(--th-primary,#2563eb);margin:10px 0 18px;">499.000đ</div><ul style="padding:0;margin:0 0 22px;list-style:none;color:#475569;font-size:14px;line-height:2;"><li>✓ Thiết kế Landing Page 1 trang</li><li>✓ Chuẩn hiển thị di động</li><li>✓ Bảo hành kỹ thuật 6 tháng</li></ul><a href="#contact" style="display:block;text-align:center;padding:11px;border-radius:10px;background:#f1f5f9;color:#0f172a;font-weight:700;text-decoration:none;">Đăng Ký</a></div>
                      <div style="border:2px solid var(--th-primary,#2563eb);border-radius:16px;padding:28px;box-shadow:0 14px 30px rgba(37,99,235,0.12);"><div style="display:inline-block;background:var(--th-primary,#2563eb);color:#fff;font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;margin-bottom:8px;">PHỔ BIẾN NHẤT</div><h3 style="margin:0;font-size:18px;font-weight:700;">Gói Doanh Nghiệp</h3><div style="font-size:28px;font-weight:800;color:var(--th-primary,#2563eb);margin:10px 0 18px;">1.490.000đ</div><ul style="padding:0;margin:0 0 22px;list-style:none;color:#475569;font-size:14px;line-height:2;"><li>✓ Website đa trang chuẩn SEO</li><li>✓ Form thu khách hàng + Thông báo</li><li>✓ Gắn tên miền riêng + SSL</li></ul><a href="#contact" style="display:block;text-align:center;padding:11px;border-radius:10px;background:var(--th-primary,#2563eb);color:#fff;font-weight:700;text-decoration:none;">Chọn Gói Này</a></div>
                      <div style="border:1px solid #e2e8f0;border-radius:16px;padding:28px;"><h3 style="margin:0;font-size:18px;font-weight:700;">Gói Theo Yêu Cầu</h3><div style="font-size:28px;font-weight:800;color:var(--th-primary,#2563eb);margin:10px 0 18px;">Liên Hệ</div><ul style="padding:0;margin:0 0 22px;list-style:none;color:#475569;font-size:14px;line-height:2;"><li>✓ Tính năng nghiệp vụ riêng</li><li>✓ Tích hợp API &amp; Thanh toán</li><li>✓ Hỗ trợ kỹ sư 1:1</li></ul><a href="#contact" style="display:block;text-align:center;padding:11px;border-radius:10px;background:#f1f5f9;color:#0f172a;font-weight:700;text-decoration:none;">Nhận Báo Giá</a></div>
                    </div>
                  </div>
                </section>`
            },
            {
                id: 'pro-sec-testimonials',
                label: 'Đánh Giá Khách Hàng',
                category: '🧩 Section Pro (VN)',
                media: '<div style="font-size:1.3rem;">💬</div>',
                content: `
                <section style="padding:68px 20px;background:#f8fafc;">
                  <div style="max-width:1120px;margin:0 auto;">
                    <h2 style="text-align:center;font-size:30px;font-weight:800;color:#0f172a;margin:0 0 36px;">Khách Hàng Nói Gì Về Chúng Tôi</h2>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:22px;">
                      <div style="background:#fff;padding:24px;border-radius:16px;border:1px solid #e2e8f0;"><div style="color:#f59e0b;margin-bottom:8px;">★★★★★</div><p style="margin:0 0 14px;color:#334155;font-size:14.5px;">“Giao diện làm rất nhanh, khách vào xem trên điện thoại mượt và form liên hệ đổ về thông báo tức thì.”</p><strong style="font-size:14px;color:#0f172a;">Anh Minh Quân</strong> <span style="font-size:12.5px;color:#64748b;">— Chủ Shop Thời Trang</span></div>
                      <div style="background:#fff;padding:24px;border-radius:16px;border:1px solid #e2e8f0;"><div style="color:#f59e0b;margin-bottom:8px;">★★★★★</div><p style="margin:0 0 14px;color:#334155;font-size:14.5px;">“Tôi không biết code nhưng vẫn tự đổi được nội dung, hình ảnh và bảng giá chỉ trong 15 phút.”</p><strong style="font-size:14px;color:#0f172a;">Chị Thảo Vy</strong> <span style="font-size:12.5px;color:#64748b;">— Quản lý Spa</span></div>
                      <div style="background:#fff;padding:24px;border-radius:16px;border:1px solid #e2e8f0;"><div style="color:#f59e0b;margin-bottom:8px;">★★★★★</div><p style="margin:0 0 14px;color:#334155;font-size:14.5px;">“Điểm SEO rất ổn, xuất bản xong có thể xuất ZIP mang đi hosting nào cũng chạy ngon lành.”</p><strong style="font-size:14px;color:#0f172a;">Anh Đức Thịnh</strong> <span style="font-size:12.5px;color:#64748b;">— Tư vấn BĐS</span></div>
                    </div>
                  </div>
                </section>`
            },
            {
                id: 'pro-sec-faq',
                label: 'FAQ Hỏi Đáp Đóng Mở',
                category: '🧩 Section Pro (VN)',
                media: '<div style="font-size:1.3rem;">❓</div>',
                content: `
                <section id="faq" style="padding:68px 20px;background:#ffffff;">
                  <div style="max-width:800px;margin:0 auto;">
                    <h2 style="text-align:center;font-size:30px;font-weight:800;color:#0f172a;margin:0 0 28px;">Câu Hỏi Thường Gặp</h2>
                    <details open style="border:1px solid #e2e8f0;border-radius:12px;padding:16px 20px;margin-bottom:12px;background:#fff;"><summary style="font-weight:700;cursor:pointer;color:#0f172a;">Thời gian hoàn thiện một website mất bao lâu?</summary><p style="margin:10px 0 0;color:#475569;font-size:14.5px;">Với các mẫu có sẵn, bạn có thể hoàn thiện và xuất bản chỉ trong vòng 15–30 phút.</p></details>
                    <details style="border:1px solid #e2e8f0;border-radius:12px;padding:16px 20px;margin-bottom:12px;background:#fff;"><summary style="font-weight:700;cursor:pointer;color:#0f172a;">Website có tự động hiển thị chuẩn trên điện thoại không?</summary><p style="margin:10px 0 0;color:#475569;font-size:14.5px;">Có, toàn bộ lưới và section đều sử dụng responsive CSS chuẩn di động và máy tính bảng.</p></details>
                    <details style="border:1px solid #e2e8f0;border-radius:12px;padding:16px 20px;background:#fff;"><summary style="font-weight:700;cursor:pointer;color:#0f172a;">Tôi có thể tải mã nguồn tĩnh HTML/CSS về máy không?</summary><p style="margin:10px 0 0;color:#475569;font-size:14.5px;">Có, bạn có thể nhấn nút Export ZIP bất cứ lúc nào để tải toàn bộ HTML/CSS, sitemap.xml và robots.txt.</p></details>
                  </div>
                </section>`
            },
            {
                id: 'pro-sec-lead-form',
                label: 'Form Liên Hệ (Lưu Dashboard)',
                category: '🧩 Section Pro (VN)',
                media: '<div style="font-size:1.3rem;">📩</div>',
                content: `
                <section id="contact" style="padding:68px 20px;background:#f8fafc;">
                  <div style="max-width:640px;margin:0 auto;background:#fff;border:1px solid #e2e8f0;border-radius:20px;padding:34px;box-shadow:0 12px 30px rgba(15,23,42,0.06);">
                    <h2 style="text-align:center;font-size:26px;font-weight:800;margin:0 0 8px;color:#0f172a;">Đăng Ký Tư Vấn Ngay</h2>
                    <p style="text-align:center;color:#475569;margin:0 0 22px;font-size:14.5px;">Dữ liệu được lưu thẳng vào Dashboard và gửi thông báo cho chủ website.</p>
                    <form class="th-lead-form" action="${leadUrl}" method="POST" onsubmit="event.preventDefault();var f=this,b=f.querySelector('button[type=submit]'),msg=f.querySelector('.th-form-status');if(b){b.disabled=true;b.innerText='Đang gửi...';}fetch(f.getAttribute('action'),{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify({customer_name:f.customer_name.value,phone:f.phone.value,email:f.email.value,message:f.message.value,page_slug:location.pathname,hp_field:f.hp_field?f.hp_field.value:''})}).then(function(r){return r.json().then(function(d){return{ok:r.ok,d:d}})}).then(function(res){if(res.ok&&res.d.success){if(msg){msg.style.color='#059669';msg.innerText=res.d.message||'Đã gửi thành công!';}f.reset();}else{if(msg){msg.style.color='#dc2626';msg.innerText=res.d.message||'Vui lòng kiểm tra lại thông tin.';}}}).catch(function(){if(msg){msg.style.color='#dc2626';msg.innerText='Lỗi kết nối!';}}).finally(function(){if(b){b.disabled=false;b.innerText='Gửi Thông Tin →';}});">
                      <input type="text" name="hp_field" value="" style="display:none;" tabindex="-1" />
                      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;margin-bottom:12px;">
                        <input type="text" name="customer_name" required placeholder="Họ tên của bạn *" style="padding:12px;border:1px solid #cbd5e1;border-radius:10px;width:100%;box-sizing:border-box;" />
                        <input type="tel" name="phone" required placeholder="Số điện thoại *" style="padding:12px;border:1px solid #cbd5e1;border-radius:10px;width:100%;box-sizing:border-box;" />
                      </div>
                      <input type="email" name="email" placeholder="Email" style="padding:12px;border:1px solid #cbd5e1;border-radius:10px;width:100%;box-sizing:border-box;margin-bottom:12px;" />
                      <textarea name="message" rows="3" placeholder="Nội dung cần tư vấn..." style="padding:12px;border:1px solid #cbd5e1;border-radius:10px;width:100%;box-sizing:border-box;margin-bottom:16px;"></textarea>
                      <button type="submit" style="width:100%;padding:13px;border:none;border-radius:10px;background:var(--th-primary,#2563eb);color:#fff;font-weight:700;font-size:15px;cursor:pointer;">Gửi Thông Tin →</button>
                      <div class="th-form-status" style="margin-top:12px;text-align:center;font-weight:700;font-size:14px;"></div>
                    </form>
                  </div>
                </section>`
            },
            {
                id: 'pro-sec-floating-cta',
                label: 'Nút Nổi Zalo / Hotline',
                category: '🧩 Section Pro (VN)',
                media: '<div style="font-size:1.3rem;">📞</div>',
                content: `
                <div style="position:fixed;bottom:20px;right:20px;z-index:99;display:flex;flex-direction:column;gap:10px;">
                  <a href="https://zalo.me/0866655803" target="_blank" rel="noopener noreferrer" style="background:#0068ff;color:#fff;padding:11px 16px;border-radius:999px;font-weight:800;font-size:13.5px;text-decoration:none;box-shadow:0 8px 20px rgba(0,104,255,0.35);">💬 Chat Zalo</a>
                  <a href="tel:0866655803" style="background:#16a34a;color:#fff;padding:11px 16px;border-radius:999px;font-weight:800;font-size:13.5px;text-decoration:none;box-shadow:0 8px 20px rgba(22,163,74,0.35);">📞 0866 655 803</a>
                </div>`
            },
            {
                id: 'pro-sec-footer',
                label: 'Footer 4 Cột Doanh Nghiệp',
                category: '🧩 Section Pro (VN)',
                media: '<div style="font-size:1.3rem;">🏁</div>',
                content: `
                <footer style="background:#0f172a;color:#e2e8f0;padding:56px 20px 28px;">
                  <div style="max-width:1120px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:28px;">
                    <div><h4 style="color:#fff;margin:0 0 12px;font-size:17px;">${name}</h4><p style="margin:0;color:#94a3b8;font-size:14px;line-height:1.6;">Cung cấp giải pháp và dịch vụ uy tín, tận tâm phục vụ khách hàng toàn quốc.</p></div>
                    <div><h4 style="color:#fff;margin:0 0 12px;font-size:15px;">Liên Kết Nhanh</h4><ul style="list-style:none;padding:0;margin:0;line-height:2;font-size:14px;"><li><a href="#features" style="color:#94a3b8;text-decoration:none;">Tính năng</a></li><li><a href="#pricing" style="color:#94a3b8;text-decoration:none;">Bảng giá</a></li><li><a href="#faq" style="color:#94a3b8;text-decoration:none;">Hỏi đáp</a></li></ul></div>
                    <div><h4 style="color:#fff;margin:0 0 12px;font-size:15px;">Hỗ Trợ Khách Hàng</h4><ul style="list-style:none;padding:0;margin:0;line-height:2;font-size:14px;color:#94a3b8;"><li>Hotline: 0866 655 803</li><li>Zalo: 0866 655 803</li><li>Giờ làm việc: 8h – 21h</li></ul></div>
                    <div><h4 style="color:#fff;margin:0 0 12px;font-size:15px;">Kết Nối</h4><a href="#contact" style="display:inline-block;background:var(--th-primary,#2563eb);color:#fff;padding:10px 18px;border-radius:10px;text-decoration:none;font-weight:700;font-size:13.5px;">Đặt Lịch Tư Vấn →</a></div>
                  </div>
                  <div style="max-width:1120px;margin:28px auto 0;padding-top:18px;border-top:1px solid #1e293b;text-align:center;color:#64748b;font-size:13px;">© 2026 ${name}. All rights reserved.</div>
                </footer>`
            }
        ];
    }

    return {
        THEMES,
        FONTS,
        buildIndustryPage,
        getModularSections,
    };
})();
