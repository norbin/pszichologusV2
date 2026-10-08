<?php

namespace Tests\Feature\User;

use App\Filament\Account\Pages\Auth\Register;
use App\Jobs\User\UserRegisteredJob;
use App\Listeners\SendUserRegisteredNotification;
use App\Mail\User\RegisteredUserMail;
use App\Models\Role;
use App\Models\User;
use Filament\Auth\Events\Registered as FilamentRegistered;
use Filament\Facades\Filament;
use Illuminate\Auth\Events\Registered as LaravelRegistered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app()->setLocale('en');
    }

    #[Test]
    public function registration_screen_can_be_rendered(): void
    {
        $this->get(route('filament.account.auth.register'))->assertOk();
    }

    #[Test]
    public function new_users_can_register_with_filament(): void
    {
        Event::fake([FilamentRegistered::class]);
        Role::factory()->user()->create();

        Notification::fake();
        Filament::setCurrentPanel(Filament::getPanel('account'));
        session()->put('url.intended', url('/'));

        Livewire::test(Register::class)
            ->fillForm([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => 'password',
                'passwordConfirmation' => 'password',
            ])
            ->call('register')
            ->assertHasNoFormErrors()
            ->assertRedirect(route('home'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas(User::class, [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        $this->assertTrue(User::query()->where('email', 'test@example.com')->firstOrFail()->isUser());
        Event::assertDispatched(FilamentRegistered::class);
    }

    #[Test]
    public function new_filament_registrations_queue_admin_notification_job(): void
    {
        Queue::fake();

        Role::factory()->user()->create();
        Filament::setCurrentPanel(Filament::getPanel('account'));

        Livewire::test(Register::class)
            ->fillForm([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => 'password',
                'passwordConfirmation' => 'password',
            ])
            ->call('register')
            ->assertHasNoFormErrors()
            ->assertRedirect(route('home'));

        $user = User::query()->where('email', 'test@example.com')->firstOrFail();

        Queue::assertPushed(
            UserRegisteredJob::class,
            fn (UserRegisteredJob $job): bool => $job->user->is($user),
        );
    }

    #[Test]
    public function new_filament_registrations_create_missing_default_user_role(): void
    {
        Queue::fake();

        Filament::setCurrentPanel(Filament::getPanel('account'));

        Livewire::test(Register::class)
            ->fillForm([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => 'password',
                'passwordConfirmation' => 'password',
            ])
            ->call('register')
            ->assertHasNoFormErrors()
            ->assertRedirect(route('home'));

        $user = User::query()->where('email', 'test@example.com')->firstOrFail();

        $this->assertTrue($user->isUser());
        $this->assertDatabaseHas(Role::class, [
            'name' => 'user',
            'guard_name' => 'web',
        ]);

        Queue::assertPushed(
            UserRegisteredJob::class,
            fn (UserRegisteredJob $job): bool => $job->user->is($user),
        );
    }

    #[Test]
    public function registered_listener_queues_notification_job_for_filament_registrations(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        (new SendUserRegisteredNotification)->handle(new FilamentRegistered($user));

        Queue::assertPushed(
            UserRegisteredJob::class,
            fn (UserRegisteredJob $job): bool => $job->user->is($user),
        );
    }

    #[Test]
    public function registered_listener_queues_notification_job_for_laravel_registrations(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        (new SendUserRegisteredNotification)->handle(new LaravelRegistered($user));

        Queue::assertPushed(
            UserRegisteredJob::class,
            fn (UserRegisteredJob $job): bool => $job->user->is($user),
        );
    }

    #[Test]
    public function user_registered_job_emails_admin_users(): void
    {
        Mail::fake();

        $adminRole = Role::create([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);
        $userRole = Role::create([
            'name' => 'user',
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $regularUser = User::factory()->create();
        $regularUser->assignRole($userRole);

        $registeredUser = User::factory()->create();

        (new UserRegisteredJob($registeredUser))->handle();

        Mail::assertSent(
            RegisteredUserMail::class,
            fn (RegisteredUserMail $mail): bool => $mail->hasTo($admin->email)
                && $mail->user->is($registeredUser),
        );

        Mail::assertNotSent(
            RegisteredUserMail::class,
            fn (RegisteredUserMail $mail): bool => $mail->hasTo($regularUser->email),
        );
    }
}
