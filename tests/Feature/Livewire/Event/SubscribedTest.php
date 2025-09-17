<?php

namespace Tests\Feature\Livewire\Event;

use App\Events\EventUnSubscription;
use App\Jobs\Event\UnSubscriptionToAdmin;
use App\Jobs\Event\UnSubscriptionToUser;
use App\Livewire\Event\Subscribed\Index;
use App\Livewire\Event\Subscribed\Row;
use App\Models\Event;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SubscribedTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully()
    {
        $role = Role::factory()->user()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);

        Livewire::test(Index::class)
            ->assertStatus(200);
    }

    #[Test]
    public function test_can_unsubscribe_from_event()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);
        $event = Event::factory()->create();
        $user->subscribeEvent($event);

        $this->assertTrue($user->subscriptions()->where('event_id', $event->id)->exists());

        Livewire::test(Row::class, ['event' => $event])
            ->call('unSubscribe', $event->id)
            ->assertHasNoErrors()
            ->assertRedirect(route('events.show', $event));

        $this->assertFalse($user->subscriptions()->where('event_id', $event->id)->exists());
    }

    #[Test]
    public function test_event_unsubscription_handles_mail_sending()
    {
        Mail::fake();

        $event = Event::factory()->create();
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);

        // Manually create an Subscription job instance
        $subscriptionEvent = new EventUnSubscription($event, $user);
        $jobuser = new UnSubscriptionToUser($subscriptionEvent);
        $jobuser->handle();

        Mail::assertSent(\App\Mail\Event\UnSubscriptiontoUser::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });

        $jobadmin = new UnSubscriptionToAdmin($subscriptionEvent);
        $jobadmin->handle();

        Mail::assertSent(\App\Mail\Event\UnSubscriptiontoAdmin::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }
}
