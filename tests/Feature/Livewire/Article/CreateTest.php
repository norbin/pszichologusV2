<?php

namespace Tests\Feature\Livewire\Article;

use App\Livewire\Articles\Create;
use App\Livewire\Articles\Show;
use App\Models\Article;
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

        $this->assertDatabaseCount('articles', 1);
        $this->assertDatabaseHas('articles', ['title' => 'Title']);

        $article = Article::first();

        Livewire::test(Show::class, ['article' => $article])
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

        $this->assertDatabaseHas('articles', ['published' => true]);
        $this->assertDatabaseCount('links', 1);
        $this->assertDatabaseHas('links', ['url' => $url]);
    }

    #[Test]
    public function test_can_create_images()
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);
        $image = UploadedFile::fake()->image('article.jpg', 640, 480);

        Livewire::test(Create::class)
            ->set('form.title', 'Title')
            ->set('form.content', 'Content')
            ->set('form.image', $image)
            ->call('save')
            ->assertHasNoErrors();

        $article = Article::first();

        Livewire::test(Show::class, ['article' => $article])
            ->assertSee($article->image);
        Livewire::test(Show::class, ['article' => $article])
            ->assertSee(asset('storage/'.$article->image_path.$article->image_name));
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

        $article = Article::all()->first();
        $description = substr(strip_tags($article->content), 0, 100);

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
