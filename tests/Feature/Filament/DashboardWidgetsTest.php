<?php

namespace Tests\Feature\Filament;

use App\Filament\Widgets\AccountWidget;
use App\Filament\Widgets\ArticleStatsOverview;
use App\Filament\Widgets\PageWidget;
use App\Filament\Widgets\ProgramCountsChart;
use App\Filament\Widgets\ReviewStatsOverview;
use App\Models\Article;
use App\Models\Page;
use App\Models\Program;
use App\Models\Review;
use App\Models\Role;
use App\Models\Subscription;
use App\Models\User;
use Database\Seeders\ShieldSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DashboardWidgetsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ShieldSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->assignRole(Role::query()->where('name', 'admin')->firstOrFail());

        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    #[Test]
    public function admin_dashboard_renders_all_registered_widgets_in_hungarian(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-07-11 12:00:00'));

        try {
            Article::factory()->count(2)->create(['published' => true]);
            Article::factory()->create(['published' => false]);

            Program::factory()->create([
                'date' => now()->subDay(),
                'published' => true,
            ]);
            Program::factory()->create([
                'date' => now()->addDay(),
                'published' => true,
            ]);
            Program::factory()->create([
                'date' => now()->addDays(2),
                'published' => false,
            ]);

            Review::factory()->for(User::factory())->count(2)->create(['published' => true]);
            Review::factory()->for(User::factory())->create(['published' => false]);

            $this->get('/admin')
                ->assertOk()
                ->assertSee($this->admin->name)
                ->assertSee('Összes cikk')
                ->assertSee('Minden cikk')
                ->assertSee('Közzétett cikkek')
                ->assertSee('Vázlatok')
                ->assertSee('Programok')
                ->assertSee('Subscribers')
                ->assertSee('Összes vélemény')
                ->assertSee('Minden vélemény')
                ->assertSee('Közzétett vélemények')
                ->assertSee('Nem közzétett vélemények')
                ->assertDontSee('Unpublished reviews');
        } finally {
            Carbon::setTestNow();
        }
    }

    #[Test]
    public function page_widget_renders_translated_page_statistics(): void
    {
        Page::factory()->count(2)->create(['published' => true]);
        Page::factory()->create(['published' => false]);

        Livewire::test(PageWidget::class)
            ->assertSee('Összes oldal')
            ->assertSee('Minden oldal')
            ->assertSee('Közzétett oldalak')
            ->assertSee('Vázlatok');
    }

    #[Test]
    public function account_widget_renders_the_authenticated_administrator(): void
    {
        Livewire::test(AccountWidget::class)
            ->assertSee($this->admin->name);
    }

    #[Test]
    public function admin_panel_registers_every_dashboard_widget(): void
    {
        $this->assertEqualsCanonicalizing([
            AccountWidget::class,
            ArticleStatsOverview::class,
            ReviewStatsOverview::class,
            PageWidget::class,
            ProgramCountsChart::class,
        ], array_values(Filament::getWidgets()));
    }

    #[Test]
    public function program_count_chart_shows_published_program_labels_and_subscriber_counts(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-07-11 12:00:00'));

        try {
            $publishedEvent = Program::factory()->create([
                'title' => 'Supercalifragilistic program',
                'description' => 'Published program description',
                'location' => 'Published location',
                'date' => now()->addDay(),
                'published' => true,
            ]);
            $unpublishedEvent = Program::factory()->create([
                'title' => 'Unpublished program',
                'date' => now()->addDays(2),
                'published' => false,
            ]);

            Subscription::factory()
                ->count(2)
                ->sequence(
                    ['user_id' => User::factory()->create()->id],
                    ['user_id' => User::factory()->create()->id],
                )
                ->forProgram($publishedEvent)
                ->create();

            Subscription::factory()
                ->forProgram($unpublishedEvent)
                ->forUser(User::factory()->create())
                ->create();

            $data = (new class extends ProgramCountsChart
            {
                public function chartData(): array
                {
                    return $this->getData();
                }
            })->chartData();

            $this->assertSame(['Supercalif 2026. 07. 12.'], $data['labels']);
            $this->assertSame([2], $data['datasets'][0]['data']);
            $this->assertSame('Subscribers', $data['datasets'][0]['label']);
        } finally {
            Carbon::setTestNow();
        }
    }
}
