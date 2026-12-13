<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Homes\HomeResource;
use App\Filament\Resources\Homes\Pages\CreateHome;
use App\Filament\Resources\Homes\Pages\EditHome;
use App\Filament\Resources\Homes\Pages\ListHomes;
use App\Filament\Resources\Homes\Pages\ViewHome;
use App\Filament\Resources\Homes\RelationManagers\ImagesRelationManager;
use App\Models\Home;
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

class HomeResourceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $role = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);
        $this->admin->assignRole($role->name);
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_home_resource_list_renders_records_and_actions(): void
    {
        $homes = Home::factory()->count(3)->create();

        Livewire::test(ListHomes::class)
            ->assertOk()
            ->assertCanSeeTableRecords($homes)
            ->assertCanRenderTableColumn('image')
            ->assertCanRenderTableColumn('title')
            ->assertCanRenderTableColumn('description')
            ->assertCanRenderTableColumn('url')
            ->assertCanRenderTableColumn('published')
            ->assertTableFilterExists('published')
            ->assertTableColumnExists('created_at')
            ->assertTableColumnExists('updated_at')
            ->assertActionExists(TestAction::make(EditAction::class)->table($homes->first()))
            ->assertActionExists(TestAction::make(DeleteAction::class)->table($homes->first()));
    }

    public function test_home_table_can_publish_and_unpublish_sections(): void
    {
        $home = Home::factory()->create(['published' => false]);

        Livewire::test(ListHomes::class)
            ->assertActionVisible(TestAction::make('publish')->table($home))
            ->assertActionHidden(TestAction::make('unpublish')->table($home))
            ->callAction(TestAction::make('publish')->table($home));

        $this->assertTrue($home->refresh()->published);

        Livewire::test(ListHomes::class)
            ->assertActionHidden(TestAction::make('publish')->table($home))
            ->assertActionVisible(TestAction::make('unpublish')->table($home))
            ->callAction(TestAction::make('unpublish')->table($home));

        $this->assertFalse($home->refresh()->published);
    }

    public function test_home_resource_creates_home_section(): void
    {
        Storage::fake(Image::DISK);
        $upload = UploadedFile::fake()->image('home.png');
        $description = '<p>A configurable section displayed on the landing page.</p>';
        $url = 'https://example.com/details';
        Livewire::test(CreateHome::class)
            ->fillForm([
                'title' => 'Filament home section',
                'description' => $description,
                'url' => $url,
                'images' => [
                    ['name' => [$upload]],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified()
            ->assertRedirect();

        $home = Home::query()->where('title', 'Filament home section')->firstOrFail();
        $image = $home->images()->sole();

        $this->assertSame(
            $description,
            $home->description->toString()
        );

        $this->assertSame($url, $home->url);

        $this->assertStringStartsWith(
            'pages-images/',
            $image->path
        );

        Storage::disk(Image::DISK)
            ->assertExists($image->full_path);
    }

    public function test_home_resource_validates_title_length_and_urls(): void
    {
        Livewire::test(CreateHome::class)
            ->fillForm([
                'title' => 'bad',
                'url' => 'not-a-url',
            ])
            ->call('create')
            ->assertHasFormErrors([
                'title' => 'min',
                'url' => 'url',
            ]);
    }

    public function test_home_resource_updates_home_section(): void
    {
        $home = Home::factory()->create();
        $description = '<p>Updated landing page content.</p>';
        Livewire::test(EditHome::class, ['record' => $home->getRouteKey()])
            ->fillForm([
                'title' => 'Updated home section',
                'description' => $description,
                'url' => null,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $home->refresh();

        $this->assertSame('Updated home section', $home->title);
        $this->assertSame($description, $home->description->toString());
        $this->assertNull($home->url);
    }

    public function test_home_resource_views_home_section(): void
    {
        $home = Home::factory()->create([
            'description' => '<p>Landing page content.</p>',
            'url' => 'https://example.com/details',
        ]);

        Livewire::test(ViewHome::class, ['record' => $home->getRouteKey()])
            ->assertOk()
            ->assertSchemaStateSet([
                'title' => $home->title,
                'description' => $home->description,
                'url' => $home->url,
            ]);
    }

    public function test_home_resource_registers_image_relation_manager(): void
    {
        $home = Home::factory()->create();

        Livewire::test(EditHome::class, ['record' => $home->getRouteKey()])
            ->assertOk()
            ->assertSeeLivewire(ImagesRelationManager::class);

        $this->assertSame([
            ImagesRelationManager::class,
        ], HomeResource::getRelations());
    }

    public function test_home_image_relation_manager_creates_image_with_path(): void
    {
        Storage::fake(Image::DISK);
        $home = Home::factory()->create();
        $upload = UploadedFile::fake()->image('home.png');

        Livewire::test(ImagesRelationManager::class, [
            'ownerRecord' => $home,
            'pageClass' => EditHome::class,
        ])
            ->callAction(TestAction::make(FilamentCreateAction::class)->table(), data: [
                'name' => [$upload],
            ])
            ->assertHasNoFormErrors();

        $image = $home->images()->sole();

        $this->assertSame('pages-images/', $image->path);
        Storage::disk(Image::DISK)->assertExists($image->full_path);
    }

    public function test_deleting_home_removes_related_image_and_file(): void
    {
        Storage::fake(Image::DISK);
        $home = Home::factory()->create();
        $image = Image::factory()->forImageable($home)->create();

        $home->delete();

        $this->assertModelMissing($home);
        $this->assertModelMissing($image);
        Storage::disk(Image::DISK)->assertMissing($image->full_path);
    }
}
