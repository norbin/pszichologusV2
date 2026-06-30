<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Menus\MenuResource;
use App\Filament\Resources\Menus\Pages\CreateMenu;
use App\Filament\Resources\Menus\Pages\EditMenu;
use App\Filament\Resources\Menus\Pages\ListMenus;
use App\Models\Menu;
use App\Models\Role;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MenuResourceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()
            ->for(Role::factory()->admin())
            ->create();

        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_menu_resource_list_renders_records(): void
    {
        $menus = Menu::factory()->count(3)->create();

        Livewire::test(ListMenus::class)
            ->assertOk()
            ->assertCanSeeTableRecords($menus);
    }

    public function test_menu_resource_provides_related_font_awesome_icons(): void
    {
        $options = MenuResource::getIconOptions();

        $this->assertArrayHasKey('fa-home', $options);
        $this->assertArrayHasKey('fa-file', $options);
        $this->assertArrayHasKey('fa-newspaper', $options);
        $this->assertArrayHasKey('fa-calendar', $options);
        $this->assertArrayHasKey('fa-star', $options);
        $this->assertArrayHasKey('fa-user', $options);
        $this->assertArrayHasKey('fa-bars', $options);
        $this->assertArrayHasKey('fa-cog', $options);
    }

    public function test_menu_resource_creates_menu(): void
    {
        Livewire::test(CreateMenu::class)
            ->fillForm([
                'name' => 'Admin pages',
                'uri' => 'admin/pages',
                'icon' => 'fa-file',
                'order_id' => 10,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified()
            ->assertRedirect();

        $menu = Menu::query()->where('name', 'Admin pages')->firstOrFail();

        $this->assertSame('back_admin/pages', $menu->uri);
        $this->assertSame('fa-file', $menu->icon);
        $this->assertSame(10, $menu->order_id);
    }

    public function test_menu_resource_validates_required_fields(): void
    {
        Livewire::test(CreateMenu::class)
            ->fillForm([
                'name' => null,
                'uri' => null,
                'order_id' => -1,
            ])
            ->call('create')
            ->assertHasFormErrors([
                'name' => 'required',
                'uri' => 'required',
                'order_id' => 'min',
            ]);
    }

    public function test_menu_resource_updates_menu(): void
    {
        $menu = Menu::factory()->create([
            'name' => 'Original menu',
            'order_id' => 1,
        ]);

        Livewire::test(EditMenu::class, ['record' => $menu->getRouteKey()])
            ->fillForm([
                'name' => 'Updated menu',
                'uri' => 'contact',
                'icon' => null,
                'order_id' => 2,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $menu->refresh();

        $this->assertSame('Updated menu', $menu->name);
        $this->assertSame('contact', $menu->uri);
        $this->assertSame(2, $menu->order_id);
    }
}
