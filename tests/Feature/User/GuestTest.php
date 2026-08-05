<?php

namespace Tests\Feature\User;

use App\Filament\Account\Pages\Auth\Profile;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class GuestTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function guests_can_see_the_filament_registration_screen(): void
    {
        $this->get(route('filament.account.auth.register'))->assertOk();
    }

    #[Test]
    public function users_can_verify_their_email_address(): void
    {
        Event::fake([Verified::class]);

        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'filament.account.auth.email-verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->getKey(),
                'hash' => sha1($user->getEmailForVerification()),
            ],
        );

        $this->actingAs($user)
            ->get($verificationUrl)
            ->assertRedirect(route('home.index'));

        $this->assertTrue($user->fresh()->hasVerifiedEmail());

        Event::assertDispatched(Verified::class);
    }

    #[Test]
    public function users_can_update_their_password_from_the_filament_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        Livewire::test(Profile::class)
            ->fillForm([
                'name' => $user->name,
                'email' => $user->email,
                'password' => 'new-password',
                'passwordConfirmation' => 'new-password',
                'currentPassword' => 'password',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }
}
