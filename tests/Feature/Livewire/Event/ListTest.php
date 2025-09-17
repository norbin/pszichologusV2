<?php

namespace Tests\Feature\Livewire\Event;

use App\Livewire\Event\List\Index;
use App\Livewire\Event\List\Row;
use App\Models\Event;
use App\Models\Image;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ListTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully()
    {
        Livewire::test(Index::class)
            ->assertStatus(200);
    }

    #[Test]
    public function test_can_see_events()
    {
        $event = Event::factory()->create();

        Livewire::test(Index::class)
            ->assertSee($event->title);
    }

    #[Test]
    public function test_can_see_subscribers()
    {
        $role = Role::factory()->user()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);
        $event = Event::factory()->create();
        $user->subscribeEvent($event);

        $event->refresh();

        Livewire::test(Row::class, ['event' => $event])
            ->assertSee($event->subscribers->count());

    }

    #[Test]
    public function test_can_delete_event()
    {
        $event = Event::factory()->create();

        $image = Image::factory()->forImageable($event)->create();

        Storage::fake('local');

        $imagePath = 'events-images/'.uniqid().'.png';
        Storage::disk('public')->put($imagePath, 'dummy content');

        Livewire::test(Row::class, ['event' => $event])
            ->call('destroy')
            ->assertRedirect(route('events.list'))
            ->assertHasNoErrors();

        $this->assertDatabaseCount('events', 0);

        $this->assertFalse(Storage::disk('local')->exists($imagePath));
    }
}
