<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Performance;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PerformanceTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully()
    {
        Livewire::test(Performance::class)
            ->assertStatus(200);
    }

    #[Test]
    public function test_not_render_for_anonymous_user()
    {
        $this->withMiddleware();

        $response = $this->get(route('settings.performance'));

        $response->assertStatus(403);
    }

    #[Test]
    public function test_renders_for_admin()
    {

        $role = Role::factory()->admin()->create();

        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user);

        $response = $this->get(route('settings.performance'));

        $response->assertStatus(200);
    }
}
