<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\Pages\ListEvents;
use App\Filament\Resources\Events\RelationManagers\ImagesRelationManager;
use App\Models\Event;
use App\Models\Image;
use App\Models\Role;
use App\Models\User;
use Filament\Actions\CreateAction as FilamentCreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class EventResourceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()
            ->for(Role::factory()->admin())
            ->create();

        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_event_resource_list_renders_records(): void
    {
        $events = Event::factory()->for($this->admin)->count(3)->create();

        Livewire::test(ListEvents::class)
            ->assertOk()
            ->assertCanSeeTableRecords($events);
    }

    public function test_event_table_can_publish_and_unpublish_event(): void
    {
        $event = Event::factory()->for($this->admin)->create(['published' => false]);

        Livewire::test(ListEvents::class)
            ->assertActionExists(TestAction::make(EditAction::class)->table($event))
            ->assertActionExists(TestAction::make(DeleteAction::class)->table($event))
            ->assertActionVisible(TestAction::make('publish')->table($event))
            ->assertActionHidden(TestAction::make('unpublish')->table($event))
            ->callAction(TestAction::make('publish')->table($event));

        $this->assertTrue($event->refresh()->published);

        Livewire::test(ListEvents::class)
            ->assertActionHidden(TestAction::make('publish')->table($event))
            ->assertActionVisible(TestAction::make('unpublish')->table($event))
            ->callAction(TestAction::make('unpublish')->table($event));

        $this->assertFalse($event->refresh()->published);
    }

    public function test_event_resource_creates_event_with_image_and_seo(): void
    {
        Storage::fake(Image::DISK);
        $upload = UploadedFile::fake()->image('event.png');
        $date = now()->addDay()->startOfMinute();

        Livewire::test(CreateEvent::class)
            ->fillForm([
                'user_id' => $this->admin->id,
                'title' => 'Filament managed event',
                'description' => '<p>Event description managed through Filament.</p>',
                'date' => $date->toDateTimeString(),
                'location' => 'Budapest',
                'published' => true,
                'images' => [
                    ['name' => [$upload]],
                ],
                'seo' => [
                    'title' => 'Event SEO title',
                    'description' => 'Event SEO description',
                    'author' => $this->admin->name,
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $event = Event::query()->where('title', 'Filament managed event')->firstOrFail();
        $image = $event->images()->sole();

        $this->assertTrue($event->user->is($this->admin));
        $this->assertSame('filament_managed_event', $event->slug);
        $this->assertTrue($event->date->equalTo($date));
        $this->assertTrue($event->published);
        $this->assertSame('Event SEO title', $event->seo?->title);
        $this->assertSame('pages-images/', $image->path);
        Storage::disk(Image::DISK)->assertExists($image->full_path);
    }

    public function test_event_resource_validates_required_fields(): void
    {
        Livewire::test(CreateEvent::class)
            ->fillForm([
                'user_id' => null,
                'title' => 'bad',
                'description' => null,
                'date' => null,
            ])
            ->call('create')
            ->assertHasFormErrors([
                'user_id' => 'required',
                'title' => 'min',
                'date' => 'required',
            ]);
    }

    public function test_event_resource_registers_image_relation_manager(): void
    {
        $event = Event::factory()->for($this->admin)->create();

        Livewire::test(EditEvent::class, ['record' => $event->getRouteKey()])
            ->assertOk()
            ->assertSeeLivewire(ImagesRelationManager::class);

        $this->assertSame([
            ImagesRelationManager::class,
        ], EventResource::getRelations());
    }

    public function test_event_image_relation_manager_creates_image_with_path(): void
    {
        Storage::fake(Image::DISK);
        $event = Event::factory()->for($this->admin)->create();
        $upload = UploadedFile::fake()->image('event.png');

        Livewire::test(ImagesRelationManager::class, [
            'ownerRecord' => $event,
            'pageClass' => EditEvent::class,
        ])
            ->callAction(TestAction::make(FilamentCreateAction::class)->table(), data: [
                'name' => [$upload],
            ])
            ->assertHasNoFormErrors();

        $image = $event->images()->sole();

        $this->assertSame('pages-images/', $image->path);
        Storage::disk(Image::DISK)->assertExists($image->full_path);
    }
}
