<?php

namespace Tests\Feature\Livewire\Home;

use App\Livewire\Home\List\Index;
use App\Livewire\Home\List\Row;
use App\Models\Home;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ListTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully(): void
    {
        Livewire::test(Index::class)
            ->assertStatus(200);
    }

    #[Test]
    public function it_can_see_home_content(): void
    {
        $home = Home::factory()->create([
            'url' => 'https://example.com/home-content',
        ]);

        Livewire::test(Index::class)
            ->assertSee($home->title)
            ->assertSee($home->url);
    }

    #[Test]
    public function it_can_delete_home_content(): void
    {
        $home = Home::factory()->create();

        Livewire::test(Row::class, ['home' => $home])
            ->call('destroy')
            ->assertRedirect(route('home.list'))
            ->assertHasNoErrors();

        $this->assertDatabaseCount('homes', 0);
    }

    #[Test]
    public function admin_can_open_home_admin_routes(): void
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $home = Home::factory()->create();

        $this->actingAs($user)
            ->get(route('home.list'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('home.create'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('home.update', $home))
            ->assertOk();
    }
}
