<?php

namespace App\Livewire\Forms\Pages;

use App\Facades\ImageManager;
use App\Models\Image;
use App\Models\Page;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Livewire\Form;

class CreateForm extends Form
{
    use WithFileUploads;

    #[Validate('required|unique:pages,title|min:5')]
    public $title;

    #[Validate('required|string')]
    public $content;

    #[Validate('boolean')]
    public $published = false;

    #[Validate('nullable|image')]
    public $image = null;

    #[Validate('nullable|string')]
    public $name = null;

    #[Validate('nullable|url|max:255')]
    public $link_url = null;

    #[Validate('nullable|string')]
    public $description = null;

    #[Validate('nullable|string')]
    public $keywords = null;

    #[Validate('nullable|string')]
    public $robots = null;

    public function store(User $user)
    {
        $this->validateOnly('title');
        $this->validateOnly('content');
        $this->validateOnly('published');
        $page = $user->pages()->create([
            'title' => $this->title,
            'content' => $this->content,
            'published' => $this->published ? 1 : 0,
        ]);

        return $page;
    }

    public function store_image(Page $page)
    {
        if ($this->image) {

            $this->validateOnly('image');

            $path = 'pages-images/';
            $name = $this->image->hashName();
            $filename = $path.$name;
            ImageManager::read($this->image)->scale(width: 800)->toJpg(90)->store(Image::DISK, $filename);

            $page->images()->create([
                'path' => $path,
                'name' => $name,
            ]);
        }
    }

    public function store_link(Page $page)
    {
        if ($this->link_url) {
            $this->validateOnly('name');
            $this->validateOnly('link_url');
            $page->links()->create([
                'name' => $this->name,
                'url' => $this->link_url,
            ]);
        }
    }

    public function store_seo(Page $page)
    {
        $this->validateOnly('description');
        $this->validateOnly('keywords');
        $this->validateOnly('robots');

        $image = $page->images()->first();

        $description = $this->description ?? substr(strip_tags($page->content), 0, 100);
        $keywords = $this->keywords ?? config('seo.keywords');
        $robots = $this->robots ?? config('seo.robots');

        $seoData = [
            'title' => $this->title,
            'description' => $description,
            'keywords' => $keywords,
            'robots' => $robots,
            'author' => Auth::user()->name,
        ];
        if ($image instanceof Image) {
            $seoData['image'] = $image->canonical_url;
        }
        $page->seo()->create($seoData);
    }
}
