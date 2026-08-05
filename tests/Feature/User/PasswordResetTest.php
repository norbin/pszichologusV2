<?php

namespace Tests\Feature\User;

use App\Models\User;
use Filament\Auth\Notifications\ResetPassword;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function password_reset_request_screen_can_be_rendered(): void
    {
        $this->get(route('filament.account.auth.password-reset.request'))->assertOk();
    }

    #[Test]
    public function password_reset_link_can_be_requested_with_filament(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        Filament::setCurrentPanel(Filament::getPanel('account'));

        Livewire::test(RequestPasswordReset::class)
            ->fillForm(['email' => $user->email])
            ->call('request')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($user, ResetPassword::class);
    }
}
