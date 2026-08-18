<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Page;
use App\Models\Program;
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
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);

        Storage::fake('public');

        Page::factory()->count(2)->create(['published' => true]);
        Program::factory()->count(2)->create(['published' => true]);
        Article::factory()->count(2)->create(['published' => true]);

        $this->artisan('app:generate-sitemap')
            ->expectsOutput('Sitemap generated successfully!')
            ->assertSuccessful();

        Storage::disk('public')->assertExists('sitemap.xml');
    }
}
