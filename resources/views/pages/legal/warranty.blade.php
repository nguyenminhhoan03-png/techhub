@extends('layouts.app')

@section('meta_title', 'Chính Sách Bàn Giao & Hỗ Trợ Kỹ Thuật | TechHub')
@section('meta_description', 'Quy trình tư vấn, bàn giao mã nguồn/website/phần mềm và phạm vi hỗ trợ kỹ thuật minh bạch tại TechHub.')
@section('canonical_url', route('legal.warranty'))
@section('disable_en_hreflang', '1')

@section('content')
<section style="padding: 2.5rem 0 4.5rem;">
    <div class="container" style="max-width: 920px;">
        <div class="breadcrumb" style="margin-bottom: 1.5rem;">
            <a href="{{ url('/') }}">{{ __('home') }}</a>
            <span>/</span>
            <span style="color: var(--text-main); font-weight: 600;">Bàn Giao &amp; Hỗ Trợ Kỹ Thuật</span>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: var(--radius-xl); padding: 2.25rem; box-shadow: var(--shadow-card);">
            <h1 style="font-size: 2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.5rem;">
                Chính Sách Tư Vấn, Bàn Giao &amp; Hỗ Trợ Kỹ Thuật
            </h1>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.75rem;">
                Áp dụng cho sản phẩm Website, Source Code và Phần mềm do TechHub (Independent Developer) thực hiện.
            </p>

            <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.6rem;">
                1. Quy Trình Làm Việc &amp; Thỏa Thuận Trực Tiếp
            </h2>
            <p style="color: var(--text-sub); line-height: 1.75; margin-bottom: 0.75rem;">
                Website không thu tiền trực tuyến tự động. Mọi giao dịch được thực hiện theo quy trình 4 bước minh bạch:
            </p>
            <ol style="color: var(--text-sub); line-height: 1.8; padding-left: 1.25rem; margin-bottom: 1.35rem;">
                <li><strong>Xem Demo &amp; Tài Liệu:</strong> Khách hàng xem trước bản demo, danh sách tính năng và mức giá tham khảo trên web.</li>
                <li><strong>Trao Đổi &amp; Chốt Phạm Vi:</strong> Hai bên thống nhất rõ các hạng mục bàn giao, thời gian thực hiện, chi phí và điều kiện hỗ trợ qua Zalo/Telegram.</li>
                <li><strong>Triển Khai &amp; Nghiệm Thu:</strong> Cài đặt thử nghiệm hoặc bàn giao mã nguồn/bộ cài kèm tài liệu hướng dẫn để khách hàng kiểm tra đúng tính năng đã thống nhất.</li>
                <li><strong>Hỗ Trợ Sau Bàn Giao:</strong> Hỗ trợ sửa lỗi kỹ thuật phát sinh từ mã nguồn gốc theo thời hạn thỏa thuận của từng gói.</li>
            </ol>

            <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.6rem;">
                2. Phạm Vi Bảo Hành Kỹ Thuật
            </h2>
            <ul style="color: var(--text-sub); line-height: 1.8; padding-left: 1.25rem; margin-bottom: 1.35rem;">
                <li><strong>Được hỗ trợ miễn phí:</strong> Sửa các lỗi bug phát sinh trong mã nguồn gốc hoặc lỗi cài đặt ban đầu do cấu hình sai hướng dẫn.</li>
                <li><strong>Chi phí thỏa thuận riêng:</strong> Các yêu cầu phát triển thêm tính năng mới ngoài phạm vi ban đầu, chuyển server, hoặc nâng cấp khi nền tảng bên thứ ba thay đổi lớn về API/giao diện.</li>
                <li><strong>Không thuộc phạm vi bảo hành:</strong> Lỗi phát sinh do khách hàng tự ý sửa đổi mã nguồn, xóa dữ liệu, hoặc sử dụng phần mềm sai mục đích/vi phạm quy định nền tảng thứ ba.</li>
            </ul>

            <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.6rem;">
                3. Lưu Ý Về Hoàn Phí
            </h2>
            <p style="color: var(--text-sub); line-height: 1.75; margin-bottom: 0;">
                Vì sản phẩm số (mã nguồn, phần mềm) có đặc thù không thể thu hồi sau khi đã bàn giao toàn bộ tệp gốc, hai bên luôn ưu tiên <strong>xem demo trực tiếp và xác nhận kỹ trước khi bàn giao</strong>. Trường hợp không bàn giao được đúng tính năng cam kết ban đầu, khách hàng sẽ được hoàn lại chi phí theo đúng thỏa thuận giữa hai bên.
            </p>
        </div>
    </div>
</section>
@endsection
