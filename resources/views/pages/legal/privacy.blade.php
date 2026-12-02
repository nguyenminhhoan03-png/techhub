@extends('layouts.app')

@section('meta_title', 'Chính Sách Bảo Mật Dữ Liệu Cá Nhân | TechHub')
@section('meta_description', 'Chính sách thu thập, sử dụng và bảo vệ thông tin cá nhân trên TechHub theo nguyên tắc minh bạch và tôn trọng quyền riêng tư.')
@section('canonical_url', route('legal.privacy'))
@section('disable_en_hreflang', '1')

@section('content')
<section style="padding: 2.5rem 0 4.5rem;">
    <div class="container" style="max-width: 920px;">
        <div class="breadcrumb" style="margin-bottom: 1.5rem;">
            <a href="{{ url('/') }}">{{ __('home') }}</a>
            <span>/</span>
            <span style="color: var(--text-main); font-weight: 600;">Chính Sách Bảo Mật</span>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-xl); padding: 2.25rem; box-shadow: var(--shadow-card);">
            <h1 style="font-size: 2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.5rem;">
                Chính Sách Bảo Mật Dữ Liệu Cá Nhân
            </h1>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.75rem;">
                Cập nhật lần cuối: {{ date('d/m/Y') }} • Áp dụng cho TechHub (muabanwebsite.io.vn)
            </p>

            <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.6rem;">
                1. Thông Tin Chúng Tôi Thu Thập
            </h2>
            <ul style="color: var(--text-sub); line-height: 1.8; padding-left: 1.25rem; margin-bottom: 1.35rem;">
                <li><strong>Thông tin tài khoản:</strong> Tên hiển thị, địa chỉ email và mật khẩu (được mã hóa một chiều) khi bạn tự nguyện đăng ký tài khoản sử dụng Website Builder.</li>
                <li><strong>Thông tin yêu cầu tư vấn:</strong> Họ tên, kênh liên hệ (Zalo, Telegram, Email hoặc Số điện thoại) và nội dung nhu cầu khi bạn gửi biểu mẫu nhận tư vấn/báo giá sản phẩm.</li>
                <li><strong>Dữ liệu kỹ thuật cơ bản:</strong> Địa chỉ IP khi gửi biểu mẫu (nhằm chống spam/tấn công) và thống kê lượt truy cập tổng hợp (nếu Google Analytics được kích hoạt).</li>
            </ul>

            <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.6rem;">
                2. Mục Đích Sử Dụng Thông Tin
            </h2>
            <ul style="color: var(--text-sub); line-height: 1.8; padding-left: 1.25rem; margin-bottom: 1.35rem;">
                <li>Xác thực đăng nhập và lưu trữ dự án trang web cá nhân trong Website Builder.</li>
                <li>Liên hệ phản hồi, tư vấn kỹ thuật và báo giá theo đúng yêu cầu bạn đã gửi.</li>
                <li>Bảo vệ hệ thống khỏi spam, lạm dụng và cải thiện trải nghiệm người dùng.</li>
            </ul>

            <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.6rem;">
                3. Cam Kết Bảo Mật &amp; Không Chia Sẻ
            </h2>
            <p style="color: var(--text-sub); line-height: 1.75; margin-bottom: 1.35rem;">
                Chúng tôi <strong>không bán, không cho thuê và không trao đổi</strong> thông tin cá nhân của bạn cho bất kỳ bên thứ ba nào vì mục đích tiếp thị hoặc thương mại. Dữ liệu đầu vào tại các công cụ xử lý trực tuyến (JSON, JWT, Regex, Proxy Checker...) được xử lý tức thời, không lưu trữ lâu dài nội dung nhạy cảm.
            </p>

            <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.6rem;">
                4. Quyền Kiểm Soát &amp; Xóa Dữ Liệu Của Bạn
            </h2>
            <p style="color: var(--text-sub); line-height: 1.75; margin-bottom: 0;">
                Bạn có quyền yêu cầu xem lại, chỉnh sửa hoặc xóa vĩnh viễn tài khoản và dữ liệu yêu cầu tư vấn của mình bất kỳ lúc nào bằng cách nhắn tin qua Zalo <a href="https://zalo.me/0866655803" target="_blank" rel="noopener" style="color: var(--accent-indigo); font-weight: 700;">0866655803</a> hoặc Telegram <a href="https://t.me/hoannm" target="_blank" rel="noopener" style="color: var(--accent-indigo); font-weight: 700;">@hoannm</a>.
            </p>
        </div>
    </div>
</section>
@endsection
