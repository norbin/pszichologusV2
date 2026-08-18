<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Menus\MenuResource;
use App\Filament\Resources\Menus\Pages\CreateMenu;
use App\Filament\Resources\Menus\Pages\EditMenu;
use App\Filament\Resources\Menus\Pages\ListMenus;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Role;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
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

        $this->admin = User::factory()->create();
        $role = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);
        $this->admin->assignRole($role->name);
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    // Suggested packages:
    //  linux-doc-6.12  debian-kernel-handbook
    public function test_menu_resource_list_renders_records(): void
    {
        $menus = Menu::factory()->count(3)->create();

        Livewire::test(ListMenus::class)
            ->assertOk()
            ->assertCanSeeTableRecords($menus);
    }

    public function test_menu_resource_provides_local_icon_component_options(): void
    {
        $this->assertSame([
            'arrow-down' => 'arrow-down',
            'bars3' => 'bars3',
            'bars4' => 'bars4',
            'book-open' => 'book-open',
            'check-circle' => 'check-circle',
            'computer-desktop' => 'computer-desktop',
            'document-chart-bar' => 'document-chart-bar',
            'edit' => 'edit',
            'envelope' => 'envelope',
            'landingpage' => 'landingpage',
            'link-arrow' => 'link-arrow',
            'moon' => 'moon',
            'newspaper' => 'newspaper',
            'phone' => 'phone',
            'review' => 'review',
            'spin' => 'spin',
            'sun' => 'sun',
            'trash' => 'trash',
            'users' => 'users',
            'wrench-screwdriver' => 'wrench-screwdriver',
            'x-circle' => 'x-circle',
            'x-mark' => 'x-mark',
        ], MenuResource::getIconOptions());
    }

    public function test_menu_resource_uri_field_suggests_web_routes(): void
    {
        Livewire::test(CreateMenu::class)
            ->assertFormFieldExists('uri', function (Select $field): bool {
                $options = $field->getOptions();

                return array_key_exists('reviews', $options)
                    && $options['reviews'] === 'reviews - reviews';
            });
    }

    public function test_menu_resource_creates_menu(): void
    {
        $page = Page::factory()->create(['title' => 'NotifyAdminAboutReview pages']);

        Livewire::test(CreateMenu::class)
            ->fillForm([
                'name' => 'NotifyAdminAboutReview pages',
                'uri' => 'page/'.$page->slug,
                'icon' => 'book-open',
                'order_id' => 10,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified()
            ->assertRedirect();

        $menu = Menu::query()->where('name', 'NotifyAdminAboutReview pages')->firstOrFail();

        $this->assertSame('page/'.$page->slug, $menu->uri);
        $this->assertSame('book-open', $menu->icon);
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
