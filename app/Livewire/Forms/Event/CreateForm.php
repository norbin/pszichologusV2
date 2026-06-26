<?php

namespace App\Livewire\Forms\Event;

use App\Facades\ImageManager;
use App\Models\Event;
use App\Models\Image;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Livewire\WithFileUploads;

class CreateForm extends Form
{
    use WithFileUploads;

    #[Validate('required|unique:events,title|min:5')]
    public string $title = '';

    #[Validate('required|string')]
    public $description = '';

    #[Validate('required|date')]
    public string $date = '';

    #[Validate('required|string')]
    public $location = '';

    #[Validate('nullable|image')]
    public $image = null;

    #[Validate('string')]
    public $seoDescription = '';

    #[Validate('nullable|string')]
    public $keywords = null;

    #[Validate('nullable|string')]
    public $robots = null;

    public function store(User $user)
    {
        $this->validateOnly('title');
        $this->validateOnly('description');
        $this->validateOnly('date');
        $this->validateOnly('location');

        $event = $user->events()->create([
            'title' => $this->title,
            'description' => $this->description,
            'date' => $this->date,
            'location' => $this->location,
        ]);

        return $event;
    }

    public function store_image(Event $event)
    {
        if ($this->image) {
            $this->validateOnly('image');

            $path = 'events-images/';
            $name = $this->image->hashName();
            $filename = $path.$name;
            ImageManager::read($this->image)->scale(width: 800)->toJpg(90)->store(Image::DISK, $filename);
            $event->images()->create([
                'path' => $path,
                'name' => $name,
            ]);
        }
    }

    public function store_seo(Event $event)
    {
        $this->validateOnly('keywords');
        $this->validateOnly('robots');

        $image = $event->images()->first();

        $seoDescription = ! empty($this->seoDescription)
            ? $this->seoDescription
            : substr(html_entity_decode(strip_tags($this->description)), 0, 200);

        $keywords = $this->keywords ?? config('seo.keywords');
        $robots = $this->robots ?? config('seo.robots');

        $seoData = [
            'title' => $this->title,
            'description' => $seoDescription,
            'keywords' => $keywords,
            'robots' => $robots,
            'author' => Auth::user()->name,
        ];
        if ($image instanceof Image) {
            $seoData['image'] = $image->canonical_url;
        }
        $event->seo()->create($seoData);
    }
}
