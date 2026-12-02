@extends('layouts.app')

@section('meta_title', 'Giới Thiệu & Liên Hệ (Independent Developer) | TechHub')
@section('meta_description', 'Thông tin giới thiệu dự án cá nhân TechHub — nền tảng công cụ lập trình online, Website Builder và dịch vụ thiết kế website, phần mềm tiện ích.')
@section('canonical_url', route('legal.about'))
@section('disable_en_hreflang', '1')

@section('content')
<section style="padding: 2.5rem 0 4.5rem;">
    <div class="container" style="max-width: 920px;">
        <div class="breadcrumb" style="margin-bottom: 1.5rem;">
            <a href="{{ url('/') }}">{{ __('home') }}</a>
            <span>/</span>
            <span style="color: var(--text-main); font-weight: 600;">Giới Thiệu &amp; Liên Hệ</span>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-xl); padding: 2.25rem; box-shadow: var(--shadow-card);">
            <div style="display: inline-flex; align-items: center; gap: 0.45rem; background: rgba(37,99,235,0.1); color: #2563eb; padding: 0.3rem 0.8rem; border-radius: 999px; font-size: 0.78rem; font-weight: 700; margin-bottom: 1rem;">
                <span>👨‍💻</span> <span>DỰ ÁN CÁ NHÂN — INDEPENDENT DEVELOPER</span>
            </div>

            <h1 style="font-size: 2rem; font-weight: 800; color: var(--text-main); margin-bottom: 1rem;">
                Giới Thiệu Về TechHub (muabanwebsite.io.vn)
            </h1>

            <p style="color: var(--text-sub); line-height: 1.75; margin-bottom: 1.5rem;">
                <strong>TechHub</strong> là dự án cá nhân được phát triển và vận hành bởi <strong>Independent Developer (Lập trình viên độc lập)</strong> tại Việt Nam. Website đóng vai trò là không gian chia sẻ công cụ lập trình miễn phí, trình tạo trang web thử nghiệm (Website Builder) và trang giới thiệu (Portfolio / Showcase) các mẫu website, mã nguồn và phần mềm tiện ích do cá nhân tự phát triển.
            </p>

            <div style="background: rgba(16,185,129,0.08); border: 1px solid rgba(16,185,129,0.25); border-radius: var(--radius-md); padding: 1.15rem 1.25rem; margin-bottom: 1.75rem;">
                <h2 style="font-size: 1rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.45rem;">
                    📌 Minh Bạch Tư Cách Vận Hành
                </h2>
                <p style="font-size: 0.9rem; color: var(--text-sub); line-height: 1.7; margin: 0;">
                    Đây là trang giới thiệu cá nhân (không phải pháp nhân công ty hay sàn giao dịch thương mại điện tử). Website <strong>không tích hợp giỏ hàng và không thu thanh toán trực tuyến tự động</strong>. Mọi nhu cầu thiết kế website, tùy biến phần mềm hoặc nhận báo giá đều được trao đổi, thống nhất trực tiếp giữa khách hàng và tác giả trước khi triển khai.
                </p>
            </div>

            <h2 style="font-size: 1.25rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.75rem;">
                1. Các Mảng Hoạt Động Chính
            </h2>
            <ul style="color: var(--text-sub); line-height: 1.8; padding-left: 1.25rem; margin-bottom: 1.75rem;">
                <li><strong>Kho Công Cụ Online Miễn Phí:</strong> Hỗ trợ developer và SEO (JSON Formatter, JWT Debugger, Regex, Sitemap, Schema...).</li>
                <li><strong>Website Builder:</strong> Trình dựng landing page nhanh phục vụ thử nghiệm giao diện hợp pháp.</li>
                <li><strong>Showcase Website &amp; Tool:</strong> Giới thiệu các mẫu website bán hàng/doanh nghiệp, source code sạch và phần mềm desktop tự động hóa quy trình làm việc hợp pháp.</li>
                <li><strong>Dịch Vụ Thiết Kế Web, Lập Trình Tool &amp; Tư Vấn Kỹ Thuật Dự Án CNTT:</strong> Nhận thiết kế website, web app, lập trình công cụ theo yêu cầu và tư vấn kỹ thuật 1-1, sửa lỗi (debug), xây dựng dự án mẫu (prototype) tham khảo cho sinh viên CNTT.</li>
            </ul>

            <h2 style="font-size: 1.25rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.75rem;">
                2. Thông Tin Liên Hệ Trực Tiếp
            </h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
                <div style="background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1rem;">
                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.25rem;">Zalo Hỗ Trợ &amp; Tư Vấn</div>
                    <a href="https://zalo.me/0866655803" target="_blank" rel="noopener" style="font-weight: 800; color: #0068ff; text-decoration: none; font-size: 1.05rem;">
                        0866655803 ↗
                    </a>
                </div>
                <div style="background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 1rem;">
                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.25rem;">Telegram</div>
                    <a href="https://t.me/hoannm" target="_blank" rel="noopener" style="font-weight: 800; color: #229ed9; text-decoration: none; font-size: 1.05rem;">
                        @hoannm ↗
                    </a>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; padding-top: 1rem; border-top: 1px solid var(--border-subtle);">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">Xem Showcase Website &amp; Tool</a>
                <a href="{{ route('services.index') }}" class="btn btn-secondary btn-sm">Dịch Vụ Thiết Kế &amp; Tư Vấn CNTT</a>
                <a href="{{ route('legal.terms') }}" class="btn btn-secondary btn-sm">Điều Khoản Sử Dụng</a>
                <a href="{{ route('legal.privacy') }}" class="btn btn-secondary btn-sm">Chính Sách Bảo Mật</a>
                <a href="{{ route('legal.warranty') }}" class="btn btn-secondary btn-sm">Bàn Giao &amp; Hỗ Trợ</a>
            </div>
        </div>
    </div>
</section>
@endsection
