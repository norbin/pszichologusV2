<?php

namespace App\Livewire\Forms\Home\Update;

use App\Models\Home;
use Illuminate\Validation\Rule;
use Livewire\Form;

class HomeForm extends Form
{
    public ?string $title = null;

    public ?string $description = null;

    public ?string $url = null;

    public ?string $image = null;

    public ?Home $home = null;

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'min:3',
                Rule::unique('homes', 'title')->ignore($this->home),
            ],
            'description' => [
                'required',
                'string',
            ],
            'url' => [
                'nullable',
                'url',
                'max:255',
            ],
            'image' => [
                'nullable',
                'string',
                'max:2048',
            ],
        ];
    }

    public function setHome(Home $home): void
    {
        $this->home = $home;
        $this->title = $home->title;
        $this->description = $home->description;
        $this->url = $home->url;
        $this->image = $home->image;
    }

    public function updateHome(Home $home): Home
    {
        $this->validate();

        $home->update([
            'title' => $this->title,
            'description' => $this->description,
            'url' => $this->url,
            'image' => $this->image,
        ]);

        return $home;
    }
}
