<?php

namespace Tests\Feature\Livewire\Home;

use App\Livewire\Home\Create;
use App\Models\Home;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CreateTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully(): void
    {
        Livewire::test(Create::class)
            ->assertStatus(200);
    }

    #[Test]
    public function it_can_create_home_content(): void
    {
        Livewire::test(Create::class)
            ->set('form.title', 'Home title')
            ->set('form.description', 'Home description')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('home'));

        $this->assertDatabaseCount('homes', 1);
        $this->assertDatabaseHas('homes', [
            'title' => 'Home title',
            'description' => 'Home description',
        ]);
    }

    #[Test]
    public function title_must_be_unique(): void
    {
        Home::factory()->create(['title' => 'Home title']);

        Livewire::test(Create::class)
            ->set('form.title', 'Home title')
            ->set('form.description', 'Home description')
            ->call('save')
            ->assertHasErrors(['form.title']);
    }
}
