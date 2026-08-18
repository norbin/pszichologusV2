<?php

namespace Tests\Feature\Service;

use App\Models\Article;
use App\Models\Page;
use App\Models\Program;
use App\Service\MenuService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_options_returns_model_name_prefixed_uris_with_labels(): void
    {
        $page = Page::factory()->create(['title' => 'About Me']);
        $article = Article::factory()->create(['title' => 'First Article']);
        $program = Program::factory()->create(['title' => 'Summer Workshop']);

        $options = app(MenuService::class)->options();

        $this->assertArrayHasKey('page/'.$page->slug, $options);
        $this->assertArrayHasKey('article/'.$article->slug, $options);
        $this->assertArrayHasKey('program/'.$program->slug, $options);

        $this->assertArrayNotHasKey('pages/'.$page->slug, $options);
        $this->assertArrayNotHasKey('articles/'.$article->slug, $options);
        $this->assertArrayNotHasKey('programs/'.$program->slug, $options);

        $this->assertSame("{$page->title} - page/{$page->slug}", $options['page/'.$page->slug]);
        $this->assertSame("{$article->title} - article/{$article->slug}", $options['article/'.$article->slug]);
        $this->assertSame("{$program->title} - program/{$program->slug}", $options['program/'.$program->slug]);
    }

    public function test_options_includes_named_web_routes(): void
    {
        $options = app(MenuService::class)->options();

        $this->assertArrayHasKey('reviews', $options);
        $this->assertSame('reviews - reviews', $options['reviews']);
    }
}
