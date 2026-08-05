<?php

namespace Tests\Feature\User;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PasswordConfirmationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function filament_profile_requires_authentication(): void
    {
        $this->get(route('filament.account.auth.profile'))
            ->assertRedirect(route('filament.account.auth.login'));
    }

    #[Test]
    public function authenticated_users_can_render_the_filament_profile(): void
    {
        $role = Role::factory()->user()->create();
        $user = User::factory()->create([
            'name' => 'Profile Test User',
            'email' => 'profile@example.com',
        ]);
        $user->assignRole($role);

        $this->actingAs($user)
            ->get(route('filament.account.auth.profile'))
            ->assertOk()
            ->assertSee('Profile Test User')
            ->assertSee('profile@example.com');
    }
}
