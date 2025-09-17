<?php

namespace App\Livewire\Forms\Pages\Update;

use App\Facades\ImageManager;
use App\Models\Image;
use App\Models\Page;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;

class ImageForm extends Form
{
    #[Validate('nullable|image')]
    public $image = null;

    public ?Image $existingImage = null;

    public function set_image(Image $image)
    {
        $this->existingImage = $image;
    }

    public function store_image(Page $page)
    {
        if ($this->image instanceof TemporaryUploadedFile) {

            $this->validate();

            $path = 'pages-images/';
            $name = $this->image->hashName();
            $filename = $path.$name;
            ImageManager::read($this->image)->scale(width: 800)->toJpg(90)->store(null, $filename);

            // Save new image in the database
            $page->images()->create([
                'path' => $path,
                'name' => $name,
                'imageable_type' => Page::class,
                'imageable_id' => $page->id,
            ]);
        }
    }

    public function delete_image(Page $page)
    {
        $image = $page->images()->first();

        if ($image instanceof Image) {
            Storage::disk('local')->delete($image->full_path);
        }

        $page->images()->delete();

        $this->reset();
    }
}
