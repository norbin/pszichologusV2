<?php

namespace Tests\Feature\Livewire\Menus;

use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_renders_navigation_menus_with_their_urls_active_state_and_icons(): void
    {
        $menu = Menu::factory()->create([
            'name' => 'Contact us',
            'uri' => 'contact',
            'icon' => 'envelope',
            'order_id' => 1,
        ]);
        $secondaryMenu = Menu::factory()->create([
            'name' => 'Reviews',
            'uri' => 'reviews',
            'icon' => null,
            'order_id' => 2,
        ]);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSeeInOrder([$menu->name, $secondaryMenu->name])
            ->assertSeeHtml('href="'.url($menu->uri).'"')
            ->assertSeeHtml('href="'.url($secondaryMenu->uri).'"')
            ->assertSeeHtml('M21.75 6.75v10.5')
            ->assertSeeHtml('border-indigo-400');
    }
}
