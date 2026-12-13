<?php

namespace Tests\Feature\Service;

use App\Models\Article;
use App\Models\Page;
use App\Models\Program;
use App\Service\SitemapService;
use DOMDocument;
use DOMXPath;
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
        $this->assertStringContainsString(route('articles'), $sitemap);
        $this->assertStringContainsString(route('programs.index'), $sitemap);
        $this->assertStringContainsString(route('reviews'), $sitemap);
        $this->assertStringContainsString(route('terms-and-conditions'), $sitemap);
        $this->assertStringContainsString(route('pages.show', $page), $sitemap);
        $this->assertStringContainsString(route('articles.show', $article), $sitemap);
        $this->assertStringContainsString(route('programs.show', $program), $sitemap);
        $this->assertStringNotContainsString(route('pages.show', $unpublishedPage), $sitemap);
        $this->assertStringNotContainsString(route('articles.show', $unpublishedArticle), $sitemap);
        $this->assertStringNotContainsString(route('programs.show', $unpublishedProgram), $sitemap);

        $document = new DOMDocument;
        $this->assertTrue($document->loadXML($sitemap));
        $this->assertSame('urlset', $document->documentElement->localName);
        $this->assertSame('http://www.sitemaps.org/schemas/sitemap/0.9', $document->documentElement->namespaceURI);

        $xpath = new DOMXPath($document);
        $xpath->registerNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $this->assertSame(9, $xpath->query('/s:urlset/s:url/s:loc')->count());
    }

    public function test_it_omits_future_modification_dates_without_changing_records(): void
    {
        Storage::fake('public');
        $this->travelTo(now()->startOfSecond());
        $page = Page::factory()->create(['published' => true, 'updated_at' => now()->addDay()]);

        app(SitemapService::class)->generate();

        $document = new DOMDocument;
        $this->assertTrue($document->loadXML(Storage::disk('public')->get('sitemap.xml')));
        $xpath = new DOMXPath($document);
        $xpath->registerNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $entry = $xpath->query('/s:urlset/s:url[s:loc="'.route('pages.show', $page).'"]')->item(0);

        $this->assertNotNull($entry);
        $this->assertSame(0, $xpath->query('s:lastmod', $entry)->count());
        $this->assertTrue($page->refresh()->updated_at->isFuture());
    }
}
