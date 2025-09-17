<?php

namespace Tests\Feature\Livewire\Menus;

use App\Livewire\Menus\ListIndex;
use App\Livewire\Menus\Row;
use App\Models\Menu;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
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

        $menus = Menu::factory()->count(3)->make();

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

        Livewire::test(Row::class, ['menu' => $menu, 'order_ids' => [$menu->id => 999]])
            ->call('delete')
            ->assertHasNoErrors()
            ->assertRedirect(route('menus'));

        $this->assertDatabaseMissing('menus', $menu->toArray());
    }

    #[Test]
    public function test_menus_are_cached_after_fetching()
    {
        $menus = Menu::factory()->count(1)->make();

        Cache::spy();

        Menu::refreshMenuCache();

        Cache::shouldHaveReceived('forever')
            ->once();

        Cache::assertPut('menus', Menu::orderBy('order_id')->get(), \Mockery::any());

    }

    public function test_menu_cache_is_refreshed()
    {
        // Create some menus
        $menus = Menu::factory()->count(3)->create();

        // Trigger a cache refresh by saving a menu
        $newMenu = Menu::factory()->create(['order_id' => 4]);

        // Assert the cache contains all menus in the correct order
        $cachedMenus = Cache::get('menus');
        $this->assertCount(4, $cachedMenus);
        $this->assertEquals(
            Menu::orderBy('order_id')->pluck('id')->all(),
            $cachedMenus->pluck('id')->all()
        );
    }
}
