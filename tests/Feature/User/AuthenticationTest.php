<?php

namespace Tests\Feature\User;

use App\Models\Role;
use App\Models\User;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('filament.account.auth.login'));

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $role = Role::factory()->user()->create();

        $user = User::factory()->create();
        $user->assignRole($role);

        Filament::setCurrentPanel(Filament::getPanel('account'));

        Livewire::test(Login::class)
            ->fillForm([
                'email' => $user->email,
                'password' => 'password',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticated();
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $role = Role::factory()->user()->create();

        $user = User::factory()->create();
        $user->assignRole($role);

        Filament::setCurrentPanel(Filament::getPanel('account'));

        Livewire::test(Login::class)
            ->fillForm([
                'email' => $user->email,
                'password' => 'wrong-password',
            ])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);

        $this->assertGuest();
    }

    public function test_fortify_and_jetstream_authentication_routes_are_not_registered(): void
    {
        $this->get('/login')->assertNotFound();
        $this->get('/register')->assertNotFound();
        $this->get('/user/profile')->assertNotFound();
    }

    public function test_protected_application_routes_redirect_to_filament_login(): void
    {
        $loginUrl = route('filament.account.auth.login');

        $this->get('/review/create')->assertRedirect($loginUrl);
        $this->get('/program/subscribed')->assertRedirect($loginUrl);
    }

    public function test_non_admin_users_cannot_access_the_admin_panel(): void
    {
        $role = Role::factory()->user()->create();
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }
}
