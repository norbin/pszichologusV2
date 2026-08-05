<?php

namespace Tests\Feature\Filament;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\ShieldSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ShieldAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function existing_admin_role_retains_full_authorization(): void
    {
        $adminRole = Role::factory()->admin()->create();
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $this->assertTrue($admin->hasRole('admin'));
        $this->assertTrue(Gate::forUser($admin)->allows('ViewAny:Role'));

        $this->actingAs($admin)
            ->get(route('filament.admin.resources.shield.roles.index'))
            ->assertOk();
    }

    #[Test]
    public function shield_permissions_are_respected_by_existing_roles(): void
    {
        $userRole = Role::factory()->user()->create();
        $user = User::factory()->create();
        $user->assignRole($userRole);
        $permission = Permission::findOrCreate('ViewAny:Page', 'web');

        $userRole->givePermissionTo($permission);

        $this->assertTrue($user->fresh()->can('ViewAny:Page'));
        $this->assertFalse($user->fresh()->can('Create:Page'));
    }

    #[Test]
    public function regular_users_still_cannot_access_the_admin_panel(): void
    {
        $userRole = Role::factory()->user()->create();
        $user = User::factory()->create();
        $user->assignRole($userRole);

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    #[Test]
    public function shield_permissions_can_be_reproduced_by_the_database_seeder(): void
    {
        $this->seed(ShieldSeeder::class);

        $this->assertDatabaseHas('permissions', [
            'name' => 'ViewAny:Page',
            'guard_name' => 'web',
        ]);
        $this->assertDatabaseHas('permissions', [
            'name' => 'Update:Role',
            'guard_name' => 'web',
        ]);
    }
}
