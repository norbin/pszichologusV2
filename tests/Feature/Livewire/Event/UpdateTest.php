<?php

namespace Tests\Feature\Livewire\Event;

use App\Livewire\Event\Show;
use App\Livewire\Event\Update;
use App\Models\Event;
use App\Models\Image;
use App\Models\Role;
use App\Models\Seo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Test;
use Tests\TestCase;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    #[\PHPUnit\Framework\Attributes\Test]
    public function test_renders_successfully()
    {
        $event = Event::factory()->create();
        $image = Image::factory()->forImageable($event)->create();

        Livewire::test(Update::class, ['event' => $event])
            ->assertSee('eventForm.title', $event->title)
            ->assertSee('eventForm.description', $event->description)
            ->assertSee('eventForm.location', $event->location)
            ->assertSee('eventForm.date', $event->date)
            ->assertSee('imageForm.image', $image)
            ->assertHasNoErrors();
    }

    #[Test]
    public function test_event_can_update()
    {
        $event = Event::factory()->create();

        Livewire::test(Update::class, ['event' => $event])
            ->set('eventForm.title', 'TitleMod')
            ->set('eventForm.description', 'DescriptionMod')
            ->call('update')
            ->assertHasNoErrors();

        $this->assertDatabaseHas($event->getTable(), ['title' => 'TitleMod', 'description' => 'DescriptionMod']);
    }

    #[Test]
    public function test_seo_can_update()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);
        $event = Event::factory()->create();
        $seo = Seo::factory()->forSeoable($event)->create();
        Livewire::test(Update::class, ['event' => $event])
            ->set('seoForm.description', 'description')
            ->set('seoForm.keywords', 'keyword, keyword2')
            ->call('update')
            ->assertHasNoErrors();

        $this->assertDatabaseHas($seo->getTable(), ['description' => 'description', 'keywords' => 'keyword, keyword2']);
    }

    #[Test]
    public function test_image_can_add()
    {
        $event = Event::factory()->create();

        $image = UploadedFile::fake()->image(storage_path('app/public/events-images'), 640, 480);

        Livewire::test(Update::class, ['event' => $event])
            ->set('imageForm.image', $image)
            ->call('update')
            ->assertHasNoErrors();

        Livewire::test(Show::class, ['event' => $event])
            ->assertSee(asset('storage/'.$event->image_path.$event->image_name));
    }

    #[Test]
    public function test_image_can_delete()
    {
        $event = Event::factory()->create();
        $image = Image::factory()->forImageable($event)->create();

        $imagePath = $image->path.$image->name;

        $this->assertTrue(Storage::disk('local')->exists($imagePath), 'File should exist before deletion.');

        Livewire::test(Update::class, ['event' => $event])
            ->call('deleteImage')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing($image->getTable(), ['id' => $image->id]);

        $this->assertFalse(Storage::disk('local')->exists($imagePath), 'File should be deleted.');
    }
}
