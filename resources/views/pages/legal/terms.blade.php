@extends('layouts.app')

@section('meta_title', 'Điều Khoản Sử Dụng & Quy Định Tuân Thủ | TechHub')
@section('meta_description', 'Điều khoản sử dụng website, công cụ online, Website Builder và phần mềm/source code giới thiệu trên TechHub.')
@section('canonical_url', route('legal.terms'))
@section('disable_en_hreflang', '1')

@section('content')
<section style="padding: 2.5rem 0 4.5rem;">
    <div class="container" style="max-width: 920px;">
        <div class="breadcrumb" style="margin-bottom: 1.5rem;">
            <a href="{{ url('/') }}">{{ __('home') }}</a>
            <span>/</span>
            <span style="color: var(--text-main); font-weight: 600;">Điều Khoản Sử Dụng</span>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-xl); padding: 2.25rem; box-shadow: var(--shadow-card);">
            <h1 style="font-size: 2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.5rem;">
                Điều Khoản Sử Dụng Dịch Vụ &amp; Phần Mềm
            </h1>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.75rem;">
                Cập nhật lần cuối: {{ date('d/m/Y') }} • Áp dụng cho TechHub (muabanwebsite.io.vn)
            </p>

            <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.6rem;">
                1. Phạm Vi &amp; Mục Đích Website
            </h2>
            <p style="color: var(--text-sub); line-height: 1.75; margin-bottom: 1.35rem;">
                TechHub cung cấp các công cụ tiện ích trực tuyến miễn phí, trình tạo trang thử nghiệm (Website Builder) và giới thiệu các sản phẩm website, mã nguồn, phần mềm do cá nhân phát triển. Bằng việc truy cập hoặc gửi yêu cầu tư vấn, bạn đồng ý tuân thủ đầy đủ các điều khoản dưới đây.
            </p>

            <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.6rem;">
                2. Quy Định Nghiêm Cấm Khi Sử Dụng Website Builder &amp; Công Cụ Online
            </h2>
            <ul style="color: var(--text-sub); line-height: 1.8; padding-left: 1.25rem; margin-bottom: 1.35rem;">
                <li>Nghiêm cấm sử dụng Website Builder hoặc bất kỳ tính năng nào để tạo, lưu trữ hoặc phát tán nội dung lừa đảo (phishing), giả mạo tổ chức/cá nhân, cờ bạc, cá độ, nội dung đồi trụy, mã độc hoặc nội dung trái pháp luật Việt Nam.</li>
                <li>Nghiêm cấm lợi dụng các công cụ kiểm tra mạng/API để tấn công, quét cổng trái phép hoặc làm gián đoạn hệ thống của bên thứ ba.</li>
                <li>Quản trị viên có quyền tạm khóa, gỡ bỏ ngay lập tức các trang xuất bản hoặc tài khoản vi phạm mà không cần thông báo trước.</li>
            </ul>

            <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.6rem;">
                3. Quy Định Sử Dụng Phần Mềm &amp; Mã Nguồn (Source Code / Tool)
            </h2>
            <ul style="color: var(--text-sub); line-height: 1.8; padding-left: 1.25rem; margin-bottom: 1.35rem;">
                <li><strong>Chỉ sử dụng hợp pháp &amp; chính chủ:</strong> Phần mềm hỗ trợ quản lý nội dung, biên tập video, lên lịch đăng bài chỉ được phép sử dụng trên tài khoản, trang và dữ liệu thuộc quyền sở hữu hợp pháp của người dùng hoặc có sự cho phép rõ ràng.</li>
                <li><strong>Tôn trọng bản quyền:</strong> Nghiêm cấm sử dụng phần mềm để sao chép, chỉnh sửa, đăng tải lại nội dung (video, hình ảnh, bài viết) của bên thứ ba khi chưa có bản quyền hoặc giấy phép sử dụng.</li>
                <li><strong>Tuân thủ nền tảng thứ ba:</strong> Người dùng tự chịu trách nhiệm về nội dung đăng tải và việc tuân thủ Điều khoản dịch vụ (ToS) của các nền tảng (Facebook, TikTok, YouTube, Shopee...) cũng như quy định pháp luật hiện hành.</li>
                <li><strong>Giới hạn phân phối:</strong> Không sao chép, bẻ khóa, bán lại hoặc phát tán công khai mã nguồn/bộ cài đặt thương mại khi chưa có thỏa thuận bằng văn bản từ tác giả.</li>
            </ul>

            <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.6rem;">
                4. Báo Cáo Vi Phạm &amp; Gỡ Bỏ Nội Dung
            </h2>
            <p style="color: var(--text-sub); line-height: 1.75; margin-bottom: 0;">
                Nếu bạn phát hiện trang được tạo qua Website Builder hoặc nội dung trên website có dấu hiệu vi phạm bản quyền hay pháp luật, vui lòng liên hệ ngay qua Zalo <a href="https://zalo.me/0866655803" target="_blank" rel="noopener" style="color: var(--accent-indigo); font-weight: 700;">0866655803</a> hoặc Telegram <a href="https://t.me/hoannm" target="_blank" rel="noopener" style="color: var(--accent-indigo); font-weight: 700;">@hoannm</a> để được xử lý và gỡ bỏ kịp thời.
            </p>
        </div>
    </div>
</section>
@endsection
