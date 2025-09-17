<?php

namespace App\Livewire\Review;

use App\Events\ReviewCreated;
use App\Livewire\Forms\ReviewForm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public ReviewForm $form;

    public function store()
    {
        $user = Auth::user();

        $review = $this->form->save($user);

        $this->form->store_image($review);

        Log::info('ReviewForm created', ['id' => $review->id, 'user' => $user->id]);

        session()->flash('flash.banner', __('ReviewForm created'));

        ReviewCreated::dispatch($user);

        return $this->redirect(route('reviews'));
    }

    public function render()
    {
        return view('livewire.review.create');
    }
}
