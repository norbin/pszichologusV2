<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\FeatureImages\Pages\CreateFeatureImage;
use App\Filament\Resources\FeatureImages\Pages\ListFeatureImages;
use App\Livewire\Home\Index;
use App\Models\FeatureImage;
use App\Models\Role;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class FeatureImageResourceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $role = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);
        $this->admin->assignRole($role->name);
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    #[Test]
    public function feature_image_resource_lists_records(): void
    {
        $featureImage = FeatureImage::factory()->create([
            'quote' => 'primary_feature',
        ]);

        Livewire::test(ListFeatureImages::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$featureImage]);
    }

    #[Test]
    public function feature_image_resource_uploads_an_image(): void
    {
        Storage::fake('public');
        $upload = UploadedFile::fake()->image('feature.jpg');

        Livewire::test(CreateFeatureImage::class)
            ->fillForm([
                'quote' => 'primary_feature',
                'path' => $upload,
                'alt' => 'Primary feature',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $featureImage = FeatureImage::query()->sole();

        $this->assertStringStartsWith('feature-images/', $featureImage->path);
        Storage::disk('public')->assertExists($featureImage->path);
    }

    #[Test]
    public function landing_page_uses_managed_feature_images(): void
    {
        $primary = FeatureImage::factory()->create([
            'quote' => 'primary_feature',
            'path' => 'feature-images/primary.jpg',
        ]);
        $secondary = FeatureImage::factory()->create([
            'quote' => 'secondary_feature',
            'path' => 'feature-images/secondary.jpg',
        ]);
        $quote = FeatureImage::factory()->create([
            'quote' => 'quote_background',
            'path' => 'feature-images/quote.jpg',
        ]);

        Livewire::test(Index::class)
            ->assertSee($primary->url)
            ->assertSee($secondary->url)
            ->assertSee($quote->path)
            ->assertDontSee('https://kovesdikrisztina.hu');
    }

    #[Test]
    public function deleting_a_feature_image_removes_its_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('feature-images/delete.jpg', 'image');
        $featureImage = FeatureImage::factory()->create([
            'quote' => 'quote_background',
            'path' => 'feature-images/delete.jpg',
        ]);

        $featureImage->delete();

        Storage::disk('public')->assertMissing('feature-images/delete.jpg');
    }
}
