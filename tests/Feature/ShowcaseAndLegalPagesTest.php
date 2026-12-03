<?php

declare(strict_types=1);

use Database\Seeders\AdminAndSettingsSeeder;
use Database\Seeders\ShowcaseProductSeeder;
use Domain\Showcase\Entities\ProductInquiry;
use Domain\Showcase\Entities\ShowcaseProduct;
use Domain\User\Entities\User;

beforeEach(function (): void {
    $this->seed(AdminAndSettingsSeeder::class);
    $this->seed(ShowcaseProductSeeder::class);
});

it('disables adsterra social bar script by default on public pages', function (): void {
    $response = $this->get('/');

    $response->assertStatus(200)
        ->assertDontSee('profitableratecpmnetwork.com')
        ->assertSee('Vận hành bởi Independent Developer');
});

it('renders all legal and transparency pages cleanly', function (): void {
    $this->get('/about')
        ->assertStatus(200)
        ->assertSee('Independent Developer');

    $this->get('/terms')
        ->assertStatus(200)
        ->assertSee('Website Builder');

    $this->get('/privacy')
        ->assertStatus(200)
        ->assertSee('Chính Sách Bảo Mật Dữ Liệu Cá Nhân');

    $this->get('/warranty')
        ->assertStatus(200)
        ->assertSee('Phạm Vi Bảo Hành Kỹ Thuật');
});

it('renders public showcase products index and supports type filter', function (): void {
    $this->get('/products')
        ->assertStatus(200)
        ->assertSee('Thiết Kế Website Bán Hàng')
        ->assertSee('ToolFB Studio')
        ->assertSee('VideoFlow Studio');

    $this->get('/products?type=desktop_tool')
        ->assertStatus(200)
        ->assertSee('ToolFB Studio')
        ->assertSee('VideoFlow Studio')
        ->assertDontSee('Thiết Kế Website Bán Hàng');
});

it('renders toolfb and videoflow detail pages with safe compliance notices and no prohibited claims', function (): void {
    $this->get('/products/toolfb-studio-quan-ly-noi-dung-affiliate-da-kenh')
        ->assertStatus(200)
        ->assertSee('ToolFB Studio')
        ->assertSee('Shopee Affiliate Open API')
        ->assertSee('Lưu Ý Phạm Vi Sử Dụng Hợp Pháp')
        ->assertSee('Gửi Yêu Cầu Tư Vấn')
        ->assertSee('application/ld+json')
        ->assertSee('BreadcrumbList')
        ->assertDontSee('Bảo vệ bởi Escrow')
        ->assertDontSee('vượt captcha')
        ->assertDontSee('nuôi nick clone');

    $this->get('/products/videoflow-studio-ai-vietsub-thuyet-minh-dang-video')
        ->assertStatus(200)
        ->assertSee('VideoFlow Studio')
        ->assertSee('Whisper AI')
        ->assertSee('Lưu Ý Phạm Vi Sử Dụng Hợp Pháp')
        ->assertSee('BreadcrumbList')
        ->assertDontSee('reup Douyin')
        ->assertDontSee('lách bản quyền');
});

