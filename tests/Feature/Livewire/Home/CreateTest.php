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
            ->set('form.url', 'https://example.com/home')
            ->set('form.image', 'https://example.com/home.jpg')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('home'));

        $this->assertDatabaseCount('homes', 1);
        $this->assertDatabaseHas('homes', [
            'title' => 'Home title',
            'description' => 'Home description',
            'url' => 'https://example.com/home',
            'image' => 'https://example.com/home.jpg',
        ]);
    }

    #[Test]
    public function url_must_be_valid_when_present(): void
    {
        Livewire::test(Create::class)
            ->set('form.title', 'Home title')
            ->set('form.description', 'Home description')
            ->set('form.url', 'not-a-url')
            ->call('save')
            ->assertHasErrors(['form.url']);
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
