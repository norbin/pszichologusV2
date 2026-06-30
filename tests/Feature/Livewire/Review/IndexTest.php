<?php

namespace Tests\Feature\Livewire\Review;

use App\Livewire\Review\Index;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_reviews_successfully(): void
    {
        $review = Review::factory()->create([
            'user_id' => User::factory(),
            'content' => 'Helpful consultation experience.',
            'is_anonymous' => true,
            'anonymous_name' => 'Client',
            'rating' => 5,
        ]);

        Livewire::test(Index::class)
            ->assertStatus(200)
            ->assertSee($review->content)
            ->assertSee('Client')
            ->assertSee(__('Add Review'));
    }

    #[Test]
    public function does_not_render_unpublished_reviews(): void
    {
        $publishedReview = Review::factory()->for(User::factory())->create([
            'content' => 'Published review content.',
            'published' => true,
        ]);
        $unpublishedReview = Review::factory()->for(User::factory())->create([
            'content' => 'Unpublished review content.',
            'published' => false,
        ]);

        Livewire::test(Index::class)
            ->assertSee($publishedReview->content)
            ->assertDontSee($unpublishedReview->content);
    }
}
