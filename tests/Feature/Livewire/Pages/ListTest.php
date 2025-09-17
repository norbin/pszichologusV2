<?php

namespace Tests\Feature\Livewire\Pages;

use App\Livewire\Pages\List\Index;
use App\Livewire\Pages\List\Row;
use App\Models\Image;
use App\Models\Page;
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
        $page = Page::factory()->create();

        Livewire::test(Index::class)
            ->assertSee($page->title);
    }

    #[Test]
    public function test_can_toggle_published()
    {
        $page = Page::factory()->create(['published' => false]);

        Livewire::test(Row::class, ['page' => $page])
            ->call('togglePublish')
            ->assertRedirect(route('pages.list'))
            ->assertHasNoErrors();

        $this->assertTrue($page->fresh()->published);
    }

    #[Test]
    public function test_can_delete_page()
    {
        $page = Page::factory()->create();

        $image = Image::factory()->forImageable($page)->create();

        Storage::fake('local');

        $imagePath = 'pages-images/'.uniqid().'.png';
        Storage::disk('public')->put($imagePath, 'dummy content');

        Livewire::test(Row::class, ['page' => $page])
            ->call('destroy')
            ->assertRedirect(route('pages.list'))
            ->assertHasNoErrors();

        $this->assertDatabaseCount('pages', 0);

        $this->assertFalse(Storage::disk('local')->exists($imagePath));
    }
}
