<?php

namespace App\Livewire\Pages;

use App\Models\Page;
use Livewire\Component;

class Show extends Component
{
    public $page;

    public function mount(Page $page)
    {
        $this->page = $page->load(['images', 'links', 'seo']);
    }

    public function render()
    {
        return view('livewire.pages.show')
            ->with(['page' => $this->page])
            ->layout('layouts.visitor');
    }
}
