<?php

namespace Tests\Feature;

use App\Models\ConnectedAccount;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class OAuthAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_disabled_provider_returns_not_found(): void
    {
        config()->set('services.github.client_id', null);
        config()->set('services.github.client_secret', null);

        $this->get(route('oauth.redirect', 'github'))->assertNotFound();
    }

    public function test_redirects_to_enabled_provider(): void
    {
        $this->enableProvider('github');

        Socialite::fake('github');

        $this->get(route('oauth.redirect', 'github'))->assertRedirect();
    }

    public function test_callback_creates_user_and_connected_account(): void
    {
        $this->enableProvider('google');

        Role::factory()->user()->create();

        Socialite::fake('google', $this->providerUser(
            id: 'google-123',
            name: 'Jane OAuth',
            email: 'jane@example.com',
            avatar: 'https://example.com/avatar.jpg',
        ));

        $this->get(route('oauth.callback', 'google'))
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'jane@example.com',
            'name' => 'Jane OAuth',
        ]);
        $this->assertDatabaseHas('connected_accounts', [
            'provider' => 'google',
            'provider_id' => 'google-123',
            'email' => 'jane@example.com',
        ]);
    }

    public function test_callback_logs_in_existing_connected_account_owner(): void
    {
        $this->enableProvider('google');

        $role = Role::factory()->user()->create();
        $user = User::factory()->for($role)->create();
        ConnectedAccount::factory()->for($user)->create([
            'provider' => 'google',
            'provider_id' => 'google-123',
            'token' => 'old-token',
        ]);

        Socialite::fake('google', $this->providerUser(
            id: 'google-123',
            name: 'Jane Updated',
            email: 'updated@example.com',
        ));

        $this->get(route('oauth.callback', 'google'))
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('connected_accounts', [
            'provider' => 'google',
            'provider_id' => 'google-123',
            'name' => 'Jane Updated',
            'email' => 'updated@example.com',
            'token' => 'token-google-123',
        ]);
    }

    private function enableProvider(string $provider): void
    {
        config()->set("services.{$provider}.client_id", 'client-id');
        config()->set("services.{$provider}.client_secret", 'client-secret');
        config()->set("services.{$provider}.redirect", "https://example.com/oauth/{$provider}/callback");
    }

    private function providerUser(string $id, string $name, ?string $email = null, ?string $avatar = null): SocialiteUser
    {
        return (new SocialiteUser)
            ->setRaw([
                'id' => $id,
                'name' => $name,
                'email' => $email,
                'avatar' => $avatar,
            ])
            ->map([
                'id' => $id,
                'name' => $name,
                'email' => $email,
                'avatar' => $avatar,
            ])
            ->setToken("token-{$id}")
            ->setRefreshToken("refresh-{$id}")
            ->setExpiresIn(3600);
    }
}
