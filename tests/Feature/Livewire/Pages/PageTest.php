<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Livewire\Pages\Show;
use Livewire\Livewire;
use App\Models\Image;
use App\Models\Page;
use App\Models\User;

uses(RefreshDatabase::class);

beforeEach(function () {
    User::factory()->create();

    $this->page = Page::factory()->create([
        'link' => null,
        'published' => true,
    ]);

    $this->image = Image::factory()->create([
        'imageable_id' => $this->page->id,
        'imageable_type' => Page::class,
    ]);
});

it('can render successfully and show content', function () {
    Livewire::test(Show::class, [
        'page' => $this->page,
        'image' => $this->page->images()->first(),
    ])
        ->assertSuccessful()
        ->assertSeeLivewire('pages.show')
        ->assertSee($this->image->name)
        ->assertSee($this->page->title)
        ->assertSeeHtml($this->page->content);
});

it('can show link', function () {
    $this->page->update([
        'link' => 'https://example.com/session',
    ]);

    Livewire::test(Show::class, ['page' => $this->page])
        ->assertSuccessful()
        ->assertSeeHtml('href="https://example.com/session"')
        ->assertSee('https://example.com/session');
});

it('can not see unpublished page', function () {
    $this->page->update(['published' => false]);

    Livewire::test(Show::class, ['page' => $this->page])
        ->assertNotFound();
});
