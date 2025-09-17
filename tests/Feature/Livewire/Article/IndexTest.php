<?php

namespace Tests\Feature\Livewire\Article;

use App\Livewire\Articles\Index;
use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_articles_component_render()
    {
        $articles = Article::factory(5)->create();

        Livewire::test(Index::class, ['articles' => $articles])
            ->assertStatus(200)
            ->assertViewHas('articles', $articles)
            ->assertSee($articles[0]->title);
    }
}
