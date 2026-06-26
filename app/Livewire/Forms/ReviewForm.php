<?php

namespace App\Livewire\Forms;

use App\Facades\ImageManager;
use App\Models\Image;
use App\Models\Review;
use App\Models\User;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ReviewForm extends Form
{
    #[Validate('string|required')]
    public string $content = '';

    #[Validate('boolean')]
    public $is_anonymous = false;

    #[Validate('nullable|string')]
    public ?string $anonymous_name = null;

    #[Validate('integer|min:1|max:5')]
    public $rating = 1;

    #[Validate('nullable|image')]
    public $image = null;

    public function save(User $user)
    {
        $this->validateOnly('content');
        $this->validateOnly('is_anonymous');
        $this->validateOnly('anonymous_name');
        $this->validateOnly('rating');

        return $user->reviews()->create([
            'content' => $this->content,
            'is_anonymous' => $this->is_anonymous,
            'anonymous_name' => $this->is_anonymous ? $this->anonymous_name : null,
            'rating' => $this->rating,
        ]);
    }

    public function store_image(Review $review)
    {
        if ($this->image) {

            $this->validateOnly('image');

            $path = 'reviews-images/';
            $name = $this->image->hashName();
            $filename = $path.$name;
            ImageManager::read($this->image)->scale(width: 800)->toJpg(90)->store(Image::DISK, $filename);

            $review->images()->create([
                'path' => $path,
                'name' => $name,
            ]);
        }
    }
}
