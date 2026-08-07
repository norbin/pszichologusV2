<?php

namespace Tests\Feature\User;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function email_verification_screen_can_be_rendered(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('filament.account.auth.email-verification.prompt'))
            ->assertOk();
    }

    #[Test]
    public function email_can_be_verified_with_filament(): void
    {
        Event::fake([Verified::class]);
        $user = User::factory()->unverified()->create();
        $panel = Filament::getPanel('account');

        $this->actingAs($user)
            ->get($panel->getVerifyEmailUrl($user))
            ->assertRedirect(route('home.index'));

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        Event::assertDispatched(Verified::class);
    }

    #[Test]
    public function unverified_users_cannot_access_verified_application_routes(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('review.create'))
            ->assertRedirect(route('filament.account.auth.email-verification.prompt'));

        $this->actingAs($user)
            ->get(route('programs.subscribed'))
            ->assertRedirect(route('filament.account.auth.email-verification.prompt'));
    }

    #[Test]
    public function verified_users_can_access_verified_application_routes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('review.create'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('programs.subscribed'))
            ->assertOk();
    }
}
