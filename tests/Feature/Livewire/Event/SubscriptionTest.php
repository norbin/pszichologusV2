<?php

namespace Tests\Feature\Livewire\Event;

use App\Events\EventSubscription;
use App\Jobs\Event\Subscription;
use App\Jobs\Event\SubscriptionToAdmin;
use App\Jobs\Event\SubscriptionToUser;
use App\Livewire\Event\Show;
use App\Models\Event;
use App\Models\Role;
use App\Models\Subscription as SubscriptionModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_user_can_subscribe_to_the_event()
    {
        $event = Event::factory()->create();
        $role = Role::factory()->user()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);

        Livewire::test(Show::class, ['event' => $event])
            ->call('subscribe')
            ->assertHasNoErrors()
            ->assertRedirect(route('events.show', $event));

        $this->assertDatabaseHas('subscriptions', ['event_id' => $event->id, 'user_id' => $user->id]);
        $this->assertCount(1, SubscriptionModel::all());

        $this->assertTrue(
            $user->subscribed()->contains($event),
            'The user is not subscribed to the event.'
        );
    }

    #[Test]
    public function test_user_cannot_subscribe_to_event_twice()
    {
        $event = Event::factory()->create();
        $role = Role::factory()->user()->create();
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user);

        $user->subscribeEvent($event);

        Livewire::test(Show::class, ['event' => $event])
            ->call('subscribe')
            ->assertHasNoErrors()
            ->assertRedirect(route('events.show', $event));

        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $user->id,
            'event_id' => $event->id,
        ]);

        $this->assertEquals(1, SubscriptionModel::where('user_id', $user->id)->where('event_id', $event->id)->count());
    }

    #[Test]
    public function test_user_gets_already_subscribed_message()
    {
        $event = Event::factory()->create();
        $role = Role::factory()->user()->create();
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user);

        $user->subscribeEvent($event);

        Livewire::test(Show::class, ['event' => $event])
            ->call('subscribe')
            ->assertSessionHas('flash.banner', __('Already subscribed to this event'))
            ->assertRedirect(route('events.show', $event));

        $this->assertEquals(1, SubscriptionModel::where('user_id', $user->id)->where('event_id', $event->id)->count());
    }

    #[Test]
    public function test_event_subscription_handles_mail_sending()
    {
        Mail::fake();

        $event = Event::factory()->create();
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);

        // Manually create an Subscription job instance
        $subscriptionEvent = new EventSubscription($event, $user);
        $jobuser = new SubscriptionToUser($subscriptionEvent);
        $jobuser->handle();

        Mail::assertSent(\App\Mail\Event\SubscriptionToUser::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });

        $jobadmin = new SubscriptionToAdmin($subscriptionEvent);
        $jobadmin->handle();

        Mail::assertSent(\App\Mail\Event\SubscriptionToAdmin::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }
}
