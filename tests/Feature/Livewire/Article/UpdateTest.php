<?php

namespace Feature\Livewire\Article;

use App\Livewire\Articles\Show;
use App\Livewire\Articles\Update;
use App\Models\Article;
use App\Models\Image;
use App\Models\Link;
use App\Models\Role;
use App\Models\Seo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_renders_successfully()
    {
        $article = Article::factory()->create();
        $link = Link::factory()->forLinkable($article)->create();
        $image = Image::factory()->forImageable($article)->create();

        Livewire::test(Update::class, ['article' => $article])
            ->assertSee('articleForm.title', $article->title)
            ->assertSee('articleForm.content', $article->content)
            ->assertSee('linkForm.name', $link->name)
            ->assertSee('linkForm.link_url', $link->url)
            ->assertSee('imageForm.image', $image)
            ->assertHasNoErrors();
    }

    #[Test]
    public function test_page_can_update()
    {
        $article = Article::factory()->create();

        Livewire::test(Update::class, ['article' => $article])
            ->set('articleForm.title', 'TitleMod')
            ->set('articleForm.content', 'contentMod')
            ->call('update')
            ->assertHasNoErrors();

        $this->assertDatabaseHas($article->getTable(), ['title' => 'TitleMod', 'content' => 'contentMod']);
    }

    #[Test]
    public function test_link_can_update()
    {
        $article = Article::factory()->create();
        $link = Link::factory()->forLinkable($article)->create();
        $url = fake()->url();
        Livewire::test(Update::class, ['article' => $article])
            ->set('linkForm.name', 'nameMod')
            ->set('linkForm.link_url', $url)
            ->call('update')
            ->assertHasNoErrors();

        $this->assertDatabaseHas($link->getTable(), ['name' => 'nameMod', 'url' => $url]);
    }

    #[Test]
    public function test_seo_can_update()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);
        $article = Article::factory()->create();
        $seo = Seo::factory()->forSeoable($article)->create();
        Livewire::test(Update::class, ['article' => $article])
            ->set('seoForm.description', 'description')
            ->set('seoForm.keywords', 'keyword, keyword2')
            ->call('update')
            ->assertHasNoErrors();

        $this->assertDatabaseHas($seo->getTable(), ['description' => 'description', 'keywords' => 'keyword, keyword2']);
    }

    #[Test]
    public function test_image_can_add()
    {
        $article = Article::factory()->create();

        $image = UploadedFile::fake()->image(storage_path('app/public/pages-images'), 640, 480);

        Livewire::test(Update::class, ['article' => $article])
            ->set('imageForm.image', $image)
            ->call('update')
            ->assertHasNoErrors();

        Livewire::test(Show::class, ['article' => $article])
            ->assertSee(asset('storage/'.$article->image_path.$article->image_name));
    }

    #[Test]
    public function test_image_can_delete()
    {
        $article = Article::factory()->create();
        $image = Image::factory()->forImageable($article)->create();

        $imagePath = $image->path.$image->name;

        $this->assertTrue(Storage::disk('local')->exists($imagePath), 'File should exist before deletion.');

        Livewire::test(Update::class, ['article' => $article])
            ->call('deleteImage')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing($image->getTable(), ['id' => $image->id]);

        $this->assertFalse(Storage::disk('local')->exists($imagePath), 'File should be deleted.');
    }
}
