<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Filament\Resources\Pages\RelationManagers\ImagesRelationManager;
use App\Filament\Resources\Pages\RelationManagers\LinksRelationManager;
use App\Models\Image;
use App\Models\Page;
use App\Models\Role;
use App\Models\User;
use Filament\Actions\CreateAction as FilamentCreateAction;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PageResourceTest extends TestCase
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

    public function test_page_resource_list_renders_records(): void
    {
        $pages = Page::factory()
            ->for($this->admin)
            ->count(3)
            ->create();

        Livewire::test(ListPages::class)
            ->assertOk()
            ->assertCanSeeTableRecords($pages);
    }

    public function test_page_table_can_publish_and_unpublish_page(): void
    {
        $page = Page::factory()
            ->for($this->admin)
            ->create(['published' => false]);

        Livewire::test(ListPages::class)
            ->assertActionExists(TestAction::make('edit')->table($page))
            ->assertActionExists(TestAction::make('delete')->table($page))
            ->assertActionVisible(TestAction::make('publish')->table($page))
            ->assertActionHidden(TestAction::make('unpublish')->table($page))
            ->callAction(TestAction::make('publish')->table($page));

        $this->assertTrue($page->refresh()->published);

        Livewire::test(ListPages::class)
            ->assertActionHidden(TestAction::make('publish')->table($page))
            ->assertActionVisible(TestAction::make('unpublish')->table($page))
            ->callAction(TestAction::make('unpublish')->table($page));

        $this->assertFalse($page->refresh()->published);
    }

    public function test_only_administrators_can_access_admin_panel(): void
    {
        $regularUser = User::factory()
            ->for(Role::factory()->user())
            ->create();
        $panel = Filament::getPanel('admin');

        $this->assertTrue($this->admin->canAccessPanel($panel));
        $this->assertFalse($regularUser->canAccessPanel($panel));
    }

    public function test_page_resource_creates_page_with_seo_relation(): void
    {
        Livewire::test(CreatePage::class)
            ->fillForm([
                'user_id' => $this->admin->id,
                'title' => 'Filament managed page',
                'content' => '<p>Page content managed through Filament.</p>',
                'published' => true,
                'seo' => [
                    'title' => 'Filament SEO title',
                    'description' => 'Filament SEO description',
                    'keywords' => 'filament, page',
                    'author' => $this->admin->name,
                    'robots' => 'index, follow',
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified()
            ->assertRedirect();

        $page = Page::query()->where('title', 'Filament managed page')->firstOrFail();

        $this->assertTrue($page->user->is($this->admin));
        $this->assertSame('filament_managed_page', $page->slug);
        $this->assertTrue($page->published);
        $this->assertSame('Filament SEO title', $page->seo?->title);
    }

    public function test_page_resource_creates_page_with_image(): void
    {
        Storage::fake(Image::DISK);

        $upload = UploadedFile::fake()->image('page-image.png');

        Livewire::test(CreatePage::class)
            ->fillForm([
                'user_id' => $this->admin->id,
                'title' => 'Page with an image',
                'content' => '<p>Page content with an uploaded image.</p>',
                'published' => true,
                'images' => [
                    ['name' => [$upload]],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $page = Page::query()->where('title', 'Page with an image')->firstOrFail();
        $image = $page->images()->sole();

        $this->assertSame('pages-images/', $image->path);
        $this->assertStringNotContainsString('/', $image->name);
        Storage::disk(Image::DISK)->assertExists($image->full_path);
    }

    public function test_image_relation_manager_creates_image_with_path(): void
    {
        Storage::fake(Image::DISK);

        $page = Page::factory()->for($this->admin)->create();
        $upload = UploadedFile::fake()->image('page-image.png');

        Livewire::test(ImagesRelationManager::class, [
            'ownerRecord' => $page,
            'pageClass' => EditPage::class,
        ])
            ->callAction(TestAction::make(FilamentCreateAction::class)->table(), data: [
                'name' => [$upload],
            ])
            ->assertHasNoFormErrors();

        $image = $page->images()->sole();

        $this->assertSame('pages-images/', $image->path);
        $this->assertStringNotContainsString('/', $image->name);
        Storage::disk(Image::DISK)->assertExists($image->full_path);
    }

    public function test_page_resource_validates_required_fields(): void
    {
        Livewire::test(CreatePage::class)
            ->fillForm([
                'user_id' => null,
                'title' => 'bad',
                'content' => null,
            ])
            ->call('create')
            ->assertHasFormErrors([
                'user_id' => 'required',
                'title' => 'min',
            ]);
    }

    public function test_page_resource_edit_page_registers_relation_managers(): void
    {
        $page = Page::factory()->for($this->admin)->create();

        Livewire::test(EditPage::class, ['record' => $page->getRouteKey()])
            ->assertOk()
            ->assertSeeLivewire(ImagesRelationManager::class);

        Livewire::test(ImagesRelationManager::class, [
            'ownerRecord' => $page,
            'pageClass' => EditPage::class,
        ])->assertOk();

        Livewire::test(LinksRelationManager::class, [
            'ownerRecord' => $page,
            'pageClass' => EditPage::class,
        ])->assertOk();

        $this->assertSame([
            ImagesRelationManager::class,
            LinksRelationManager::class,
        ], PageResource::getRelations());
    }

    public function test_deleting_page_removes_relations_and_image_file(): void
    {
        Storage::fake(Image::DISK);

        $page = Page::factory()->for($this->admin)->create();
        $image = Image::factory()->forImageable($page)->create();
        $link = $page->links()->create([
            'name' => 'Related link',
            'url' => 'https://example.com',
        ]);
        $seo = $page->seo()->create([
            'title' => 'Related SEO',
        ]);

        $page->delete();

        $this->assertModelMissing($page);
        $this->assertModelMissing($image);
        $this->assertModelMissing($link);
        $this->assertModelMissing($seo);
        Storage::disk(Image::DISK)->assertMissing($image->full_path);
    }
}
