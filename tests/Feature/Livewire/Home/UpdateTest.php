<?php

namespace Tests\Feature\Livewire\Home;

use App\Livewire\Home\Update;
use App\Models\Home;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully(): void
    {
        $home = Home::factory()->create();

        Livewire::test(Update::class, ['home' => $home])
            ->assertSet('form.title', $home->title)
            ->assertSet('form.description', $home->description)
            ->assertSet('form.url', $home->url)
            ->assertSet('form.image', $home->image)
            ->assertStatus(200);
    }

    #[Test]
    public function it_can_update_home_content(): void
    {
        $home = Home::factory()->create();

        Livewire::test(Update::class, ['home' => $home])
            ->set('form.title', 'Updated title')
            ->set('form.description', 'Updated description')
            ->set('form.url', 'https://example.com/updated-home')
            ->set('form.image', 'homes/updated-home.jpg')
            ->call('update')
            ->assertHasNoErrors()
            ->assertRedirect(route('home'));

        $this->assertDatabaseHas('homes', [
            'id' => $home->id,
            'title' => 'Updated title',
            'description' => 'Updated description',
            'url' => 'https://example.com/updated-home',
            'image' => 'homes/updated-home.jpg',
        ]);
    }

    #[Test]
    public function url_must_be_valid_when_present(): void
    {
        $home = Home::factory()->create();

        Livewire::test(Update::class, ['home' => $home])
            ->set('form.title', 'Updated title')
            ->set('form.description', 'Updated description')
            ->set('form.url', 'not-a-url')
            ->call('update')
            ->assertHasErrors(['form.url']);
    }

    #[Test]
    public function it_can_keep_its_own_title_when_updating(): void
    {
        $home = Home::factory()->create(['title' => 'Same title']);

        Livewire::test(Update::class, ['home' => $home])
            ->set('form.title', 'Same title')
            ->set('form.description', 'Updated description')
            ->call('update')
            ->assertHasNoErrors();
    }

    #[Test]
    public function title_must_be_unique_for_other_home_content(): void
    {
        Home::factory()->create(['title' => 'Existing title']);
        $home = Home::factory()->create(['title' => 'Different title']);

        Livewire::test(Update::class, ['home' => $home])
            ->set('form.title', 'Existing title')
            ->set('form.description', 'Updated description')
            ->call('update')
            ->assertHasErrors(['form.title']);
    }
}
