<?php

namespace App\Livewire\Review;

use App\Models\Review;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Index extends Component
{
    public function addReview()
    {
        if (auth()->check()) {
            $this->redirect(route('review.create'));
        } else {
            session()->flash('message', __('You need to be logged in to create a review.'));
            session()->flash('message-type', 'danger');

            return redirect()->guest(filament()->getPanel('account')->getLoginUrl());
        }
    }

    public function render(): View
    {
        $reviews = Review::with(['user', 'images'])
            ->where('published', true)
            ->latestFirst()
            ->get();

        $reviewCount = $reviews->count();
        $averageRating = (float) ($reviews->avg('rating') ?? 0);
        $ratingDistribution = collect(range(5, 1))->mapWithKeys(function (int $rating) use ($reviews, $reviewCount): array {
            $count = $reviews->where('rating', $rating)->count();

            return [
                $rating => [
                    'count' => $count,
                    'percentage' => $reviewCount === 0 ? 0 : (int) round(($count / $reviewCount) * 100),
                ],
            ];
        });

        return view('livewire.review.index')
            ->with([
                'reviews' => $reviews,
                'reviewCount' => $reviewCount,
                'averageRating' => $averageRating,
                'ratingDistribution' => $ratingDistribution,
            ])
            ->layout('layouts.visitor');
    }
}
