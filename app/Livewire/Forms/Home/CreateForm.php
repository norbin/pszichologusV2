<?php

namespace App\Livewire\Forms\Home;

use App\Models\Home;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CreateForm extends Form
{
    #[Validate('required|unique:homes,title|min:3')]
    public ?string $title = null;

    #[Validate('required|string')]
    public ?string $description = null;

    #[Validate('nullable|url|max:255')]
    public ?string $url = null;

    #[Validate('nullable|string|max:2048')]
    public ?string $image = null;

    public function store(): Home
    {
        $this->validate();

        return Home::query()->create([
            'title' => $this->title,
            'description' => $this->description,
            'url' => $this->url,
            'image' => $this->image,
        ]);
    }
}
