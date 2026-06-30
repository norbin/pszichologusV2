<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\Articles\Pages\ListArticles;
use App\Filament\Resources\Articles\RelationManagers\ImagesRelationManager;
use App\Filament\Resources\Articles\RelationManagers\LinksRelationManager;
use App\Models\Article;
use App\Models\Image;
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

class ArticleResourceTest extends TestCase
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

    public function test_article_resource_list_renders_records(): void
    {
        $articles = Article::factory()->for($this->admin)->count(3)->create();

        Livewire::test(ListArticles::class)
            ->assertOk()
            ->assertCanSeeTableRecords($articles);
    }

    public function test_article_table_can_publish_and_unpublish_article(): void
    {
        $article = Article::factory()
            ->for($this->admin)
            ->create(['published' => false]);

        Livewire::test(ListArticles::class)
            ->assertActionExists(TestAction::make('edit')->table($article))
            ->assertActionExists(TestAction::make('delete')->table($article))
            ->assertActionVisible(TestAction::make('publish')->table($article))
            ->assertActionHidden(TestAction::make('unpublish')->table($article))
            ->callAction(TestAction::make('publish')->table($article));

        $this->assertTrue($article->refresh()->published);

        Livewire::test(ListArticles::class)
            ->assertActionHidden(TestAction::make('publish')->table($article))
            ->assertActionVisible(TestAction::make('unpublish')->table($article))
            ->callAction(TestAction::make('unpublish')->table($article));

        $this->assertFalse($article->refresh()->published);
    }

    public function test_article_resource_creates_article_with_image_and_seo(): void
    {
        Storage::fake(Image::DISK);
        $upload = UploadedFile::fake()->image('article.png');

        Livewire::test(CreateArticle::class)
            ->fillForm([
                'user_id' => $this->admin->id,
                'title' => 'Filament managed article',
                'content' => '<p>Article content managed through Filament.</p>',
                'published' => true,
                'images' => [
                    ['name' => [$upload]],
                ],
                'seo' => [
                    'title' => 'Article SEO title',
                    'description' => 'Article SEO description',
                    'author' => $this->admin->name,
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $article = Article::query()->where('title', 'Filament managed article')->firstOrFail();
        $image = $article->images()->sole();

        $this->assertTrue($article->user->is($this->admin));
        $this->assertSame('filament_managed_article', $article->slug);
        $this->assertTrue($article->published);
        $this->assertSame('Article SEO title', $article->seo?->title);
        $this->assertSame('pages-images/', $image->path);
        Storage::disk(Image::DISK)->assertExists($image->full_path);
    }

    public function test_article_resource_validates_required_fields(): void
    {
        Livewire::test(CreateArticle::class)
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

    public function test_article_resource_registers_relation_managers(): void
    {
        $article = Article::factory()->for($this->admin)->create();

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->assertOk()
            ->assertSeeLivewire(ImagesRelationManager::class);

        Livewire::test(ImagesRelationManager::class, [
            'ownerRecord' => $article,
            'pageClass' => EditArticle::class,
        ])->assertOk();

        Livewire::test(LinksRelationManager::class, [
            'ownerRecord' => $article,
            'pageClass' => EditArticle::class,
        ])->assertOk();

        $this->assertSame([
            ImagesRelationManager::class,
            LinksRelationManager::class,
        ], ArticleResource::getRelations());
    }

    public function test_article_image_relation_manager_creates_image_with_path(): void
    {
        Storage::fake(Image::DISK);
        $article = Article::factory()->for($this->admin)->create();
        $upload = UploadedFile::fake()->image('article.png');

        Livewire::test(ImagesRelationManager::class, [
            'ownerRecord' => $article,
            'pageClass' => EditArticle::class,
        ])
            ->callAction(TestAction::make(FilamentCreateAction::class)->table(), data: [
                'name' => [$upload],
            ])
            ->assertHasNoFormErrors();

        $image = $article->images()->sole();

        $this->assertSame('pages-images/', $image->path);
        Storage::disk(Image::DISK)->assertExists($image->full_path);
    }
}
