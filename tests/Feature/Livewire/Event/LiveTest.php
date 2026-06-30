<?php

namespace Tests\Feature\Livewire\Event;

use App\Livewire\Event\Live;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LiveTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully()
    {
        Livewire::test(Live::class)
            ->assertStatus(200);
    }

    #[Test]
    public function can_not_see_events_in_the_past()
    {
        $event1 = Event::factory()->create(['date' => now()->addDay(-10)]);
        $event2 = Event::factory()->create(['date' => now()->addDay(1)]);

        Livewire::test(Live::class)
            ->assertSee($event2->title)
            ->assertDontSee($event1->title)
            ->assertHasNoErrors();
    }

    #[Test]
    public function can_not_see_unpublished_events(): void
    {
        $publishedEvent = Event::factory()->create([
            'date' => now()->addDay(),
            'published' => true,
        ]);
        $unpublishedEvent = Event::factory()->create([
            'date' => now()->addDay(),
            'published' => false,
        ]);

        Livewire::test(Live::class)
            ->assertSee($publishedEvent->title)
            ->assertDontSee($unpublishedEvent->title);
    }
}
