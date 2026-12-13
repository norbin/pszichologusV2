<?php

namespace Tests\Feature\Livewire\Home;

use App\Events\ContactMessages;
use App\Livewire\Home\Index;
use App\Livewire\Home\ThemeSwitcher;
use App\Models\Article;
use App\Models\Home;
use App\Models\Image;
use App\Models\Page;
use App\Models\Program;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app()->setLocale('en');
    }

    #[Test]
    public function renders_successfully(): void
    {
        Livewire::test(Index::class)
            ->assertStatus(200);
    }

    #[Test]
    public function contact_invitation_links_to_the_contact_page(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['href="'.route('contact').'" class="underline', 'Send a message or arrange an appointment'], false);
    }

    #[Test]
    public function visitor_layout_includes_google_analytics_when_configured(): void
    {
        config()->set('services.google_analytics.measurement_id', 'G-P7R3SW97HJ');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('https://www.googletagmanager.com/gtag/js?id=G-P7R3SW97HJ', false)
            ->assertSee("gtag('config', 'G-P7R3SW97HJ')", false);
    }

    #[Test]
    public function visitor_layout_omits_google_analytics_when_not_configured(): void
    {
        config()->set('services.google_analytics.measurement_id', null);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('googletagmanager.com/gtag/js', false)
            ->assertDontSee('window.dataLayer', false);
    }

    #[Test]
    public function it_submits_the_contact_form(): void
    {
        Event::fake();

        Livewire::test(Index::class)
            ->set('form.name', 'John Doe')
            ->set('form.email', 'john@doe.com')
            ->set('form.message', 'Homepage message')
            ->call('save')
            ->assertRedirect(route('home'));

        $this->assertDatabaseHas('contacts', [
            'name' => 'John Doe',
            'email' => 'john@doe.com',
            'message' => 'Homepage message',
        ]);

        Event::assertDispatched(ContactMessages::class);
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
            ->assertSee('Programs')
            ->assertSee('Send');
    }

    #[Test]
    public function it_excludes_unpublished_home_sections(): void
    {
        $draft = Home::factory()->create(['title' => 'Draft home section', 'published' => false]);
        $published = Home::factory()->create(['title' => 'Published home section', 'published' => true]);

        Livewire::test(Index::class)
            ->assertViewHas('homes', fn ($homes) => $homes->contains($published) && ! $homes->contains($draft))
            ->assertSee('Published home section')
            ->assertDontSee('Draft home section');
    }

    #[Test]
    public function it_uses_the_related_home_image_before_the_legacy_image_column(): void
    {
        Storage::fake(Image::DISK);
        $home = Home::factory()->create([
            'title' => 'Related image section',
            'image' => 'https://example.com/legacy.jpg',
        ]);
        $image = Image::factory()->forImageable($home)->create();

        Livewire::test(Index::class)
            ->assertSee($image->url)
            ->assertDontSee('https://example.com/legacy.jpg');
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
            ->assertSee('psychological advice')
            ->assertSee('Programs')
            ->assertSee('Send')
            ->assertSeeLivewire(ThemeSwitcher::class)
            ->assertSeeHtml('data-testid="desktop-navigation-theme-switcher"')
            ->assertSeeHtml('data-testid="mobile-navigation-theme-switcher"')
            ->assertDontSee("url('storage/", false)
            ->assertSeeText('Light')
            ->assertSeeText('Dark')
            ->assertSeeText('System');
    }

    #[Test]
    public function theme_switcher_renders_visible_options(): void
    {
        Livewire::test(ThemeSwitcher::class)
            ->assertSeeText('Light')
            ->assertSeeText('Dark')
            ->assertSeeText('System');
    }

    #[Test]
    public function guest_navigation_shows_auth_links_next_to_the_theme_switcher(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSeeHtml('data-testid="desktop-navigation-theme-switcher"')
            ->assertSeeText(__('Login'))
            ->assertSeeText(__('Register'));
    }

    #[Test]
    public function authenticated_navigation_shows_theme_switcher_between_profile_and_logout(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder([
                __('Profile'),
                'data-testid="desktop-navigation-theme-switcher"',
                __('Log Out'),
            ], false);
    }

    #[Test]
    public function it_shows_all_past_and_upcoming_events_on_the_landing_page(): void
    {
        $pastPrograms = Program::factory()->count(2)->sequence(
            [
                'title' => 'Most recent past program',
                'date' => now()->subDay(),
            ],
            [
                'title' => 'Older past program',
                'date' => now()->subDays(2),
            ],
        )->create();
        $upcomingPrograms = Program::factory()->count(4)->sequence(
            [
                'title' => 'First upcoming program',
                'location' => 'Budapest',
                'date' => now()->addDay(),
            ],
            [
                'title' => 'Second upcoming program',
                'date' => now()->addDays(2),
            ],
            [
                'title' => 'Third upcoming program',
                'date' => now()->addDays(3),
            ],
            [
                'title' => 'Fourth upcoming program',
                'date' => now()->addDays(4),
            ],
        )->create();

        Livewire::test(Index::class)
            ->assertViewHas('pastEvents', fn ($programs) => $programs->count() === 2
                && $programs->contains($pastPrograms->first())
                && $programs->contains($pastPrograms->last()))
            ->assertViewHas('futureEvents', fn ($programs) => $programs->count() === 4
                && $programs->contains($upcomingPrograms->first())
                && $programs->contains($upcomingPrograms->last()))
            ->assertSee('Most recent past program')
            ->assertSee('Older past program')
            ->assertSee('First upcoming program')
            ->assertSee('Fourth upcoming program')
            ->assertSee('Budapest');
    }

    #[Test]
    public function it_excludes_unpublished_programs_and_their_links(): void
    {
        $published = Program::factory()->create(['title' => 'Published event', 'published' => true, 'date' => now()->addDay()]);
        $pastDraft = Program::factory()->create(['title' => 'Past draft event', 'published' => false, 'date' => now()->subDay()]);
        $futureDraft = Program::factory()->create(['title' => 'Future draft event', 'published' => false, 'date' => now()->addDay()]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertSee(route('programs.show', $published))
            ->assertDontSee($pastDraft->title)
            ->assertDontSee(route('programs.show', $pastDraft))
            ->assertDontSee($futureDraft->title)
            ->assertDontSee(route('programs.show', $futureDraft));
    }

    #[Test]
    public function it_shows_articles_on_the_landing_page(): void
    {
        $article = Article::factory()->create([
            'title' => 'Article headline',
            'content' => 'Article summary for the landing page section.',
            'published' => true,
        ]);

        Livewire::test(Index::class)
            ->assertViewHas('articles', fn ($articles) => $articles->contains($article))
            ->assertSee('Article headline')
            ->assertSee('Article summary for the landing page section')
            ->assertSee(__('Next'))
            ->assertSee(route('articles'))
            ->assertSee(__('Total articles'));
    }

    #[Test]
    public function it_alternates_article_content_and_images_on_desktop(): void
    {
        Storage::fake(Image::DISK);

        $firstArticle = Article::factory()->create(['published' => true]);
        $secondArticle = Article::factory()->create(['published' => true]);
        Image::factory()->forImageable($firstArticle)->create();
        Image::factory()->forImageable($secondArticle)->create();

        Livewire::test(Index::class)
            ->assertSeeHtml('class="border-r-4 border-[#00aaba] bg-white p-8 shadow-sm dark:bg-gray-950"')
            ->assertSeeHtml('class="border-r-4 border-[#00aaba] bg-white p-8 shadow-sm dark:bg-gray-950 md:order-2"')
            ->assertSeeHtml('class="block overflow-hidden shadow-sm md:order-1"');
    }

    #[Test]
    public function it_excludes_unpublished_articles_and_pages_from_the_landing_page(): void
    {
        $publishedArticle = Article::factory()->create([
            'title' => 'Published landing page article',
            'published' => true,
        ]);
        $unpublishedArticle = Article::factory()->create([
            'title' => 'Unpublished landing page article',
            'published' => false,
        ]);
        $publishedPage = Page::factory()->create([
            'title' => 'Published landing page section',
            'published' => true,
        ]);
        $unpublishedPage = Page::factory()->create([
            'title' => 'Unpublished landing page section',
            'published' => false,
        ]);

        Livewire::test(Index::class)
            ->assertViewHas('articles', fn ($articles) => $articles->contains($publishedArticle))
            ->assertViewHas('articles', fn ($articles) => ! $articles->contains($unpublishedArticle))
            ->assertViewHas('pages', fn ($pages) => $pages->contains($publishedPage))
            ->assertViewHas('pages', fn ($pages) => ! $pages->contains($unpublishedPage))
            ->assertSee('Published landing page article')
            ->assertDontSee('Unpublished landing page article')
            ->assertSee('Published landing page section')
            ->assertDontSee('Unpublished landing page section');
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
    public function it_alternates_landing_page_section_content_and_images_on_desktop(): void
    {
        Storage::fake(Image::DISK);

        $firstPage = Page::factory()->create(['published' => true]);
        $secondPage = Page::factory()->create(['published' => true]);
        Image::factory()->forImageable($firstPage)->create();
        Image::factory()->forImageable($secondPage)->create();

        Livewire::test(Index::class)
            ->assertSeeHtml('class="space-y-6"')
            ->assertSeeHtml('class="space-y-6 md:order-2"')
            ->assertSeeHtml('class="w-full object-cover shadow-sm md:order-1"');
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
            ->assertSee('Echo of common works')
            ->assertSee('Thoughtful review content for the landing page')
            ->assertSee('Review client')
            ->assertSee(route('reviews'))
            ->assertDontSee('A shared space opens through attention');
    }
}
