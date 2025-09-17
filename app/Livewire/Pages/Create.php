<?php

namespace App\Livewire\Pages;

use App\Livewire\Forms\Pages\CreateForm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public CreateForm $form;

    public function mount()
    {
        $this->form->keywords = config('seo.keywords.default');
        $this->form->robots = config('seo.robots.default');
    }

    public function save()
    {
        $user = Auth::user();

        $page = $this->form->store($user);

        $this->form->store_image($page);

        $this->form->store_link($page);

        $this->form->store_seo($page);

        Log::info("Page $page->title created", ['id' => $page->id]);

        session()->flash('flash.banner', __("Page $page->title created"));

        return $this->redirect(route('pages.show', ['page' => $page]));
    }

    public function render()
    {
        return view('livewire.pages.create');
    }
}
