<?php

namespace Tests\Feature\Livewire\Pages;

use App\Livewire\Pages\Show;
use App\Livewire\Pages\Update;
use App\Models\Image;
use App\Models\Link;
use App\Models\Page;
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
        $page = Page::factory()->create();
        $link = Link::factory()->forLinkable($page)->create();
        $image = Image::factory()->forImageable($page)->create();

        Livewire::test(Update::class, ['page' => $page])
            ->assertSee('pageForm.title', $page->title)
            ->assertSee('pageForm.content', $page->content)
            ->assertSee('linkForm.name', $link->name)
            ->assertSee('linkForm.link_url', $link->url)
            ->assertSee('imageForm.image', $image)
            ->assertHasNoErrors();
    }

    #[Test]
    public function test_page_can_update()
    {
        $page = Page::factory()->create();

        Livewire::test(Update::class, ['page' => $page])
            ->set('pageForm.title', 'TitleMod')
            ->set('pageForm.content', 'contentMod')
            ->call('update')
            ->assertHasNoErrors();

        $this->assertDatabaseHas($page->getTable(), ['title' => 'TitleMod', 'content' => 'contentMod']);
    }

    #[Test]
    public function test_link_can_update()
    {
        $page = Page::factory()->create();
        $link = Link::factory()->forLinkable($page)->create();
        $url = fake()->url();
        Livewire::test(Update::class, ['page' => $page])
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
        $page = Page::factory()->create();
        $seo = Seo::factory()->forSeoable($page)->create();
        Livewire::test(Update::class, ['page' => $page])
            ->set('seoForm.description', 'description')
            ->set('seoForm.keywords', 'keyword, keyword2')
            ->call('update')
            ->assertHasNoErrors();

        $this->assertDatabaseHas($seo->getTable(), ['description' => 'description', 'keywords' => 'keyword, keyword2']);
    }

    #[Test]
    public function test_image_can_add()
    {
        $page = Page::factory()->create();

        $image = UploadedFile::fake()->image(storage_path('app/public/pages-images'), 640, 480);

        Livewire::test(Update::class, ['page' => $page])
            ->set('imageForm.image', $image)
            ->call('update')
            ->assertHasNoErrors();

        Livewire::test(Show::class, ['page' => $page])
            ->assertSee(asset('storage/'.$page->image_path.$page->image_name));
    }

    #[Test]
    public function test_image_can_delete()
    {
        $page = Page::factory()->create();
        $image = Image::factory()->forImageable($page)->create();

        $imagePath = $image->path.$image->name;

        $this->assertTrue(Storage::disk('local')->exists($imagePath), 'File should exist before deletion.');

        Livewire::test(Update::class, ['page' => $page])
            ->call('deleteImage')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing($image->getTable(), ['id' => $image->id]);

        $this->assertFalse(Storage::disk('local')->exists($imagePath), 'File should be deleted.');
    }
}
