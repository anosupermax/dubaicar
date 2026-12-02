<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserMenuPermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_owner_can_create_edit_or_manage_user_roles(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $staff = User::factory()->create([
            'role' => 'technician',
            'menu_permissions' => ['dashboard', 'users'],
        ]);
        $target = User::factory()->create(['role' => 'service_adviser']);

        $this->actingAs($staff)
            ->get(route('admin.users'))
            ->assertForbidden();
        $this->actingAs($staff)
            ->get(route('admin.user-create'))
            ->assertForbidden();
        $this->actingAs($staff)
            ->get(route('admin.user-edit', $target))
            ->assertForbidden();
        $this->actingAs($staff)
            ->post(route('admin.user-store'), [
                'name' => 'Unauthorized User',
                'email' => 'unauthorized@example.com',
                'password' => 'password123',
                'role' => 'owner',
            ])
            ->assertForbidden();
        $this->actingAs($staff)
            ->put(route('admin.user-update', $target), [
                'name' => $target->name,
                'role' => 'owner',
            ])
            ->assertForbidden();

        $this->actingAs($staff)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('href="' . route('admin.users') . '"', false);

        $this->actingAs($owner)
            ->get(route('admin.user-edit', $target))
            ->assertOk()
            ->assertSee('Role *')
            ->assertSee('Owner / Super Admin');
    }

    public function test_owner_can_assign_and_update_menu_visibility_for_a_user(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)
            ->get(route('admin.user-create'))
            ->assertOk()
            ->assertSee('Menu visibility')
            ->assertSee('name="menu_permissions[]"', false)
            ->assertSee('Inspection Report');

        $this->actingAs($owner)
            ->post(route('admin.user-store'), [
                'name' => 'Menu Limited User',
                'email' => 'menu-limited@example.com',
                'password' => 'password123',
                'role' => 'service_adviser',
                'menu_permissions' => ['dashboard', 'customers', 'inventory_parts'],
            ])
            ->assertRedirect(route('admin.users'));

        $user = User::where('email', 'menu-limited@example.com')->firstOrFail();
        $this->assertSame(['dashboard', 'customers', 'inventory_parts'], $user->menu_permissions);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('href="' . route('customers.index') . '"', false)
            ->assertSee('href="' . route('inventory.parts') . '"', false)
            ->assertDontSee('href="' . route('jobs.index') . '"', false)
            ->assertDontSee('action="' . route('search') . '"', false);

        $this->actingAs($user)
            ->get(route('inventory.parts'))
            ->assertForbidden();

        $this->actingAs($owner)
            ->get(route('admin.user-edit', $user))
            ->assertOk()
            ->assertSee('value="customers" checked', false)
            ->assertDontSee('value="job_cards" checked', false);

        $this->actingAs($owner)
            ->put(route('admin.user-update', $user), [
                'name' => 'Menu Limited User',
                'role' => 'service_adviser',
                'phone' => '',
                'is_active' => '1',
                'menu_permissions' => ['dashboard', 'global_search'],
            ])
            ->assertRedirect(route('admin.users'));

        $this->assertSame(['dashboard', 'global_search'], $user->refresh()->menu_permissions);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('action="' . route('search') . '"', false)
            ->assertDontSee('href="' . route('customers.index') . '"', false);
    }

    public function test_owner_can_create_an_admin_with_a_username_and_sign_in_by_username_or_email(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $this->actingAs($owner)
            ->get(route('admin.user-create'))
            ->assertOk()
            ->assertSee('Username (optional)');

        $this->actingAs($owner)
            ->post(route('admin.user-store'), [
                'name' => 'New Administrator',
                'username' => 'new-admin',
                'email' => 'new-admin@example.com',
                'password' => 'password123',
                'role' => 'owner',
            ])
            ->assertRedirect(route('admin.users'));

        $newAdmin = User::where('email', 'new-admin@example.com')->firstOrFail();
        $this->assertSame('new-admin', $newAdmin->username);

        $this->post(route('logout'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.login.post'), [
            'username' => 'new-admin',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($newAdmin);

        $this->post(route('logout'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.login.post'), [
            'username' => 'new-admin@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($newAdmin);
    }

    public function test_only_owner_can_delete_staff_and_cannot_delete_their_own_account(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $staff = User::factory()->create(['role' => 'technician']);

        $this->actingAs($staff)
            ->delete(route('admin.user-destroy', $owner))
            ->assertForbidden();

        $this->actingAs($owner)
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('action="' . route('admin.user-destroy', $staff) . '"', false)
            ->assertDontSee('action="' . route('admin.user-destroy', $owner) . '"', false);

        $this->actingAs($owner)
            ->delete(route('admin.user-destroy', $staff))
            ->assertRedirect(route('admin.users'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $staff->id]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'User Deleted',
            'record_type' => 'User',
        ]);

        $this->actingAs($owner)
            ->delete(route('admin.user-destroy', $owner))
            ->assertRedirect()
            ->assertSessionHasErrors('user');

        $this->assertDatabaseHas('users', ['id' => $owner->id]);
    }
}