it('stores consultation inquiry from product detail page and ignores honeypot spam', function (): void {
    $product = ShowcaseProduct::where('slug', 'toolfb-studio-quan-ly-noi-dung-affiliate-da-kenh')->firstOrFail();

    $response = $this->post('/products/inquiries', [
        'showcase_product_id' => $product->id,
        'selected_package'    => 'Gói Cá Nhân (1 Máy + Hướng Dẫn Sử Dụng)',
        'customer_name'       => 'Nguyễn Văn A',
        'contact_channel'     => 'zalo',
        'contact_value'       => '0901234567',
        'budget_range'        => '500k - 1tr',
        'message'             => 'Mình muốn tư vấn cài đặt ToolFB Studio cho fanpage bán đồ gia dụng.',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('product_inquiries', [
        'showcase_product_id' => $product->id,
        'customer_name'       => 'Nguyễn Văn A',
        'contact_channel'     => 'zalo',
        'status'              => 'new',
    ]);

    // Honeypot submission should not create a record
    $this->post('/products/inquiries', [
        'showcase_product_id' => $product->id,
        'customer_name'       => 'Spam Bot',
        'contact_channel'     => 'email',
        'contact_value'       => 'bot@spam.test',
        'message'             => 'Automated spam message content here.',
        'website_url_hp'      => 'http://spam.example.com',
    ])->assertRedirect();

    $this->assertDatabaseMissing('product_inquiries', [
        'customer_name' => 'Spam Bot',
    ]);
});

it('allows admin to create, toggle, update showcase products and manage inquiries', function (): void {
    /** @var User $admin */
    $admin = User::where('role', 'admin')->firstOrFail();

    $this->actingAs($admin)->get('/admin/products')
        ->assertStatus(200)
        ->assertSee('ToolFB Studio');

    $createResponse = $this->actingAs($admin)->post('/admin/products', [
        'name'             => 'Landing Page Bất Động Sản',
        'product_type'     => 'website_template',
        'category'         => 'Website',
        'price_from'       => 1200000,
        'tech_stack_raw'   => 'Laravel, Tailwind',
        'features_raw'     => "Tốc độ nhanh\nChuẩn SEO",
        'summary'          => 'Mẫu landing page giới thiệu dự án.',
        'is_active'        => 1,
        'is_featured'      => 0,
        'packages'         => [
            ['name' => 'Source Code', 'price' => 1200000, 'description' => 'Full source'],
        ],
    ]);

    $createResponse->assertRedirect('/admin/products');
    $created = ShowcaseProduct::where('slug', 'landing-page-bat-dong-san')->firstOrFail();

    $this->actingAs($admin)->post("/admin/products/{$created->id}/toggle")->assertRedirect();
    expect($created->fresh()->is_active)->toBeFalse();

    $inquiry = ProductInquiry::create([
        'showcase_product_id' => $created->id,
        'product_name'        => $created->name,
        'customer_name'       => 'Trần Thị B',
        'contact_channel'     => 'telegram',
        'contact_value'       => '@tranb',
        'message'             => 'Cần tư vấn triển khai website mẫu này.',
        'status'              => 'new',
    ]);

    $this->actingAs($admin)->get('/admin/inquiries')
        ->assertStatus(200)
        ->assertSee('Trần Thị B');

    $this->actingAs($admin)->put("/admin/inquiries/{$inquiry->id}", [
        'status'     => 'contacted',
        'admin_note' => 'Đã nhắn qua Telegram',
    ])->assertRedirect();

    $this->assertDatabaseHas('product_inquiries', [
        'id'         => $inquiry->id,
        'status'     => 'contacted',
        'admin_note' => 'Đã nhắn qua Telegram',
    ]);
});

it('renders custom services page cleanly with legal mentoring framing and seeded items', function (): void {
    $this->get('/services')
        ->assertStatus(200)
        ->assertSee('Thiết Kế Website, Code Tool &amp; Hỗ Trợ Đồ Án CNTT | TechHub', false)
        ->assertSee('Nhận Thiết Kế Website, Lập Trình Tool')
        ->assertSee('Tư Vấn Kỹ Thuật')
        ->assertSee('Dự Án Mẫu Đồ Án CNTT')
        ->assertSee('Phạm Vi Nhận Dự Án')
        ->assertSee('application/ld+json')
        ->assertSee('OfferCatalog')
        ->assertSee('FAQPage')
        ->assertSee('BreadcrumbList')
        ->assertSee('images/techhub-og.png')
        ->assertSee('Nhận Thiết Kế Website, Web App & Lập Trình Tool Theo Yêu Cầu')
        ->assertSee('Tư Vấn Kỹ Thuật, Fix Bug & Xây Dựng Dự Án Mẫu Đồ Án CNTT')
        ->assertSee('Node.js / NestJS')
        ->assertSee('Java / Spring Boot')
        ->assertSee('C# / .NET')
        ->assertSee('Flutter / React Native')
        ->assertDontSee('hreflang="en"', false)
        ->assertDontSee('nộp thay')
        ->assertDontSee('làm giả con dấu');
});

it('renders homepage featured custom services section, top-level /services nav, and valid SEO tags', function (): void {
    expect(file_exists(public_path('images/techhub-og.png')))->toBeTrue();
    expect(file_exists(public_path('images/logo.png')))->toBeTrue();

    $this->get('/')
        ->assertStatus(200)
        ->assertSee('Mua Bán &amp; Thiết Kế Website, Code Tool, Đồ Án CNTT | TechHub', false)
        ->assertSee('Nhận Thiết Kế Website, Lập Trình Tool &amp; Hỗ Trợ Đồ Án CNTT', false)
        ->assertSee('Thiết Kế &amp; Đồ Án', false)
        ->assertSee('/services')
        ->assertSee('/articles')
        ->assertSee('images/techhub-og.png')
        ->assertSee('images/logo.png')
        ->assertSee('hreflang="en"', false);
});

it('filters custom_service products on showcase index and accepts inquiries from /services', function (): void {
    $this->get('/products?type=custom_service')
        ->assertStatus(200)
        ->assertSee('Nhận Thiết Kế Website, Web App & Lập Trình Tool Theo Yêu Cầu')
        ->assertSee('Tư Vấn Kỹ Thuật, Fix Bug & Xây Dựng Dự Án Mẫu Đồ Án CNTT');

    $response = $this->from('/services')->post('/products/inquiries', [
        'showcase_product_id' => null,
        'product_name'        => 'Tư Vấn Kỹ Thuật & Dự Án Mẫu Đồ Án CNTT (1-1)',
        'selected_package'    => 'Gói Xây Dựng Dự Án Mẫu / Prototype Tham Khảo + Giải Thích Code 1-1',
        'customer_name'       => 'Lê Hoàng C',
        'contact_channel'     => 'zalo',
        'contact_value'       => '0912345678',
        'budget_range'        => '1 - 2 triệu',
        'message'             => 'Cần tư vấn thiết kế CSDL Laravel và hướng dẫn 1-1 đồ án website bán sách.',
    ]);

    $response->assertRedirect('/services')
        ->assertSessionHas('inquiry_success');

    $this->assertDatabaseHas('product_inquiries', [
        'showcase_product_id' => null,
        'product_name'        => 'Tư Vấn Kỹ Thuật & Dự Án Mẫu Đồ Án CNTT (1-1)',
        'customer_name'       => 'Lê Hoàng C',
        'status'              => 'new',
    ]);
});

it('includes /services in dynamic sitemap.xml', function (): void {
    $this->get('/sitemap.xml')
        ->assertStatus(200)
        ->assertSee('/services');
});

it('renders live demo preview frame with device switchers and admin demo toggle', function (): void {
    $demoDir = public_path('demos/test-sample-demo');
    if (! is_dir($demoDir)) {
        mkdir($demoDir, 0775, true);
    }
    file_put_contents($demoDir . '/index.html', '<html><body>Demo Index</body></html>');
    file_put_contents($demoDir . '/admin.html', '<html><body>Demo Admin</body></html>');

    try {
        $this->get('/demo/test-sample-demo')
            ->assertStatus(200)
            ->assertSee('noindex, nofollow')
            ->assertSee('Desktop')
            ->assertSee('Tablet')
            ->assertSee('Mobile')
            ->assertSee('Admin Demo')
            ->assertSee('/demos/test-sample-demo/index.html');

        $this->get('/demo/non-existent-demo-xyz')
            ->assertStatus(404);
    } finally {
        @unlink($demoDir . '/index.html');
        @unlink($demoDir . '/admin.html');
        @rmdir($demoDir);
    }
});

it('allows admin to export demo zip when a showcase product links to a local demo folder', function (): void {
    $demoDir = public_path('demos/test-sample-demo');
    if (! is_dir($demoDir)) {
        mkdir($demoDir, 0775, true);
    }
    file_put_contents($demoDir . '/index.html', '<html><body>Demo Index</body></html>');
    file_put_contents($demoDir . '/README.md', '# Sample Demo');

    try {
        $product = ShowcaseProduct::create([
            'slug'         => 'test-sample-demo-product',
            'name'         => 'Test Sample Demo Product',
            'product_type' => 'website_template',
            'category'     => 'Website',
            'price_from'   => 1000000,
            'demo_url'     => '/demo/test-sample-demo',
            'is_active'    => true,
        ]);

        // Guest cannot export demo zip
        $this->get("/admin/products/{$product->id}/export-demo")
            ->assertRedirect('/admin/login');

        /** @var User $admin */
        $admin = User::where('role', 'admin')->firstOrFail();

        $zipResponse = $this->actingAs($admin)->get("/admin/products/{$product->id}/export-demo");
        $zipResponse->assertStatus(200);
        expect($zipResponse->headers->get('content-disposition'))->toContain('test-sample-demo-techhub-demo.zip');
    } finally {
        @unlink($demoDir . '/index.html');
        @unlink($demoDir . '/README.md');
        @rmdir($demoDir);
    }
});

it('renders bilingual EN content and hreflang="en" SEO tags on /products and product detail pages', function (): void {
    $this->withSession(['locale' => 'en'])
        ->get('/products')
        ->assertStatus(200)
        ->assertSee('Website Templates, Source Code &amp; Utility Software', false)
        ->assertSee('VALENZO Menswear — Full-Stack Luxury Fashion E-Commerce &amp; Admin CMS', false)
        ->assertSee('hreflang="en"', false)
        ->assertSee('og:locale:alternate', false);

    $this->withSession(['locale' => 'en'])
        ->get('/products/valenzo-menswear-thoi-trang-nam-cao-cap')
        ->assertStatus(200)
        ->assertSee('VALENZO Menswear — Full-Stack Luxury Fashion E-Commerce &amp; Admin CMS', false)
        ->assertSee('Reference Price')
        ->assertSee('Ready to Deliver')
        ->assertSee('Select Reference Package:')
        ->assertSee('hreflang="en"', false);
});
