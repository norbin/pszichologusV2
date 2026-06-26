<?php

namespace Tests\Feature\Livewire\Profile;

use App\Livewire\Profile\ConnectedAccountsForm;
use App\Livewire\Profile\SetPasswordForm;
use App\Models\ConnectedAccount;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class ConnectedAccountsFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_connected_accounts_form_renders_enabled_providers(): void
    {
        $this->enableProvider('google');
        $role = Role::factory()->user()->create();
        $user = User::factory()->for($role)->create();

        $this->actingAs($user);

        Livewire::test(ConnectedAccountsForm::class)
            ->assertSee('Google')
            ->assertSee('Connect');
    }

    public function test_user_can_remove_connected_account_with_password(): void
    {
        $this->enableProvider('google');
        $role = Role::factory()->user()->create();
        $user = User::factory()->for($role)->create([
            'password' => Hash::make('password'),
        ]);
        $googleAccount = ConnectedAccount::factory()->for($user)->create([
            'provider' => 'google',
        ]);
        ConnectedAccount::factory()->for($user)->create([
            'provider' => 'github',
        ]);

        $this->actingAs($user);

        Livewire::test(ConnectedAccountsForm::class)
            ->call('confirmRemoveAccount', $googleAccount->id)
            ->set('password', 'wrong-password')
            ->call('removeConnectedAccount')
            ->assertHasErrors(['password'])
            ->set('password', 'password')
            ->call('removeConnectedAccount')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('connected_accounts', [
            'id' => $googleAccount->id,
        ]);
    }

    public function test_user_can_use_connected_account_avatar_as_profile_photo(): void
    {
        $this->enableProvider('google');
        $role = Role::factory()->user()->create();
        $user = User::factory()->for($role)->create();
        $account = ConnectedAccount::factory()->for($user)->create([
            'provider' => 'google',
            'avatar_path' => 'https://example.com/avatar.jpg',
        ]);

        $this->actingAs($user);

        Livewire::test(ConnectedAccountsForm::class)
            ->call('setAvatarAsProfilePhoto', $account->id)
            ->assertDispatched('saved');

        $this->assertSame('https://example.com/avatar.jpg', $user->refresh()->profile_photo_path);
    }

    public function test_oauth_user_can_set_password(): void
    {
        $role = Role::factory()->user()->create();
        $user = User::factory()->for($role)->create([
            'password' => null,
        ]);

        $this->actingAs($user);

        Livewire::test(SetPasswordForm::class)
            ->set('password', 'new-password')
            ->set('password_confirmation', 'new-password')
            ->call('setPassword')
            ->assertHasNoErrors()
            ->assertDispatched('saved');

        $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
    }

    private function enableProvider(string $provider): void
    {
        config()->set("services.{$provider}.client_id", 'client-id');
        config()->set("services.{$provider}.client_secret", 'client-secret');
        config()->set("services.{$provider}.redirect", "https://example.com/oauth/{$provider}/callback");
    }
}
