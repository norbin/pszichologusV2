<?php

namespace Tests\Feature\User;

use App\Models\Role;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function users_can_resolve_their_primary_role(): void
    {
        $role = Role::factory()->user()->create();
        $user = User::factory()->create();

        $user->assignRole($role);

        $this->assertSame('user', $user->primaryRole()?->name);
        $this->assertTrue($user->isUser());
        $this->assertFalse($user->isAdmin());
    }

    #[Test]
    public function admin_users_can_access_the_admin_and_account_panels(): void
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create();

        $user->assignRole($role);

        $this->assertTrue($user->canAccessPanel(Filament::getPanel('admin')));
        $this->assertTrue($user->canAccessPanel(Filament::getPanel('account')));
    }

    #[Test]
    public function regular_users_can_only_access_the_account_panel(): void
    {
        $role = Role::factory()->user()->create();
        $user = User::factory()->create();

        $user->assignRole($role);

        $this->assertFalse($user->canAccessPanel(Filament::getPanel('admin')));
        $this->assertTrue($user->canAccessPanel(Filament::getPanel('account')));
    }

    #[Test]
    public function users_can_be_soft_deleted_and_restored(): void
    {
        $user = User::factory()->create();

        $user->delete();

        $this->assertSoftDeleted('users', ['id' => $user->id]);

        $user->restore();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'deleted_at' => null,
        ]);
    }
}
