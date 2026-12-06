<?php

declare(strict_types=1);

use Database\Seeders\AdminAndSettingsSeeder;
use Domain\Telemetry\Services\HashShardRouter;
use Domain\User\Entities\User;

beforeEach(function (): void {
    $this->seed(AdminAndSettingsSeeder::class);
});

it('captures access logs and search behavior events automatically via middleware', function (): void {
    $this->withHeader('CF-Connecting-IP', '203.113.152.99')
        ->get('/products?q=valenzo')
        ->assertStatus(200);

    $this->assertDatabaseHas('access_logs', [
        'ip_address'  => '203.113.152.99',
        'method'      => 'GET',
        'path'        => '/products',
        'status_code' => 200,
        'shard_id'    => 0,
    ]);

    $this->assertDatabaseHas('behavior_events', [
        'ip_address' => '203.113.152.99',
        'event_type' => 'search',
        'keyword'    => 'valenzo',
    ]);
});

it('routes IPs deterministically across shards when shard_count is 2', function (): void {
    config()->set('telemetry.shard_count', 2);
    $router = new HashShardRouter();

    $shardA = $router->resolveShardId('103.77.242.146');
    expect($shardA)->toBe($router->resolveShardId('103.77.242.146'));
    expect($shardA)->toBeIn([0, 1]);
});

it('renders admin telemetry dashboard with logs and shard stats', function (): void {
    $this->withHeader('CF-Connecting-IP', '58.187.108.66')
        ->get('/products?q=aura')
        ->assertStatus(200);

    /** @var User $admin */
    $admin = User::where('role', 'admin')->firstOrFail();

    $this->actingAs($admin)
        ->get('/admin/telemetry')
        ->assertStatus(200)
        ->assertSee('Telemetry, API Logs &amp; Shard Monitor', false)
        ->assertSee('58.187.108.66')
        ->assertSee('aura');
});
