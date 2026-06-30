<?php

namespace Tests\Feature\Middleware;

use App\Models\Article;
use App\Models\Event;
use App\Models\Page;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageAccessTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_visitor_can_see_published_page()
    {
        $page = Page::factory()->create(['published' => true]);

        $response = $this->get(route('pages.show', $page));

        $response->assertStatus(200);
    }

    #[Test]
    public function test_visitor_can_see_published_article()
    {
        $article = Article::factory()->create(['published' => true]);

        $response = $this->get(route('articles.show', $article));

        $response->assertStatus(200);
    }

    #[Test]
    public function test_visitor_can_see_published_event(): void
    {
        $event = Event::factory()->create(['published' => true]);

        $this->get(route('events.show', $event))
            ->assertOk();
    }

    #[Test]
    public function test_visitor_can_not_see_unpublished_event(): void
    {
        $event = Event::factory()->create(['published' => false]);

        $this->get(route('events.show', $event))
            ->assertForbidden();
    }

    #[Test]
    public function test_admin_can_see_not_published_page()
    {
        $page = Page::factory()->create(['published' => false]);

        $role = Role::factory()->admin()->create();

        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);

        $response = $this->get(route('pages.show', $page));

        $response->assertStatus(200);
    }

    #[Test]
    public function test_admin_can_see_not_published_article()
    {
        $article = Article::factory()->create(['published' => false]);

        $role = Role::factory()->admin()->create();

        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);

        $response = $this->get(route('articles.show', $article));

        $response->assertStatus(200);
    }

    #[Test]
    public function test_user_can_not_see_not_published_page()
    {
        $page = Page::factory()->create(['published' => false]);

        $role = Role::factory()->user()->create();

        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);

        $response = $this->get(route('pages.show', $page));

        $response->assertStatus(403);
    }

    #[Test]
    public function test_it_returns_404_if_model_is_not_found()
    {
        $response = $this->get('pages/show/'.'non-existing-page');

        $response->assertStatus(404);
    }
}
