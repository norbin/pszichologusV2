<?php

namespace Tests\Feature\Service;

use App\Models\Page;
use App\Models\Program;
use App\Models\Seo;
use App\Service\SeoService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SeoServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[Test]
    public function test_it_returns_stored_seo_data_for_a_page(): void
    {
        $page = Page::factory()->create(['title' => 'About Me']);
        $seo = Seo::factory()->forSeoable($page)->create([
            'description' => '<p> SEO&nbsp; description </p>',
            'keywords' => 'anxiety, wellbeing',
            'author' => 'Jane Doe',
            'robots' => 'noindex',
            'image' => 'https://example.com/seo-image.jpg',
        ]);

        $data = app(SeoService::class)->getSeoData($page);

        $this->assertSame([
            'description' => 'SEO description',
            'keywords' => $seo->keywords,
            'author' => $seo->author,
            'robots' => $seo->robots,
            'image' => $seo->image,
            'canonical' => route('pages.show', $page),
            'og' => [
                'title' => $page->title,
                'description' => 'SEO description',
                'url' => route('pages.show', $page),
                'image' => $seo->image,
                'type' => 'website',
                'site_name' => config('app.name'),
                'locale' => config('app.locale'),
            ],
        ], $data->all());
    }

    #[Test]
    public function test_it_returns_model_and_configured_fallback_seo_data_for_a_program_without_stored_seo(): void
    {
        $program = Program::factory()->create([
            'title' => 'Mindfulness Workshop',
            'description' => '<p> Program&nbsp; description </p>',
        ]);

        $data = app(SeoService::class)->getSeoData($program);

        $this->assertSame([
            'description' => 'Program description',
            'keywords' => config('seo.keywords'),
            'author' => config('seo.author'),
            'robots' => config('seo.robots'),
            'image' => null,
            'canonical' => route('programs.show', $program),
            'og' => [
                'title' => $program->title,
                'description' => 'Program description',
                'url' => route('programs.show', $program),
                'image' => null,
                'type' => 'website',
                'site_name' => config('app.name'),
                'locale' => config('app.locale'),
            ],
        ], $data->all());
    }
}
