<?php

namespace Tests\Feature\Livewire\Program;

use App\Events\ProgramSubscriber;
use App\Events\ProgramUnsubscriber;
use App\Jobs\Program\ProgramSubscriptionJob;
use App\Jobs\Program\UnSubscriptionToAdmin;
use App\Jobs\Program\UnSubscriptionToUser;
use App\Listeners\SendProgramSubscriberNotification;
use App\Livewire\Program\Index;
use App\Livewire\Program\Show;
use App\Livewire\Program\Subscribed\Row;
use App\Mail\Program\SubscriptionMailToAdmins;
use App\Mail\Program\SubscriptionMailToUser;
use App\Models\Program;
use App\Models\Role;
use App\Models\Subscription as SubscriptionModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event as EventFacade;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProgramTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully()
    {
        Livewire::test(Index::class)
            ->assertStatus(200);
    }

    #[Test]
    public function does_not_show_past_programs(): void
    {
        $pastProgram = Program::factory()->create(['date' => now()->subDays(10), 'title' => 'Past program']);
        $futureProgram = Program::factory()->create(['date' => now()->addDay(), 'title' => 'Future program']);

        Livewire::test(Index::class)
            ->assertSee($futureProgram->title)
            ->assertDontSee($pastProgram->title)
            ->assertHasNoErrors();
    }

    #[Test]
    public function does_not_show_unpublished_programs(): void
    {
        $publishedProgram = Program::factory()->create([
            'date' => now()->addDay(),
            'published' => true,
            'title' => 'Published program',
        ]);
        $unpublishedProgram = Program::factory()->create([
            'date' => now()->addDay(),
            'published' => false,
            'title' => 'Unpublished program',
        ]);

        Livewire::test(Index::class)
            ->assertSee($publishedProgram->title)
            ->assertSee(route('programs.show', $publishedProgram))
            ->assertDontSee($unpublishedProgram->title)
            ->assertDontSee(route('programs.show', $unpublishedProgram));

        $this->get(route('programs.show', $unpublishedProgram))->assertForbidden();
    }

    #[Test]
    public function shows_published_past_programs_when_no_upcoming_programs_exist(): void
    {
        $older = Program::factory()->create(['title' => 'Older event', 'published' => true, 'date' => now()->subDays(3)]);
        $recent = Program::factory()->create(['title' => 'Recent event', 'published' => true, 'date' => now()->subDay()]);
        $draft = Program::factory()->create(['title' => 'Draft event', 'published' => false, 'date' => now()->subDay()]);
        Program::factory()->create(['title' => 'Future draft', 'published' => false, 'date' => now()->addDay()]);

        Livewire::test(Index::class)
            ->assertSee(__('There are no active programs.'))
            ->assertSee(__('Past programs'))
            ->assertSeeInOrder([$recent->title, $older->title])
            ->assertSee(route('programs.show', $recent))
            ->assertDontSee($draft->title)
            ->assertDontSee(route('programs.show', $draft));
    }

    #[Test]
    public function test_can_unsubscribe_from_program()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);
        $program = Program::factory()->create();
        $user->subscribeProgram($program);

        $this->assertTrue($user->subscriptions()->where('program_id', $program->id)->exists());

        Livewire::test(Row::class, ['program' => $program])
            ->call('unSubscribe', $program->id)
            ->assertHasNoErrors()
            ->assertRedirect(route('programs.show', $program));

        $this->assertFalse($user->subscriptions()->where('program_id', $program->id)->exists());
    }

    #[Test]
    public function test_program_unsubscription_handles_mail_sending()
    {
        Mail::fake();

        $program = Program::factory()->create();
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create();
        $user->assignRole($role);

        // Manually create an Subscription job instance
        $subscriptionEvent = new ProgramUnsubscriber($program, $user);
        $jobuser = new UnSubscriptionToUser($subscriptionEvent);
        $jobuser->handle();

        Mail::assertSent(\App\Mail\Program\UnSubscriptiontoUser::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });

        $jobadmin = new UnSubscriptionToAdmin($subscriptionEvent);
        $jobadmin->handle();

        Mail::assertSent(\App\Mail\Program\UnSubscriptiontoAdmin::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }

    public function test_user_can_subscribe_to_the_program()
    {
        $program = Program::factory()->create();
        $role = Role::factory()->user()->create();
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);

        Livewire::test(Show::class, ['program' => $program])
            ->call('subscribe')
            ->assertHasNoErrors()
            ->assertNoRedirect()
            ->assertSee(__('You are already subscribed to this program'))
            ->assertSee(__('Add to Calendar'))
            ->assertDontSee(__('Subscribe'));

        $this->assertDatabaseHas('subscriptions', ['program_id' => $program->id, 'user_id' => $user->id]);
        $this->assertCount(1, SubscriptionModel::all());

        $this->assertTrue(
            $user->subscribed()->contains($program),
            'The user is not subscribed to the program.'
        );
    }

    #[Test]
    public function test_user_cannot_subscribe_to_program_twice()
    {
        $program = Program::factory()->create();
        $role = Role::factory()->user()->create();
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user);

        $user->subscribeProgram($program);

        Livewire::test(Show::class, ['program' => $program])
            ->call('subscribe')
            ->assertHasNoErrors()
            ->assertNoRedirect()
            ->assertSee(__('You are already subscribed to this program'))
            ->assertDontSee(__('Subscribe'));

        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $user->id,
            'program_id' => $program->id,
        ]);

        $this->assertEquals(1, SubscriptionModel::where('user_id', $user->id)->where('program_id', $program->id)->count());
    }

    #[Test]
    public function test_user_gets_already_subscribed_message()
    {
        $program = Program::factory()->create();
        $role = Role::factory()->user()->create();
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user);

        $user->subscribeProgram($program);

        Livewire::test(Show::class, ['program' => $program])
            ->call('subscribe')
            ->assertNoRedirect()
            ->assertSee(__('You are already subscribed to this program'))
            ->assertDontSee(__('Subscribe'));

        $this->assertEquals(1, SubscriptionModel::where('user_id', $user->id)->where('program_id', $program->id)->count());
    }

    #[Test]
    public function unverified_user_cannot_subscribe_to_a_program(): void
    {
        $program = Program::factory()->create();
        $role = Role::factory()->user()->create();
        $user = User::factory()->unverified()->create();
        $user->assignRole($role);

        $this->actingAs($user);

        EventFacade::fake([ProgramSubscriber::class]);

        Livewire::test(Show::class, ['program' => $program])
            ->call('subscribe')
            ->assertSessionHas('message', __('Please verify your email address before subscribing to this program.'))
            ->assertRedirect(route('filament.account.auth.email-verification.prompt'));

        $this->assertDatabaseMissing('subscriptions', [
            'program_id' => $program->id,
            'user_id' => $user->id,
        ]);

        EventFacade::assertNotDispatched(ProgramSubscriber::class);
    }

    #[Test]
    public function subscribe_button_is_visible_for_upcoming_programs(): void
    {
        $program = Program::factory()->create([
            'date' => now()->addMinute(),
        ]);

        Livewire::test(Show::class, ['program' => $program])
            ->assertSee(__('Subscribe'));
    }

    #[Test]
    public function subscribe_button_is_hidden_for_past_programs(): void
    {
        $program = Program::factory()->create([
            'date' => now()->subMinute(),
        ]);

        Livewire::test(Show::class, ['program' => $program])
            ->assertDontSee(__('Subscribe'))
            ->assertDontSee(__('Sending...'));
    }

    #[Test]
    public function user_cannot_subscribe_to_past_program_by_calling_action(): void
    {
        $program = Program::factory()->create([
            'date' => now()->subMinute(),
        ]);
        $role = Role::factory()->user()->create();
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user);

        Livewire::test(Show::class, ['program' => $program])
            ->call('subscribe')
            ->assertSessionHas('message', __('This program has already passed.'))
            ->assertRedirect(route('programs.show', $program));

        $this->assertDatabaseMissing('subscriptions', [
            'program_id' => $program->id,
            'user_id' => $user->id,
        ]);
    }

    #[Test]
    public function subscribed_user_sees_subscription_status_and_calendar_button_on_event_page(): void
    {
        $program = Program::factory()->create([
            'description' => '<p>Calendar program description.</p>',
            'location' => 'Budapest',
        ]);
        $role = Role::factory()->user()->create();
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user);
        $user->subscribeProgram($program);

        Livewire::test(Show::class, ['program' => $program])
            ->assertSee(__('You are already subscribed to this program'))
            ->assertSee(__('Add to Calendar'))
            ->assertSee('https://calendar.google.com/calendar/render', false)
            ->assertSee('action=TEMPLATE', false)
            ->assertSee('location=Budapest', false);
    }

    #[Test]
    public function unsubscribed_user_does_not_see_subscription_status_on_program_page(): void
    {
        $program = Program::factory()->create();
        $role = Role::factory()->user()->create();
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user);

        Livewire::test(Show::class, ['program' => $program])
            ->assertDontSee(__('You are already subscribed to this program'))
            ->assertDontSee(__('Add to Calendar'));
    }

    #[Test]
    public function registered_listener_queues_notification_job_for_program_subscription(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $program = Program::factory()->create();
        (new SendProgramSubscriberNotification)->handle(new ProgramSubscriber($program, $user));

        Queue::assertPushed(
            ProgramSubscriptionJob::class,
            fn (ProgramSubscriptionJob $job): bool => $job->program->is($program)
                && $job->subscriber->is($user)
        );
    }

    #[Test]
    public function test_program_subscription_handles_mail_sending_to_subscriber()
    {
        Mail::fake();

        $program = Program::factory()->create();
        $role = Role::factory()->user()->create();
        $subscriber = User::factory()->create();
        $subscriber->assignRole($role);

        (new ProgramSubscriptionJob($program, $subscriber))->handle();
        Mail::assertSent(SubscriptionMailToUser::class, function ($mail) use ($subscriber) {
            return $mail->hasTo($subscriber->email);
        });
    }

    #[Test]
    public function test_program_subscription_handles_mail_sending_to_admin()
    {
        Mail::fake();

        $program = Program::factory()->create();
        $roleadmin = Role::factory()->admin()->create();
        $roleuser = Role::factory()->user()->create();
        $subscriber = User::factory()->create();
        $admin = User::factory()->create();
        $subscriber->assignRole($roleuser);
        $admin->assignRole($roleadmin);

        (new ProgramSubscriptionJob($program, $subscriber))->handle();
        Mail::assertSent(SubscriptionMailToAdmins::class,
            function (SubscriptionMailToAdmins $mail) use ($admin, $program, $subscriber): bool {
                return $mail->hasTo($admin->email)
                    && $mail->program->is($program)
                    && $mail->subscriber->is($subscriber);
            });
    }
}
