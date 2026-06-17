<?php

namespace App\Livewire\Home\List;

use App\Models\Home;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithoutUrlPagination, WithPagination;

    public function render(): mixed
    {
        return view('livewire.home.list.index')
            ->with('homes', Home::latest()->paginate(10));
    }
}
