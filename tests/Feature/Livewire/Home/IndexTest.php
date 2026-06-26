<?php

namespace Tests\Feature\Livewire\Home;

use App\Livewire\Home\Index;
use App\Models\Article;
use App\Models\Event;
use App\Models\Home;
use App\Models\Page;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully(): void
    {
        Livewire::test(Index::class)
            ->assertStatus(200);
    }

    #[Test]
    public function it_shows_home_content(): void
    {
        $home = Home::factory()->create([
            'title' => 'Landing headline',
            'description' => 'Landing description',
            'url' => 'https://example.com/landing',
            'image' => 'https://example.com/landing.jpg',
        ]);

        Livewire::test(Index::class)
            ->assertViewHas('homes', fn ($homes) => $homes->contains($home))
            ->assertSee('Landing headline')
            ->assertSee('Landing description')
            ->assertSee('https://example.com/landing')
            ->assertSee('https://example.com/landing.jpg')
            ->assertSee('Események')
            ->assertSee('Kapcsolat')
            ->assertSee('Üzenet küldése');
    }

    #[Test]
    public function home_route_uses_the_new_landing_page_sections(): void
    {
        Home::factory()->create([
            'title' => 'Route headline',
            'description' => 'Route description',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Route headline')
            ->assertSee('pszichológiai tanácsadás')
            ->assertSee('Események')
            ->assertSee('Levélküldés');
    }

    #[Test]
    public function it_shows_upcoming_events_on_the_landing_page(): void
    {
        $pastEvent = Event::factory()->create([
            'title' => 'Past event',
            'date' => now()->subDay(),
        ]);
        $upcomingEvent = Event::factory()->create([
            'title' => 'Upcoming event',
            'location' => 'Budapest',
            'date' => now()->addDay(),
        ]);

        Livewire::test(Index::class)
            ->assertViewHas('events', fn ($events) => $events->contains($upcomingEvent) && ! $events->contains($pastEvent))
            ->assertSee('Upcoming event')
            ->assertSee('Budapest')
            ->assertDontSee('Past event');
    }

    #[Test]
    public function it_shows_articles_on_the_landing_page(): void
    {
        $article = Article::factory()->create([
            'title' => 'Article headline',
            'content' => 'Article summary for the landing page section.',
        ]);

        Livewire::test(Index::class)
            ->assertViewHas('articles', fn ($articles) => $articles->contains($article))
            ->assertSee('Article headline')
            ->assertSee('Article summary for the landing page section')
            ->assertSee(__('Tovább olvasom'))
            ->assertSee(route('articles'))
            ->assertSee(__('Összes cikk'));
    }

    #[Test]
    public function it_shows_a_published_page_section_on_the_landing_page(): void
    {
        $page = Page::factory()->create([
            'title' => 'Featured page headline',
            'content' => 'Featured page content for the landing page section.',
            'published' => true,
        ]);

        Livewire::test(Index::class)
            ->assertViewHas('pages', fn ($pages) => $pages->contains($page))
            ->assertSee('Featured page headline')
            ->assertSee('Featured page content for the landing page section')
            ->assertSee(route('pages.show', ['page' => $page]));
    }

    #[Test]
    public function it_shows_reviews_on_the_landing_page(): void
    {
        $review = Review::factory()->create([
            'user_id' => User::factory(),
            'content' => 'Thoughtful review content for the landing page.',
            'is_anonymous' => true,
            'anonymous_name' => 'Review client',
            'rating' => 5,
        ]);

        Livewire::test(Index::class)
            ->assertViewHas('reviews', fn ($reviews) => $reviews->contains($review))
            ->assertSee('A közös munka visszhangjai')
            ->assertSee('Thoughtful review content for the landing page')
            ->assertSee('Review client')
            ->assertSee(route('reviews'))
            ->assertDontSee('A figyelemben közös tér nyílik');
    }
}
