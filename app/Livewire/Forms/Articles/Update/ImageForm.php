<?php

namespace App\Livewire\Forms\Articles\Update;

use App\Facades\ImageManager;
use App\Models\Article;
use App\Models\Image;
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

    public function store_image(Article $article)
    {
        if ($this->image instanceof TemporaryUploadedFile) {

            $this->validate();

            $path = 'articles-images/';
            $name = $this->image->hashName();
            $filename = $path.$name;
            ImageManager::read($this->image)->scale(width: 800)->toJpg(90)->store(null, $filename);

            // Save new image in the database
            $article->images()->create([
                'path' => $path,
                'name' => $name,
            ]);
        }
    }

    public function delete_image(Article $article)
    {
        $image = $article->images()->first();

        if ($image instanceof Image) {
            Storage::disk('local')->delete($image->full_path);
        }

        $article->images()->delete();

        $this->reset();
    }
}
