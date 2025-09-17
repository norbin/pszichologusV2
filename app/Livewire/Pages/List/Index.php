<?php

namespace App\Livewire\Pages\List;

use App\Models\Page;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithoutUrlPagination, WithPagination;

    public function render()
    {
        return view('livewire.pages.list.index')->with('pages', Page::paginate(10));
    }
}
