<?php

declare(strict_types=1);

use Database\Seeders\AdminAndSettingsSeeder;
use Database\Seeders\DigitalDealSeeder;
use Domain\Deal\Entities\DigitalDeal;
use Domain\User\Entities\User;

beforeEach(function (): void {
    $this->seed(AdminAndSettingsSeeder::class);
    $this->seed(DigitalDealSeeder::class);
});

it('renders public deals catalog page without fake metrics or escrow claims', function (): void {
    $response = $this->get('/deals');

    $response->assertStatus(200)
        ->assertSee('Cửa Hàng Tài Khoản AI')
        ->assertSee('Nâng Cấp Google AI Pro (Gemini Pro + 5TB + Antigravity)')
        ->assertSee('Bảo Hành Full')
        ->assertSee('Test trước — OK mới thanh toán')
        ->assertSee('50.000')
        ->assertSee('application/ld+json')
        ->assertSee('BreadcrumbList')
        ->assertDontSee('Bảo Vệ Bởi Escrow')
        ->assertDontSee('bảo lưu thanh toán 72h')
        ->assertDontSee('Đã bán 7,700')
        ->assertDontSee('346 đánh giá');
});

it('renders single deal show page with transparent commitments and contact buttons', function (): void {
    $response = $this->get('/deals/gemini-pro-5tb-antigravity-1-nam');

    $response->assertStatus(200)
        ->assertSee('Nâng Cấp Google AI Pro (Gemini Pro + 5TB + Antigravity)')
        ->assertSee('1 Slot Add Family trên Email Cá Nhân (12 Tháng)')
        ->assertSee('Tài Khoản Quản Lý Nhóm Family 12 Tháng (Tự Thêm 5 Slot)')
        ->assertSee('0866655803')
        ->assertSee('https://t.me/hoannm')
        ->assertSee('Dữ liệu riêng tư')
        ->assertSee('Test trước, OK mới thanh toán')
        ->assertSee('Kiểm tra OK mới thanh toán')
        ->assertSee('Bảo hành full 12 tháng')
        ->assertSee('application/ld+json')
        ->assertSee('BreadcrumbList')
        ->assertDontSee('Bảo vệ bởi Escrow')
        ->assertDontSee('Giữ tiền 72h')
        ->assertDontSee('7,700 Đã bán');
});

it('allows admin to manage deals in admin panel', function (): void {
    $admin = User::where('role', 'admin')->first();

    $response = $this->actingAs($admin)->get('/admin/deals');
    $response->assertStatus(200)
        ->assertSee('Quản Lý Tài Khoản AI & Deals')
        ->assertSee('gemini-pro-5tb-antigravity-1-nam');
});

it('allows admin to create a new deal with honest commitments', function (): void {
    $admin = User::where('role', 'admin')->first();

    $response = $this->actingAs($admin)->post('/admin/deals', [
        'name'                => 'Gói Hỗ Trợ Cấu Hình Dev Environment',
        'category'            => 'Developer Tools',
        'price'               => 199000,
        'original_price'      => null,
        'discount_percentage' => 0,
        'stock_status'        => 'in_stock',
        'zalo_contact'        => '0866655803',
        'telegram_contact'    => 'https://t.me/hoannm',
        'is_active'           => 1,
        'is_featured'         => 1,
        'variants'            => [
            ['name' => 'Gói Hỗ Trợ Cơ Bản', 'price' => 199000],
        ],
    ]);

    $response->assertRedirect('/admin/deals');
    $this->assertDatabaseHas('digital_deals', [
        'slug'  => 'goi-ho-tro-cau-hinh-dev-environment',
        'price' => 199000,
    ]);
});

it('allows admin to toggle deal active status', function (): void {
    $admin = User::where('role', 'admin')->first();
    $deal = DigitalDeal::first();

    $initialStatus = $deal->is_active;

    $response = $this->actingAs($admin)->post("/admin/deals/{$deal->id}/toggle");
    $response->assertRedirect();

    $this->assertDatabaseHas('digital_deals', [
        'id'        => $deal->id,
        'is_active' => ! $initialStatus,
    ]);
});
