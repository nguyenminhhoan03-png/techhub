<?php

namespace Tests\Feature;

use Domain\Notification\Entities\UserNotification;
use Domain\User\Entities\User;
use Domain\User\Enums\UserStatus;
use Domain\WebsiteBuilder\Entities\Page;
use Domain\WebsiteBuilder\Entities\Website;
use Domain\WebsiteBuilder\Entities\WebsiteLead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use ZipArchive;

class WebsiteBuilderProAndNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $email = 'owner@test.com', bool $isAdmin = false): User
    {
        return User::create([
            'name' => 'Test User',
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => $isAdmin ? 'admin' : 'user',
            'status' => UserStatus::Active,
        ]);
    }

    public function test_public_builder_landing_page_is_accessible_and_in_sitemap(): void
    {
        $res = $this->get('/website-builder');
        $res->assertStatus(200);
        $res->assertSee('SoftwareApplication');
        $res->assertSee('FAQPage');

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $sitemap->assertSee('/website-builder');
    }

    public function test_website_template_page_crud_seo_versions_and_export_zip(): void
    {
        $owner = $this->createUser('owner@techhub.vn');
        $intruder = $this->createUser('intruder@techhub.vn');

        // 1. Create website with industry template 'shop'
        $createRes = $this->actingAs($owner)->postJson('/api/builder/websites', [
            'name' => 'My Shop Pro',
            'subdomain' => 'myshoppro',
            'template' => 'shop',
        ]);
        $createRes->assertStatus(201);
        $websiteId = $createRes->json('data.id');
        $homePageId = Page::where('website_id', $websiteId)->where('is_home', true)->value('id');

        $this->assertNotNull($websiteId);
        $this->assertNotNull($homePageId);

        // 2. Owner can update Page SEO & Website Settings
        $this->actingAs($owner)->putJson("/api/builder/pages/{$homePageId}", [
            'title' => 'Trang Chủ Shop',
            'meta_title' => 'Shop Mỹ Phẩm Chính Hãng | My Shop Pro',
            'meta_description' => 'Mua sắm mỹ phẩm chính hãng giảm giá 20%.',
            'noindex' => false,
        ])->assertStatus(200);

        $this->actingAs($owner)->putJson("/api/builder/websites/{$websiteId}/settings", [
            'favicon_url' => 'https://example.com/fav.ico',
            'custom_js_head' => '<script>console.log("ga4")</script>',
        ])->assertStatus(200);

        // Intruder is blocked (403)
        $this->actingAs($intruder)->putJson("/api/builder/pages/{$homePageId}", [
            'title' => 'Hacked Title',
        ])->assertStatus(403);

        $this->actingAs($intruder)->putJson("/api/builder/websites/{$websiteId}/settings", [
            'favicon_url' => 'https://evil.com/x.ico',
        ])->assertStatus(404);

        // 3. Duplicate page, then delete duplicated page
        $dupRes = $this->actingAs($owner)->postJson("/api/builder/pages/{$homePageId}/duplicate");
        $dupRes->assertStatus(201);
        $dupPageId = $dupRes->json('data.id');

        $this->actingAs($intruder)->deleteJson("/api/builder/pages/{$dupPageId}")->assertStatus(403);
        $this->actingAs($owner)->deleteJson("/api/builder/pages/{$dupPageId}")->assertStatus(200);

        // Cannot delete home page directly
        $this->actingAs($owner)->deleteJson("/api/builder/pages/{$homePageId}")->assertStatus(422);

        // 4. Publish & Version Rollback
        $this->actingAs($owner)->postJson("/api/builder/websites/{$websiteId}/publish")->assertStatus(200);
        $versionsRes = $this->actingAs($owner)->getJson("/api/builder/pages/{$homePageId}/versions");
        $versionsRes->assertStatus(200);
        $versionId = $versionsRes->json('data.0.id');
        $this->assertNotNull($versionId);

        $this->actingAs($owner)->postJson("/api/builder/pages/{$homePageId}/versions/{$versionId}/restore")
            ->assertStatus(200);

        // 5. Export ZIP (authorized) & intruder blocked
        $this->actingAs($intruder)->get("/api/builder/websites/{$websiteId}/export")->assertStatus(404);
        $zipRes = $this->actingAs($owner)->get("/api/builder/websites/{$websiteId}/export");
        $zipRes->assertStatus(200);

        $tmpZip = tempnam(sys_get_temp_dir(), 'thzip_');
        file_put_contents($tmpZip, $zipRes->baseResponse->getFile()->getContent());
        $zip = new ZipArchive();
        $this->assertTrue($zip->open($tmpZip) === true);
        $this->assertNotFalse($zip->locateName('index.html'));
        $this->assertNotFalse($zip->locateName('sitemap.xml'));
        $this->assertNotFalse($zip->locateName('robots.txt'));
        $zip->close();
        @unlink($tmpZip);

        // 6. Owner deletes website; intruder blocked first
        $this->actingAs($intruder)->deleteJson("/api/builder/websites/{$websiteId}")->assertStatus(404);
        $this->actingAs($owner)->deleteJson("/api/builder/websites/{$websiteId}")->assertStatus(200);
        $this->assertSoftDeleted('websites', ['id' => $websiteId]);
    }

    public function test_create_website_accepts_existing_custom_domain_and_creates_pending_domain_record(): void
    {
        $owner = $this->createUser('domainowner@techhub.vn');

        $res = $this->actingAs($owner)->postJson('/api/builder/websites', [
            'name' => 'Shop Hoa Custom',
            'custom_domain' => 'https://ShopDemo.VN/',
            'template' => 'shop',
        ]);
        $res->assertStatus(201);

        $websiteId = $res->json('data.id');
        $this->assertDatabaseHas('website_domains', [
            'website_id' => $websiteId,
            'domain' => 'shopdemo.vn',
            'status' => 'pending_dns',
        ]);
    }

    public function test_public_lead_submission_creates_lead_and_user_notification(): void
    {
        $owner = $this->createUser('leadowner@techhub.vn');
        $website = Website::create([
            'user_id' => $owner->id,
            'name' => 'Clinic Site',
            'subdomain' => 'clinicsite',
        ]);

        // Public visitor submits contact form
        $leadRes = $this->postJson("/api/sites/{$website->id}/leads", [
            'customer_name' => 'Nguyễn Văn A',
            'phone' => '0909123456',
            'email' => 'a@example.com',
            'message' => 'Tư vấn gói làm web',
            'page_slug' => 'home',
        ]);
        $leadRes->assertStatus(201)->assertJson(['success' => true]);

        $this->assertDatabaseHas('website_leads', [
            'website_id' => $website->id,
            'customer_name' => 'Nguyễn Văn A',
            'phone' => '0909123456',
        ]);

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $owner->id,
            'read_at' => null,
        ]);

        // Owner fetches notifications & marks read-all
        $notifRes = $this->actingAs($owner)->getJson('/api/notifications');
        $notifRes->assertStatus(200);
        $this->assertSame(1, $notifRes->json('data.unread_count'));

        $this->actingAs($owner)->postJson('/api/notifications/read-all')->assertStatus(200);
        $this->assertSame(0, UserNotification::where('user_id', $owner->id)->whereNull('read_at')->count());
    }
}
