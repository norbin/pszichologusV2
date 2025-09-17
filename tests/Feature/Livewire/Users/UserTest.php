<?php

namespace Tests\Feature\Livewire\Users;

use App\Livewire\Users\Index;
use App\Livewire\Users\Row;
use App\Livewire\Users\TrashRow;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully()
    {
        Livewire::test(Index::class)
            ->assertStatus(200);
    }

    #[Test]
    public function test_admin_page_not_render_for_anonymous_user()
    {
        $this->withMiddleware();

        $response = $this->get(route('users'));

        $response->assertStatus(403);
    }

    #[Test]
    public function test_render_for_admin_user()
    {
        $role = Role::factory()->admin()->create();

        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user);

        $response = $this->get(route('users'));

        $response->assertStatus(200);
    }

    #[Test]
    public function test_update_the_users_role()
    {
        Notification::fake();

        $role = Role::factory()->user()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $adminRole = Role::factory()->admin()->create();

        Livewire::test(Row::class, ['user' => $user])
            ->set('form.role', $adminRole->id)
            ->call('update', $user->id)
            ->assertHasNoErrors()
            ->assertRedirect(route('users'));

        $user->refresh();

        $this->assertEquals('admin', $user->role->name);
    }

    #[Test]
    public function test_user_can_be_deleted()
    {
        Notification::fake();

        $role = Role::factory()->user()->create();
        $user = User::factory()->create(['role_id' => $role->id]);

        Livewire::test(Row::class, ['user' => $user])
            ->call('delete')
            ->assertHasNoErrors()
            ->assertRedirect(route('users'));

        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_user_can_be_restored()
    {
        Notification::fake();

        $role = Role::factory()->user()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $user->delete();
        $user = User::onlyTrashed()->find($user->id);

        Livewire::test(TrashRow::class, ['user' => $user])
            ->call('restore')
            ->assertHasNoErrors()
            ->assertRedirect(route('users'));

        $this->assertDatabaseHas('users', ['id' => $user->id, 'deleted_at' => null]);
    }
}
