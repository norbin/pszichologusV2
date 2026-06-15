<?php

namespace Tests\Feature\Livewire\Event;

use App\Livewire\Event\Create;
use App\Livewire\Event\Show;
use App\Models\Event;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CreateTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);

        Livewire::test(Create::class)
            ->assertStatus(200);
    }

    #[Test]
    public function test_can_create_event()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);

        Livewire::test(Create::class)
            ->set('form.title', 'Title')
            ->set('form.description', 'Description')
            ->set('form.date', '2024-12-14 00:00:12')
            ->set('form.location', 'Location')
            ->call('save');

        $this->assertDatabaseCount('events', 1);
        $this->assertDatabaseHas('events', ['title' => 'Title']);

        $event = Event::first();

        Livewire::test(Show::class, ['event' => $event])
            ->assertSee('Title')
            ->assertSee('Description');
    }

    #[Test]
    public function test_can_create_images()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);
        $image = UploadedFile::fake()->image('event.jpg', 640, 480);

        Livewire::test(Create::class)
            ->set('form.title', 'Title')
            ->set('form.description', 'Description')
            ->set('form.date', '2024-12-14 00:00:12')
            ->set('form.image', $image)
            ->call('save')
            ->assertHasNoErrors();

        $event = Event::first();

        Livewire::test(Show::class, ['event' => $event])
            ->assertSee($event->image);
        Livewire::test(Show::class, ['event' => $event])
            ->assertSee(asset('storage/'.$event->image_path.$event->image_name));
    }

    #[Test]
    public function test_create_default_values_for_seo_if_no_data_retrieved()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);
        Livewire::test(Create::class)
            ->set('form.title', 'Title')
            ->set('form.description', 'Description')
            ->set('form.date', '2024-12-14 00:00:12')
            ->call('save')
            ->assertHasNoErrors();

        $event = Event::all()->first();
        $description = substr(html_entity_decode(strip_tags($event->description)), 0, 200);

        $this->assertDatabaseHas('seos', [
            'keywords' => config('seo.keywords'),
            'robots' => config('seo.robots'),
            'description' => $description,
        ]);
    }

    #[Test]
    public function test_can_create_seo_with_data()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);
        Livewire::test(Create::class)
            ->set('form.title', 'Title')
            ->set('form.description', 'Description')
            ->set('form.seoDescription', 'Seo description')
            ->set('form.keywords', 'Seo keywords')
            ->set('form.date', '2024-12-14 00:00:12')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('seos', [
            'description' => 'Seo description',
            'keywords' => 'Seo keywords',
            'robots' => config('seo.robots'),
        ]);
    }
}
