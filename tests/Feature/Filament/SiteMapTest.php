<?php

namespace Tests\Feature\Filament;

use App\Models\Role;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SiteMapTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function admin_sidebar_contains_sitemap_links(): void
    {
        $adminRole = Role::create([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Sitemap')
            ->assertSee(asset('storage/sitemap.xml'), false);
    }
}
