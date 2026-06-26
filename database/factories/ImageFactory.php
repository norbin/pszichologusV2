<?php

namespace Database\Factories;

use App\Models\Image;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;

/**
 * @extends Factory<Image>
 */
class ImageFactory extends Factory
{
    protected $model = Image::class;

    public function definition()
    {
        // Create a fake uploaded image
        $image = UploadedFile::fake()->image('test-image.jpg', 640, 480);

        $image->storeAs('pages-images', $image->hashName(), Image::DISK);

        return [
            'name' => $image->hashName(), // Get the stored file's hashed name
            'path' => 'pages-images/', // Relative path
        ];
    }

    public function forImageable($imageable)
    {
        return $this->state([
            'imageable_id' => $imageable->id,
            'imageable_type' => get_class($imageable),
        ]);
    }
}
