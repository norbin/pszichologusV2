<?php

namespace Tests\Feature\Livewire\Pages;

use App\Livewire\Pages\Create;
use App\Livewire\Pages\Show;
use App\Models\Page;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CreateTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);

        Livewire::test(Create::class)
            ->assertStatus(200);
    }

    #[Test]
    public function test_can_create_page()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);

        Livewire::test(Create::class)
            ->set('form.title', 'Title')
            ->set('form.content', 'Content')
            ->call('save');

        $this->assertDatabaseCount('pages', 1);
        $this->assertDatabaseHas('pages', ['title' => 'Title']);

        $page = Page::first();

        Livewire::test(Show::class, ['page' => $page])
            ->assertSee('Title')
            ->assertSee('Content');
    }

    #[Test]
    public function test_can_create_link()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);
        $url = fake()->url();

        Livewire::test(Create::class)
            ->set('form.title', 'Title')
            ->set('form.content', 'Content')
            ->set('form.link_url', $url)
            ->set('form.published', true)
            ->call('save');

        $this->assertDatabaseHas('pages', ['published' => true]);
        $this->assertDatabaseCount('links', 1);
        $this->assertDatabaseHas('links', ['url' => $url]);
    }

    #[Test]
    public function test_can_create_images()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);
        $image = UploadedFile::fake()->image('page.jpg', 640, 480);

        Livewire::test(Create::class)
            ->set('form.title', 'Title')
            ->set('form.content', 'Content')
            ->set('form.image', $image)
            ->call('save')
            ->assertHasNoErrors();

        $page = Page::first();

        Livewire::test(Show::class, ['page' => $page])
            ->assertSee($page->image);
        Livewire::test(Show::class, ['page' => $page])
            ->assertSee(asset('storage/'.$page->image_path.$page->image_name));
    }

    #[Test]
    public function test_create_default_values_for_seo_if_no_data_retrieved()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);
        Livewire::test(Create::class)
            ->set('form.title', 'Title')
            ->set('form.content', 'Content')
            ->call('save')
            ->assertHasNoErrors();

        $page = Page::all()->first();
        $description = substr(strip_tags($page->content), 0, 100);

        $this->assertDatabaseHas('seos', [
            'keywords' => config('seo.keywords'),
            'robots' => config('seo.robots'),
            'description' => $description,
        ]);
    }

    #[Test]
    public function test_can_create_seo_width_data()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);
        Livewire::test(Create::class)
            ->set('form.title', 'Title')
            ->set('form.content', 'Content')
            ->set('form.description', 'Seo description')
            ->set('form.keywords', 'Seo keywords')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('seos', [
            'description' => 'Seo description',
            'keywords' => 'Seo keywords',
            'robots' => config('seo.robots'),
        ]);
    }
}
