<?php

namespace Tests\Feature\Livewire\Article;

use App\Livewire\Articles\Show;
use App\Models\Article;
use App\Models\Image;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    User::factory()->create();

    $this->article = Article::factory()->create([
        'link' => null,
        'published' => true,
    ]);

    $this->image = Image::factory()->create([
        'imageable_id' => $this->article->id,
        'imageable_type' => Article::class,
    ]);
});

it('can render successfully and show content', function () {
    Livewire::test(Show::class, [
        'article' => $this->article,
        'image' => $this->article->images()->first(),
    ])
        ->assertSuccessful()
        ->assertSeeLivewire('articles.show')
        ->assertSee($this->image->name)
        ->assertSee($this->article->title)
        ->assertSeeHtml($this->article->content);
});

it('can show link', function () {
    $this->article->update([
        'link' => 'https://example.com/session',
    ]);

    Livewire::test(Show::class, ['article' => $this->article])
        ->assertSuccessful()
        ->assertSeeHtml('href="https://example.com/session"')
        ->assertSee('https://example.com/session');
});

it('can not see unpublished article', function () {
    $this->article->update(['published' => false]);

    Livewire::test(Show::class, ['article' => $this->article])
        ->assertNotFound();
});
