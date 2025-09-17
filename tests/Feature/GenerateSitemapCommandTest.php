<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Event;
use App\Models\Page;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GenerateSitemapCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_generate_sitemap_command(): void
    {
        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);

        Storage::fake('public');

        Page::factory()->count(2)->create();
        Event::factory()->count(2)->create();
        Article::factory()->count(2)->create();

        $this->artisan('app:generate-sitemap')->assertExitCode(0);

        Storage::disk('public')->assertExists('sitemap.xml');

    }
}
