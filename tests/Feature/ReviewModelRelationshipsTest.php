<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReviewModelRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function the_review_model_is_resolvable_and_belongs_to_a_user(): void
    {
        $user = User::factory()->create();
        $review = Review::factory()->for($user)->create();

        $this->assertInstanceOf(Review::class, $review);
        $this->assertTrue($review->user->is($user));
        $this->assertTrue($user->reviews->contains($review));
    }
}
