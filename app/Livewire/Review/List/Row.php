<?php

namespace App\Livewire\Review\List;

use App\Models\Review;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Row extends Component
{
    public $review;

    public function mount(Review $review)
    {
        $this->review = $review;
    }

    public function destroy()
    {
        $review = $this->review;

        $user = $review->user;

        $this->review->delete();

        if ($image = $this->review->images()->first()) {
            Storage::disk('local')->delete($image->full_path);
        }

        session()->flash('message', __("Review of $user->name 's deleted successfully."));
        session()->flash('message-type', 'danger');

        Log::info('Review deleted', ['review_id' => $review->id]);

        return redirect()->route('reviews.list');
    }

    public function render()
    {
        return view('livewire.review.list.row');
    }
}
