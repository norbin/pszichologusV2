<?php

namespace Tests\Feature\Livewire\Home;

use App\Livewire\Home\Index;
use App\Models\Home;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully(): void
    {
        Livewire::test(Index::class)
            ->assertStatus(200);
    }

    #[Test]
    public function it_shows_home_content(): void
    {
        $home = Home::factory()->create([
            'title' => 'Landing headline',
            'description' => 'Landing description',
        ]);

        Livewire::test(Index::class)
            ->assertViewHas('homes', fn ($homes) => $homes->contains($home))
            ->assertSee('Landing headline')
            ->assertSee('Landing description');
    }
}
