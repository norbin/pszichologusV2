<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UserResourceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@example.com',
        ]);

        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $this->admin->assignRole($adminRole);
        $this->actingAs($this->admin);
    }

    #[Test]
    public function admin_can_access_the_user_resource(): void
    {
        $this->assertTrue(auth()->check());
        $this->assertSame($this->admin->id, auth()->id());
        $this->assertTrue($this->admin->can('viewAny', User::class));
    }

    #[Test]
    public function it_can_list_users(): void
    {
        Livewire::test(ListUsers::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$this->admin])
            ->assertTableColumnStateSet('name', 'admin', $this->admin)
            ->assertTableColumnStateSet('email', 'admin@example.com', $this->admin)
            ->assertSee('admin')
            ->assertSee('admin@example.com');
    }

    #[Test]
    public function it_can_search_users(): void
    {
        $users = User::factory()->count(10)->create();
        $name = $users->first()->name;

        Livewire::test(ListUsers::class)
            ->assertOk()
            ->searchTable($name)
            ->assertCanSeeTableRecords($users->where('name', $name));
    }

    #[Test]
    public function it_can_create_users(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'John Doe',
                'email' => 'csoki@example.com',
                'password' => 'password',
                'passwordConfirmation' => 'password',
            ])
            ->call('create')
            ->assertOk()
            ->assertHasNoFormErrors()
            ->assertNotified();

        $user = User::where('email', 'csoki@example.com')->first();

        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('password', $user->password));
    }

    #[Test]
    public function it_assigns_admin_role_to_user(): void
    {
        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'John Doe',
                'email' => 'csoki@example.com',
                'password' => 'password',
                'passwordConfirmation' => 'password',
                'roles' => [$adminRole->id],
            ])
            ->call('create')
            ->assertOk()
            ->assertHasNoFormErrors()
            ->assertNotified();

        $user = User::where('email', 'csoki@example.com')->first();

        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('admin'));
        $this->assertContains('admin', $user->roles()->pluck('name')->all());
    }

    #[Test]
    public function it_requires_matching_password_confirmation_when_creating_users(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'John Doe',
                'email' => 'csoki@example.com',
                'password' => 'password',
                'passwordConfirmation' => 'different-password',
            ])
            ->call('create')
            ->assertHasFormErrors(['password' => 'same']);
    }

    #[Test]
    public function it_can_edit_users(): void
    {
        $user = User::factory()->create();

        Livewire::test(EditUser::class, ['record' => $user->id])
            ->assertOk()
            ->assertSchemaStateSet([
                'name' => $user->name,
                'email' => $user->email,
            ]);
    }

    #[Test]
    public function it_can_update_users(): void
    {
        $user = User::factory()->create();
        $originalPassword = $user->password;

        Livewire::test(EditUser::class, ['record' => $user->id])
            ->fillForm([
                'name' => 'John Doe',
                'email' => $user->email,
            ])
            ->call('save')
            ->assertOk()
            ->assertHasNoFormErrors()
            ->assertNotified();

        $user->refresh();

        $this->assertSame('John Doe', $user->name);
        $this->assertSame($originalPassword, $user->password);
    }

    #[Test]
    public function it_can_update_user_passwords(): void
    {
        $user = User::factory()->create();

        Livewire::test(EditUser::class, ['record' => $user->id])
            ->fillForm([
                'name' => $user->name,
                'email' => $user->email,
                'password' => 'new-password',
                'passwordConfirmation' => 'new-password',
            ])
            ->call('save')
            ->assertOk()
            ->assertHasNoFormErrors()
            ->assertNotified();

        $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
    }
}
