<?php

namespace Tests\Feature\Livewire;

use App\Events\ContactMessages;
use App\Jobs\Contact\CustomerSubmittedJob;
use App\Listeners\ContactMessagesListener;
use App\Livewire\Contact\Contact;
use App\Mail\Contact\MailToAdmin;
use App\Mail\Contact\MailToUser;
use App\Models\Role;
use App\Models\ServiceCost;
use App\Models\User;
use Database\Seeders\ServiceCostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    #[Test]
    public function renders_successfully()
    {
        Livewire::test(Contact::class)
            ->assertStatus(200);
    }

    #[Test]
    public function renders_seeded_service_costs(): void
    {
        $this->seed(ServiceCostSeeder::class);
        $this->seed(ServiceCostSeeder::class);

        Livewire::test(Contact::class)
            ->assertSee('Egyéni tanácsadás (50 perc)')
            ->assertSee('Egyéni családállítás (1,5 óra)')
            ->assertSee('Családállítás')
            ->assertSee('Segítői részvétel')
            ->assertSee('Online tanácsadás is elérhető');

        $this->assertSame(4, ServiceCost::query()->count());
    }

    #[Test]
    public function test_message_sent_to_database()
    {
        Event::fake();

        Livewire::test(Contact::class)
            ->set('form.name', 'John Doe')
            ->set('form.email', 'john@doe.com')
            ->set('form.message', 'Ez uzenet')
            ->call('save');

        $this->assertDatabaseHas('contacts', [
            'name' => 'John Doe',
            'email' => 'john@doe.com',
            'message' => 'Ez uzenet',
        ]);
    }

    #[Test]
    public function test_event_is_dispatched_when_contact_form_is_submitted()
    {
        Event::fake();

        Livewire::test(Contact::class)
            ->set('form.name', 'John Doe')
            ->set('form.email', 'john@doe.com')
            ->set('form.message', 'Ez uzenet')
            ->call('save');

        Event::assertDispatched(ContactMessages::class, function ($event) {
            return $event->contact->name === 'John Doe' && $event->contact->email === 'john@doe.com';
        });
    }

    #[Test]
    public function test_event_fires()
    {
        Mail::fake();
        Event::fake();

        Livewire::test(Contact::class)
            ->set('form.name', 'John Doe')
            ->set('form.email', 'john@doe.com')
            ->set('form.message', 'Ez uzenet')
            ->call('save')
            ->assertRedirect('/contact');

        Event::assertDispatched(ContactMessages::class);
    }

    #[Test]
    public function test_email_sent_from_listener()
    {
        Mail::fake();
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);
        $customer = \App\Models\Contact::factory()->create(['email' => 'john@doe.com']);
        $event = new ContactMessages($customer);

        $listener = new ContactMessagesListener;
        $listener->handle($event);

        // Assert that the email was sent
        Mail::assertSent(MailToUser::class);
        Mail::assertSent(MailToAdmin::class);
    }

    #[Test]
    public function test_it_dispatches_job_when_event_firing()
    {
        $customer = \App\Models\Contact::factory()->create(['email' => 'john@doe.com']);

        // Create the event instance
        $event = new ContactMessages($customer);

        // Act: Fake the queue and handle the event
        Queue::fake();

        $listener = new ContactMessagesListener;
        $listener->handle($event);

        Queue::assertPushed(CustomerSubmittedJob::class);
    }
}
