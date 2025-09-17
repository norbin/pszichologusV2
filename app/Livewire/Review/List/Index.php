<?php

namespace App\Livewire\Review\List;

use App\Models\Review;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithoutUrlPagination, WithPagination;

    public function render()
    {
        return view('livewire.review.list.index')
            ->with('reviews', Review::with('user')->with('images')->paginate(15));
    }
}
