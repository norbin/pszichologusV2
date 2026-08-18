<?php

namespace Tests\Feature\Service;

use App\Models\Article;
use App\Models\Page;
use App\Models\Program;
use App\Service\SitemapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SitemapServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_generates_a_sitemap_for_public_pages_articles_and_programs(): void
    {
        Storage::fake('public');

        $page = Page::factory()->create(['published' => true]);
        $article = Article::factory()->create(['published' => true]);
        $program = Program::factory()->create(['published' => true]);

        $unpublishedPage = Page::factory()->create(['published' => false]);
        $unpublishedArticle = Article::factory()->create(['published' => false]);
        $unpublishedProgram = Program::factory()->create(['published' => false]);

        app(SitemapService::class)->generate();

        Storage::disk('public')->assertExists('sitemap.xml');

        $sitemap = Storage::disk('public')->get('sitemap.xml');

        $this->assertStringContainsString(route('home'), $sitemap);
        $this->assertStringContainsString(route('contact'), $sitemap);
        $this->assertStringContainsString(route('pages.show', $page), $sitemap);
        $this->assertStringContainsString(route('articles.show', $article), $sitemap);
        $this->assertStringContainsString(route('programs.show', $program), $sitemap);
        $this->assertStringNotContainsString(route('pages.show', $unpublishedPage), $sitemap);
        $this->assertStringNotContainsString(route('articles.show', $unpublishedArticle), $sitemap);
        $this->assertStringNotContainsString(route('programs.show', $unpublishedProgram), $sitemap);
    }
}
