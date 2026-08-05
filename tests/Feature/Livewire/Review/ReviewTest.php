<?php

namespace Tests\Feature\Livewire\Review;

use App\Events\ReviewCreated;
use App\Jobs\Review\NotifyAdminAboutReview;
use App\Jobs\Review\NotifyUserAboutReview;
use App\Livewire\Review\Create;
use App\Livewire\Review\Index;
use App\Mail\Review\MailToAdmin;
use App\Mail\Review\MailToUser;
use App\Models\Review;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReviewTest extends TestCase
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

    #[Test]
    public function renders_the_rating_average_and_distribution_for_published_reviews(): void
    {
        foreach ([5, 5, 4, 1] as $rating) {
            Review::factory()->for(User::factory())->create([
                'rating' => $rating,
                'published' => true,
            ]);
        }

        Review::factory()->for(User::factory())->create([
            'rating' => 1,
            'published' => false,
        ]);

        Livewire::test(Index::class)
            ->assertViewHas('reviewCount', 4)
            ->assertViewHas('averageRating', 3.75)
            ->assertViewHas('ratingDistribution', function ($distribution): bool {
                return $distribution[5] === ['count' => 2, 'percentage' => 50]
                    && $distribution[4] === ['count' => 1, 'percentage' => 25]
                    && $distribution[3] === ['count' => 0, 'percentage' => 0]
                    && $distribution[2] === ['count' => 0, 'percentage' => 0]
                    && $distribution[1] === ['count' => 1, 'percentage' => 25];
            })
            ->assertSee('3,8')
            ->assertSee('50%');
    }

    #[Test]
    public function test_can_create_review_with_trix_html(): void
    {
        $role = Role::factory()->user()->create();
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);

        Livewire::test(Create::class)
            ->set('form.content', '<div><strong>Formatted review</strong></div>')
            ->call('store')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('reviews', [
            'content' => '<div><strong>Formatted review</strong></div>',
        ]);
    }

    #[Test]
    public function renders_trix_editor_for_review_content(): void
    {
        Livewire::test(Create::class)
            ->assertSeeHtml('wire:ignore')
            ->assertSeeHtml('<trix-editor')
            ->assertSeeHtml('input="review-content"');
    }

    #[Test]
    public function test_can_create_review()
    {
        $role = Role::factory()->user()->create();
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);

        Livewire::test(Create::class)
            ->set('form.is_anonymous', true)
            ->set('form.anonymous_name', 'Name')
            ->set('form.content', 'Ez a content')
            ->call('store')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('reviews', 1);
        $this->assertDatabaseHas('reviews', ['content' => 'Ez a content']);
        $reviews = Review::all();

        Livewire::test(Index::class, ['reviews' => $reviews])
            ->assertSee('Name')
            ->assertSee('Ez a content');
    }

    #[Test]
    public function test_can_create_image()
    {
        $role = Role::factory()->user()->create();
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);
        $image = UploadedFile::fake()->image('review.jpg', 640, 480);

        Livewire::test(Create::class)
            ->set('form.image', $image)
            ->set('form.content', 'Ez a content')
            ->call('store')
            ->assertHasNoErrors();

        $reviews = Review::all();

        Livewire::test(Index::class, ['reviews' => $reviews])
            ->assertSee($reviews->first()->images()->first()->url);
    }

    #[Test]
    public function test_review_creation_handles_mail_sending()
    {
        Mail::fake();

        $user = User::factory()->create();
        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);
        $user->assignRole($adminRole);

        $review = Review::factory()->create(['user_id' => $user->id]);

        $reviewEvent = new ReviewCreated($user, $review);
        $jobuser = new NotifyUserAboutReview($review);
        $jobuser->handle();

        $jobadmin = new NotifyAdminAboutReview($review);
        $jobadmin->handle();

        Mail::assertSent(MailToUser::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });

        Mail::assertSent(MailToAdmin::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }

    #[Test]
    public function it_defaults_the_anonymous_name_to_the_authenticated_users_name(): void
    {
        $user = User::factory()->create([
            'name' => 'Signed In User',
        ]);

        $this->actingAs($user);

        Livewire::test(Create::class)
            ->assertSet('form.anonymous_name', 'Signed In User');
    }
}
