<?php

namespace Tests\Feature\Livewire\Review;

use App\Livewire\Review\List\Row;
use App\Models\Image;
use App\Models\Review;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ListTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_list_successfully()
    {
        Livewire::test(\App\Livewire\Review\List\Index::class)
            ->assertStatus(200);
    }

    #[Test]
    public function test_can_delete_review()
    {
        $role = Role::factory()->user()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $review = Review::factory()->create(['user_id' => $user->id]);

        $image = Image::factory()->forImageable($review)->create();

        Storage::fake('local');
        $imagePath = 'reviews-images/'.uniqid().'.png';

        Livewire::test(Row::class, ['review' => $review])
            ->call('destroy')
            ->assertRedirect(route('reviews.list'))
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);

        $this->assertFalse(Storage::disk('local')->exists($imagePath));
    }
}
