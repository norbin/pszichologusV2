<?php

namespace Tests\Feature\Service;

use App\Facades\ImageManager;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\EncodedImage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ImageManagerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    #[Test]
    public function it_can_read_and_process_image()
    {
        $fakeImage = UploadedFile::fake()->image('image.jpg', 100, 100);

        $imageManagerService = ImageManager::read($fakeImage)
            ->cover(200, 200)
            ->toJpeg(90);

        $image = $imageManagerService->getImage();

        $this->assertInstanceOf(EncodedImage::class, $image);
    }

    #[Test]
    public function it_stores_processed_images_on_public_storage_by_default()
    {
        $fakeImage = UploadedFile::fake()->image('image.jpg', 100, 100);

        $path = 'pages-images/';
        $name = uniqid().'.jpg';
        $filename = $path.$name;

        // Process and store the image using the ImageManager facade
        ImageManager::read($fakeImage)
            ->cover(600, 600)
            ->toJpeg(90)
            ->store(null, $filename);

        Storage::disk('public')->assertExists($filename);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }
}
