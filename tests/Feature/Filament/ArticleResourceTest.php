<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\Articles\Pages\ListArticles;
use App\Filament\Resources\Articles\Pages\ViewArticle;
use App\Filament\Resources\Articles\RelationManagers\ImagesRelationManager;
use App\Filament\Resources\Articles\RelationManagers\SeoRelationManager;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ViewPage;
use App\Filament\Resources\Pages\RelationManagers\LinksRelationManager;
use App\Models\Article;
use App\Models\Image;
use App\Models\Link;
use App\Models\Role;
use App\Models\Seo;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create();
    $adminRole = Role::firstOrCreate([
        'name' => 'admin',
        'guard_name' => 'web',
    ]);
    $this->admin->assignRole($adminRole);

    $this->superAdmin = User::factory()->create();
    $superAdminRole = Role::firstOrCreate([
        'name' => 'super_admin',
        'guard_name' => 'web',
    ]);
    $this->superAdmin->assignRole($superAdminRole);

    $this->actingAs($this->admin);
    Filament::setCurrentPanel('admin');
});

it('lists articles and renders only for admin', function () {
    $article = Article::factory()->create();

    Livewire::test(ListArticles::class, ['article' => $article])
        ->assertSuccessful()
        ->assertCanSeeTableRecords(collect([$article]));
});
it('can load LinkRelationalManager', function () {
    $article = Article::factory()->create();

    Livewire::test(LinksRelationManager::class, [
        'ownerRecord' => $article,
        'pageClass' => EditPage::class,
    ])
        ->assertSuccessful();
});
it('can load ImageRelationalManager', function () {
    $article = Article::factory()->create();

    Livewire::test(ImagesRelationManager::class, [
        'ownerRecord' => $article,
        'pageClass' => EditPage::class,
    ])
        ->assertSuccessful();
});

it('can render Columns', function () {
    Article::factory()->count(3)->create();

    Livewire::test(ListArticles::class)
        ->assertCanRenderTableColumn('user.name')
        ->assertCanRenderTableColumn('title')
        ->assertCanRenderTableColumn('slug')
        ->assertCanRenderTableColumn('published')
        ->assertCanRenderTableColumn('image');
});

it('can search posts by title', function () {
    $article = Article::factory()->count(10)->create();
    $title = $article->first()->title;

    Livewire::test(ListArticles::class)
        ->searchTable($title)
        ->assertCanSeeTableRecords($article->where('title', $title))
        ->assertCanNotSeeTableRecords($article->where('title', '!=', $title));
});

it('has a published filter', function () {
    Livewire::test(ListArticles::class)
        ->assertTableFilterExists('published');
});

it('has a link text input', function () {
    Livewire::test(CreateArticle::class)
        ->assertFormFieldExists('link', fn (TextInput $field): bool => $field->isUrl());
});

it('validate article creation', function (
    string $field,
    mixed $value,
    string $rule,
) {
    $data = [
        'user_id' => $this->admin->id,
        'title' => 'Valid title',
        'content' => '<p>This is valid content.</p>',
        'link' => 'https://example.com/details',
        'published' => true,
    ];

    $data[$field] = $value;

    Livewire::actingAs($this->admin)
        ->test(CreateArticle::class)
        ->fillForm($data)
        ->call('create')
        ->assertHasFormErrors([
            $field => $rule,
        ]);
})->with([
    '`user_id` is required' => ['user_id', null, 'required'],
    '`title` is required' => ['title', null, 'required'],
    '`title` must be at least five characters' => ['title', 'bad', 'min'],
    '`link` must be a valid URL' => ['link', 'not-a-url', 'url'],
]);

it('can create article with link', function () {
    Livewire::test(CreateArticle::class)
        ->fillForm([
            'user_id' => $this->admin->id,
            'title' => 'Valid title',
            'content' => '<p>This is valid content.</p>',
            'link' => 'https://example.com/details',
            'published' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $article = Article::query()->where('title', 'Valid title')->firstOrFail();

    expect($article->link)->toBe('https://example.com/details');
});
it('can render edit article', function () {
    $article = Article::factory()->create([
        'link' => 'https://example.com/details',
    ]);

    Livewire::test(EditArticle::class, [
        'record' => $article->id,
    ])
        ->assertOk()
        ->assertSchemaStateSet(function (array $state) use ($article): bool {
            expect($state['title'])->toBe($article->title);
            expect($state['link'])->toBe($article->link);

            expect($state['content'])
                ->toBeArray()
                ->and($state['content']['type'])->toBe('doc')
                ->and($state['content']['content'][0]['type'])->toBe('paragraph')
                ->and($state['content']['content'][0]['content'][0]['text'])
                ->toBe($article->content->toString());

            return true;
        });
});
it('can update article', function () {
    $article = Article::factory()->create();

    Livewire::test(EditArticle::class, [
        'record' => $article->id,
    ])->fillForm([
        'user_id' => $this->admin->id,
        'title' => 'Valid title',
        'content' => '<p>This is valid content.</p>',
        'link' => 'https://example.com/updated',
        'published' => true,
    ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect($article->refresh()->link)->toBe('https://example.com/updated');
});

it('can load view article', function () {
    $article = Article::factory()->create();

    Livewire::test(ViewArticle::class, [
        'record' => $article->id,
    ])
        ->assertOk()
        ->assertSchemaStateSet([
            'title' => $article->title,
            'content' => $article->content,
            'published' => $article->published,
        ]);
});

it('can display article images', function () {
    $article = Article::factory()->create();

    $images = Image::factory()
        ->count(2)
        ->forImageable($article)
        ->create();

    Livewire::test(ImagesRelationManager::class, [
        'ownerRecord' => $article,
        'pageClass' => ViewPage::class,
    ])
        ->assertOk()
        ->assertCanSeeTableRecords($images);
});

it('can display article links', function () {
    $article = Article::factory()->create();

    $links = Link::factory()
        ->count(2)
        ->forLinkable($article)
        ->create();

    Livewire::test(LinksRelationManager::class, [
        'ownerRecord' => $article,
        'pageClass' => ViewArticle::class,
    ])
        ->assertOk()
        ->assertCanSeeTableRecords($links);
});

it('can load SeoRelationalManager', function () {
    $article = Article::factory()->create();

    $seo = Seo::factory()
        ->forSeoable($article)
        ->create();

    Livewire::test(SeoRelationManager::class, [
        'ownerRecord' => $article,
        'pageClass' => ViewArticle::class,
    ])
        ->assertOk()
        ->assertCanSeeTableRecords(collect([$seo]));
});

/*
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
*/
