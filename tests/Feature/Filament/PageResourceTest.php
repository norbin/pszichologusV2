<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Filament\Resources\Pages\Pages\ViewPage;
use App\Filament\Resources\Pages\RelationManagers\ImagesRelationManager;
use App\Filament\Resources\Pages\RelationManagers\LinksRelationManager;
use App\Filament\Resources\Pages\RelationManagers\SeoRelationManager;
use App\Models\Image;
use App\Models\Link;
use App\Models\Page;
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

it('lists content and renders for admin', function () {
    $page = Page::factory()->create();

    Livewire::test(ListPages::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords(collect([$page]));
});

it('can load LinksRelationalManager', function () {
    $page = Page::factory()->create();

    Livewire::test(LinksRelationManager::class, [
        'ownerRecord' => $page,
        'pageClass' => EditPage::class,
    ])
        ->assertSuccessful();
});

it('can load ImageRelationalManager', function () {
    $page = Page::factory()->create();

    Livewire::test(ImagesRelationManager::class, [
        'ownerRecord' => $page,
        'pageClass' => EditPage::class,
    ])
        ->assertSuccessful();
});

it('can render Columns', function () {
    Page::factory()->count(3)->create();

    Livewire::test(ListPages::class)
        ->assertCanRenderTableColumn('user.name')
        ->assertCanRenderTableColumn('title')
        ->assertCanRenderTableColumn('slug')
        ->assertCanRenderTableColumn('published')
        ->assertCanRenderTableColumn('image');
});

it('can search posts by title', function () {
    $pages = Page::factory()->count(10)->create();
    $title = $pages->first()->title;

    Livewire::test(ListPages::class)
        ->searchTable($title)
        ->assertCanSeeTableRecords($pages->where('title', $title))
        ->assertCanNotSeeTableRecords($pages->where('title', '!=', $title));
});

it('has a published filter', function () {
    Livewire::test(ListPages::class)
        ->assertTableFilterExists('published');
});

it('has a link text input', function () {
    Livewire::test(CreatePage::class)
        ->assertFormFieldExists('link', fn (TextInput $field): bool => $field->isUrl());
});

it('validates page creation', function (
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
        ->test(CreatePage::class)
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

it('can create page with link', function () {
    Livewire::test(CreatePage::class)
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

    $page = Page::query()->where('title', 'Valid title')->firstOrFail();

    expect($page->link)->toBe('https://example.com/details');
});

it('can render edit page', function () {
    $page = Page::factory()->create([
        'content' => '<p>Page content managed through Filament.</p>',
        'link' => 'https://example.com/details',
    ]);

    Livewire::test(EditPage::class, [
        'record' => $page->id,
    ])
        ->assertOk()
        ->assertSchemaStateSet(function (array $state) use ($page): bool {
            expect($state['title'])->toBe($page->title);
            expect($state['link'])->toBe($page->link);

            expect($state['content'])
                ->toBeArray()
                ->and($state['content']['type'])->toBe('doc')
                ->and($state['content']['content'][0]['type'])->toBe('paragraph')
                ->and($state['content']['content'][0]['content'][0]['text'])
                ->toBe('Page content managed through Filament.');

            return true;
        });
});

it('can update page', function () {
    $page = Page::factory()->create();

    Livewire::test(EditPage::class, [
        'record' => $page->id,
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

    expect($page->refresh()->link)->toBe('https://example.com/updated');
});

it('can load view page', function () {
    $page = Page::factory()->create();

    Livewire::test(ViewPage::class, [
        'record' => $page->id,
    ])
        ->assertOk()
        ->assertSchemaStateSet([
            'title' => $page->title,
            'content' => $page->content,
            'published' => $page->published,
        ]);
});

it('can display page images', function () {
    $page = Page::factory()->create();

    $images = Image::factory()
        ->count(2)
        ->forImageable($page)
        ->create();

    Livewire::test(ImagesRelationManager::class, [
        'ownerRecord' => $page,
        'pageClass' => ViewPage::class,
    ])
        ->assertOk()
        ->assertCanSeeTableRecords($images);
});

it('can display page links', function () {
    $page = Page::factory()->create();

    $links = Link::factory()
        ->count(2)
        ->forLinkable($page)
        ->create();

    Livewire::test(LinksRelationManager::class, [
        'ownerRecord' => $page,
        'pageClass' => ViewPage::class,
    ])
        ->assertOk()
        ->assertCanSeeTableRecords($links);
});

it('can load SeoRelationalManager', function () {
    $page = Page::factory()->create();

    $seo = Seo::factory()
        ->forSeoable($page)
        ->create();

    Livewire::test(SeoRelationManager::class, [
        'ownerRecord' => $page,
        'pageClass' => ViewPage::class,
    ])
        ->assertOk()
        ->assertCanSeeTableRecords(collect([$seo]));
});
