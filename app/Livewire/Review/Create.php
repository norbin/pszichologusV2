<?php

namespace App\Livewire\Review;

use App\Events\ReviewCreated;
use App\Livewire\Forms\ReviewForm;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public ReviewForm $form;

    public function mount(): void
    {
        if (auth()->check() && blank($this->form->anonymous_name)) {
            $this->form->anonymous_name = auth()->user()->name;
        }
    }

    public function store(): mixed
    {
        if (auth()->check()) {
            $user = auth()->user();

            $review = $this->form->save($user);
            $this->form->storeImage($review);

            ReviewCreated::dispatch($user, $review);

            session()->flash('flash.banner', __('Review created successfully.'));

            $this->redirectRoute('reviews');
        } else {
            session()->flash('message', __('You need to be logged in to subscribe to this event.'));
            session()->flash('message-type', 'danger');

            return redirect(request()->header('Referer'));
        }

        return null;
    }

    public function render(): View
    {
        return view('livewire.review.create')
            ->layout('layouts.visitor');
    }
}
