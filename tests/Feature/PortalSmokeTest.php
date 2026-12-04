<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortalSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_open_all_key_pages(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $pages = [
            '/dashboard', '/search?q=test',
            '/customers', '/customers/create',
            '/vehicles', '/vehicles/create',
            '/workshop', '/jobs', '/jobs/create',
            '/technicians',
            '/financing', '/financing/create', '/outstanding',
            '/loan-applications',
            '/payments', '/payments/create', '/expenses',
            '/warranty', '/warranty/create', '/warranty-claims',
            '/returns', '/returns/create',
            '/disputes', '/disputes/create',
            '/inventory/parts', '/inventory/movements', '/inventory/daily',
            '/inventory/suppliers', '/inventory/counts', '/inventory/counts/create',
            '/tools',
            '/sales/vehicles', '/sales/purchases', '/sales/swaps',
            '/reports/financial', '/reports/workshop', '/reports/inventory',
            '/reports/sales', '/reports/daily', '/reports/workshop-daily',
            '/admin/inspection-letters', '/admin/inspection-letters/create',
            '/admin/users', '/admin/audit', '/admin/settings', '/notifications',
        ];

        foreach ($pages as $page) {
            $response = $this->actingAs($owner)->get($page);
            $this->assertTrue(
                in_array($response->status(), [200, 302]),
                "Page {$page} returned {$response->status()}"
            );
        }
    }

    public function test_logo_is_rendered_in_public_admin_and_login_layouts(): void
    {
        $logo = asset('images/dcc-logo.png');
        $owner = User::factory()->create(['role' => 'owner']);

        $this->get(route('home'))->assertOk()->assertSee($logo);
        $this->get('/admin')->assertOk()->assertSee($logo);
        $this->actingAs($owner)->get('/dashboard')->assertOk()->assertSee($logo);
    }

    public function test_role_gate_blocks_technician_from_owner_area(): void
    {
        $tech = User::factory()->create(['role' => 'technician']);
        $this->actingAs($tech)->get('/admin/users')->assertStatus(403);
        $this->actingAs($tech)->get('/dashboard')->assertOk();
    }

    public function test_login_flow(): void
    {
        $user = User::factory()->create([
            'role' => 'owner',
            'username' => 'login-admin',
            'password' => bcrypt('secret1234'),
        ]);
        $this->get('/login')->assertOk()->assertSee('Email or username');

        $this->post('/login', ['identifier' => $user->email, 'password' => 'secret1234'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/admin');
        $this->post('/login', ['identifier' => $user->username, 'password' => 'secret1234'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_login_redirects_owners_and_staff_to_their_appropriate_dashboard(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'username' => 'admin', 'password' => bcrypt('admin')]);
        $tech = User::factory()->create(['role' => 'technician', 'username' => 'techadmin', 'password' => bcrypt('secret1234')]);

        $this->get('/admin')->assertOk();
        $this->get('/admin/login')->assertOk();
        $this->get('/admin/login')->assertSee('Email or username');
        $this->get('/admin/dashboard')->assertRedirect('/admin');

        $this->post('/admin/login', ['username' => $tech->username, 'password' => 'secret1234'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($tech);

        $this->get('/admin/dashboard')->assertForbidden();
        $this->post('/logout')->assertRedirect('/login');

        $this->post('/admin/login', ['username' => 'admin', 'password' => 'admin'])
            ->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($owner);

        $this->post('/logout')->assertRedirect('/admin');
        $this->post('/admin/login', ['username' => $owner->email, 'password' => 'admin'])
            ->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($owner);
    }

    public function test_admin_can_update_username_and_password(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'username' => 'admin', 'password' => bcrypt('admin')]);

        $this->actingAs($owner)->post('/admin/credentials', [
            'username' => 'boss',
            'current_password' => 'admin',
            'password' => 'newsecret12',
            'password_confirmation' => 'newsecret12',
        ])->assertSessionHasNoErrors();

        $owner->refresh();
        $this->assertSame('boss', $owner->username);
        $this->assertTrue(Hash::check('newsecret12', $owner->password));
    }
}
