<?php

namespace Tests\Feature\Livewire\Article;

use App\Livewire\Articles\List\Index;
use App\Livewire\Articles\List\Row;
use App\Models\Article;
use App\Models\Image;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ListTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully()
    {
        Livewire::test(Index::class)
            ->assertStatus(200);
    }

    #[Test]
    public function test_can_see_pages()
    {
        $article = Article::factory()->create();

        Livewire::test(Index::class)
            ->assertSee($article->title);
    }

    #[Test]
    public function test_can_toggle_published()
    {
        $article = Article::factory()->create(['published' => false]);

        Livewire::test(Row::class, ['article' => $article])
            ->call('togglePublish')
            ->assertRedirect(route('articles.list'))
            ->assertHasNoErrors();

        $this->assertTrue($article->fresh()->published);
    }

    #[Test]
    public function test_can_delete_page()
    {
        $article = Article::factory()->create();

        $image = Image::factory()->forImageable($article)->create();

        Storage::fake('local');

        $imagePath = 'articles-images/'.uniqid().'.png';
        Storage::disk('public')->put($imagePath, 'dummy content');

        Livewire::test(Row::class, ['article' => $article])
            ->call('destroy')
            ->assertRedirect(route('articles.list'))
            ->assertHasNoErrors();

        $this->assertDatabaseCount('articles', 0);

        $this->assertFalse(Storage::disk('local')->exists($imagePath));
    }
}
