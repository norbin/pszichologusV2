<?php

namespace Tests\Feature\Livewire\Menus;

use App\Livewire\Menus\ListIndex;
use App\Livewire\Menus\Row;
use App\Models\Menu;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class MenuTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_forbidden_for_user()
    {
        $role = Role::factory()->user()->create();

        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user);

        $response = $this->get(route('menus'));

        $response->assertStatus(403);
    }

    #[Test]
    public function test_renders_for_admin()
    {
        $role = Role::factory()->admin()->create();

        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user);

        $response = $this->get(route('menus'));

        $response->assertStatus(200);
    }

    #[Test]
    public function test_user_can_create_menu()
    {
        Livewire::test(ListIndex::class)
            ->set('form.uri', '/')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('form.uri');

        $this->assertDatabaseHas('menus', ['uri' => '/']);
    }

    #[Test]
    public function test_user_can_update_menu()
    {
        $menu = Menu::factory()->create(['order_id' => 1]);

        Livewire::test(Row::class, ['menu' => $menu])
            ->set('form.order_id', 10)
            ->set('form.name', 'Name')
            ->call('updateOrder')
            ->assertHasNoErrors()
            ->assertRedirect(route('menus'));

        $this->assertDatabaseHas('menus', ['id' => $menu->id, 'order_id' => 10, 'name' => 'Name']);
    }

    #[Test]
    public function test_menu_appears_in_navigation_menu()
    {
        $admin = Role::factory()->admin()->create();

        $user = User::factory()->create(['role_id' => $admin->id]);

        $this->actingAs($user);

        $menus = Menu::factory()->count(3)->create();

        $response = $this->get(route('menus'));

        foreach ($menus as $menu) {
            $response->assertSee($menu->name);
            $response->assertSee($menu->uri);
        }
    }

    #[Test]
    public function test_user_can_delete_menu()
    {
        $admin = Role::factory()->admin()->create();

        $user = User::factory()->create(['role_id' => $admin->id]);

        $this->actingAs($user);

        $menu = Menu::factory()->create(['order_id' => 999]);

        Livewire::test(Row::class, ['menu' => $menu])
            ->call('delete')
            ->assertHasNoErrors()
            ->assertRedirect(route('menus'));

        $this->assertDatabaseMissing('menus', $menu->toArray());
    }

    #[Test]
    public function test_navigation_menu_reads_menus_from_database()
    {
        $admin = Role::factory()->admin()->create();

        $user = User::factory()->create(['role_id' => $admin->id]);

        $this->actingAs($user);

        $menus = Menu::factory()->count(3)->create();

        $response = $this->get(route('dashboard'));

        $menus->each(function (Menu $menu) use ($response): void {
            $response->assertSee($menu->name);
            $response->assertSee($menu->uri);
        });
    }

    #[Test]
    public function admin_menu_routes_use_back_admin_prefix(): void
    {
        $admin = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $admin->id]);

        $this->actingAs($user);

        $this->assertSame('/back_admin/menus', route('menus', absolute: false));
        $this->assertStringContainsString('Disallow: /back_admin/', file_get_contents(public_path('robots.txt')));
        $this->assertStringNotContainsString('Disallow: /admin/', file_get_contents(public_path('robots.txt')));

        $menuId = DB::table('menus')->insertGetId([
            'name' => 'Legacy admin menu',
            'uri' => 'admin/menus',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertSame('back_admin/menus', Menu::findOrFail($menuId)->uri);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('/back_admin/menus')
            ->assertDontSee('/admin/menus');
    }
}
