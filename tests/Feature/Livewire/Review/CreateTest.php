<?php

namespace Tests\Feature\Livewire\Review;

use App\Events\ReviewCreated;
use App\Jobs\Review\Admin;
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

class CreateTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function renders_successfully()
    {
        $role = Role::factory()->user()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $review = Review::factory()->create(['user_id' => $user->id]);

        $response = $this->get(route('reviews'));

        $response->assertStatus(200);
        $response->assertSee($review->content);
    }

    #[Test]
    public function test_can_create_review()
    {
        $role = Role::factory()->user()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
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
        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);
        $image = UploadedFile::fake()->image(storage_path('app/public/reviews-images'), 640, 480);

        Livewire::test(Create::class)
            ->set('form.image', $image)
            ->set('form.content', 'Ez a content')
            ->call('store')
            ->assertHasNoErrors();

        $reviews = Review::all();

        Livewire::test(Index::class, ['reviews' => $reviews])
            ->assertSee(asset('storage/'.$reviews->first()->image_path.$reviews->first()->image_name));
    }

    #[Test]
    public function test_review_creation_handles_mail_sending()
    {
        Mail::fake();

        $role = Role::factory()->admin()->create();
        $user = User::factory()->create(['role_id' => $role->id]);
        $review = Review::factory()->create(['user_id' => $user->id]);

        // Manually create an Subscription job instance
        $reviewEvent = new ReviewCreated($user);
        $jobuser = new \App\Jobs\Review\User($reviewEvent);
        $jobuser->handle();

        Mail::assertSent(MailToUser::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });

        $jobadmin = new Admin($reviewEvent);
        $jobadmin->handle();

        Mail::assertSent(MailToAdmin::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }
}
