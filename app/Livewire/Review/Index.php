<?php

namespace App\Livewire\Review;

use App\Models\Review;
use Livewire\Component;

class Index extends Component
{
    public function addReview()
    {
        if (auth()->check()) {
            $this->redirect(route('reviews.create'));
        } else {
            session()->flash('message', 'You need to be logged in to create a review.');
            session()->flash('message-type', 'danger');

            return redirect(request()->header('Referer'));
        }
    }

    public function render()
    {
        return view('livewire.review.index')
            ->with('reviews', Review::with(['user', 'images'])
                ->where('published', true)
                ->latestFirst()
                ->get())
            ->layout('layouts.visitor');
    }
}
