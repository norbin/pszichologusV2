<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Reviews\Pages\CreateReview;
use App\Filament\Resources\Reviews\Pages\EditReview;
use App\Filament\Resources\Reviews\Pages\ListReviews;
use App\Filament\Resources\Reviews\RelationManagers\ImagesRelationManager;
use App\Filament\Resources\Reviews\ReviewResource;
use App\Models\Image;
use App\Models\Review;
use App\Models\Role;
use App\Models\User;
use Filament\Actions\CreateAction as FilamentCreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ReviewResourceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@example.com',
        ]);

        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $this->admin->assignRole($adminRole);
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_review_resource_list_renders_records(): void
    {
        $reviews = Review::factory()->for($this->admin)->count(3)->create();

        Livewire::test(ListReviews::class)
            ->assertOk()
            ->assertCanSeeTableRecords($reviews);
    }

    public function test_review_table_can_publish_and_unpublish_review(): void
    {
        $review = Review::factory()->for($this->admin)->create(['published' => false]);

        Livewire::test(ListReviews::class)
            ->assertActionExists(TestAction::make(EditAction::class)->table($review))
            ->assertActionExists(TestAction::make(DeleteAction::class)->table($review))
            ->assertActionVisible(TestAction::make('publish')->table($review))
            ->assertActionHidden(TestAction::make('unpublish')->table($review))
            ->callAction(TestAction::make('publish')->table($review));

        $this->assertTrue($review->refresh()->published);

        Livewire::test(ListReviews::class)
            ->assertActionHidden(TestAction::make('publish')->table($review))
            ->assertActionVisible(TestAction::make('unpublish')->table($review))
            ->callAction(TestAction::make('unpublish')->table($review));

        $this->assertFalse($review->refresh()->published);
    }

    public function test_review_resource_creates_anonymous_review_with_image(): void
    {
        Storage::fake(Image::DISK);
        $upload = UploadedFile::fake()->image('review.png');

        Livewire::test(CreateReview::class)
            ->fillForm([
                'user_id' => $this->admin->id,
                'content' => '<p>A review managed through Filament.</p>',
                'rating' => 5,
                'is_anonymous' => true,
                'anonymous_name' => 'Anonymous client',
                'published' => true,
                'images' => [
                    ['name' => [$upload]],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $review = Review::query()->where('anonymous_name', 'Anonymous client')->firstOrFail();
        $image = $review->images()->sole();

        $this->assertTrue($review->user->is($this->admin));
        $this->assertTrue($review->is_anonymous);
        $this->assertTrue($review->published);
        $this->assertSame(5, $review->rating);
        $this->assertSame('pages-images/', $image->path);
        Storage::disk(Image::DISK)->assertExists($image->full_path);
    }

    public function test_review_resource_validates_required_fields(): void
    {
        Livewire::test(CreateReview::class)
            ->fillForm([
                'user_id' => null,
                'content' => null,
                'rating' => null,
                'is_anonymous' => true,
                'anonymous_name' => null,
            ])
            ->call('create')
            ->assertHasFormErrors([
                'user_id' => 'required',
                'rating' => 'required',
                'anonymous_name' => 'required',
            ]);
    }

    public function test_review_resource_registers_image_relation_manager(): void
    {
        $review = Review::factory()->for($this->admin)->create();

        Livewire::test(EditReview::class, ['record' => $review->getRouteKey()])
            ->assertOk()
            ->assertSeeLivewire(ImagesRelationManager::class);

        $this->assertSame([
            ImagesRelationManager::class,
        ], ReviewResource::getRelations());
    }

    public function test_review_edit_form_hydrates_stringable_content(): void
    {
        $review = Review::factory()->for($this->admin)->create([
            'content' => '<p>A review managed through Filament.</p>',
        ]);

        Livewire::test(EditReview::class, ['record' => $review->getRouteKey()])
            ->assertOk()
            ->assertSchemaStateSet(function (array $state) use ($review): bool {
                $this->assertIsArray($state['content']);
                $this->assertSame('doc', $state['content']['type']);
                $this->assertSame('paragraph', $state['content']['content'][0]['type']);
                $this->assertSame(
                    'A review managed through Filament.',
                    $state['content']['content'][0]['content'][0]['text'],
                );
                $this->assertSame(
                    '<p>A review managed through Filament.</p>',
                    $review->content->toString(),
                );

                return true;
            });
    }

    public function test_review_image_relation_manager_creates_image_with_path(): void
    {
        Storage::fake(Image::DISK);
        $review = Review::factory()->for($this->admin)->create();
        $upload = UploadedFile::fake()->image('review.png');

        Livewire::test(ImagesRelationManager::class, [
            'ownerRecord' => $review,
            'pageClass' => EditReview::class,
        ])
            ->callAction(TestAction::make(FilamentCreateAction::class)->table(), data: [
                'name' => [$upload],
            ])
            ->assertHasNoFormErrors();

        $image = $review->images()->sole();

        $this->assertSame('pages-images/', $image->path);
        Storage::disk(Image::DISK)->assertExists($image->full_path);
    }
}
