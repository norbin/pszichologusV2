<?php

namespace App\Livewire\Home;

use App\Events\ContactMessages;
use App\Livewire\Forms\ContactForm;
use App\Models\Article;
use App\Models\FeatureImage;
use App\Models\Home;
use App\Models\Image;
use App\Models\Page;
use App\Models\Program;
use App\Models\Review;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;

class Index extends Component
{
    public ContactForm $form;

    public function save()
    {
        $contact = $this->form->store();

        if (! $contact->exists) {
            // Honeypot submission: show a fake success response.
            session()->flash(
                'flash.banner',
                __('Your message has been sent successfully.')
            );

            return redirect(route('home'));
        }

        event(new ContactMessages($contact));

        session()->flash('flash.banner', __('Your message has been sent successfully.'));

        return redirect(route('home'));
    }

    public function render(): mixed
    {
        $homes = Home::with('images')->published()->get();
        $featureImageQuotes = FeatureImage::query()->get()->keyBy('quote');
        $primaryHome = $homes->first();
        $secondaryHome = $homes->get(1);
        $primaryFeatureImage = $featureImageQuotes->get('primary_feature');
        $secondaryFeatureImage = $featureImageQuotes->get('secondary_feature');
        $quoteFeatureImage = $featureImageQuotes->get('quote_background');

        $pastEvents = Program::query()
            ->published()
            ->pastProgram()
            ->orderByDesc('date')
            ->get();
        $futureEvents = Program::query()
            ->published()
            ->futureProgram()
            ->orderBy('date')
            ->get();
        $articles = Article::query()
            ->with('images')
            ->latest()
            ->where('published', true)
            ->limit(5)
            ->get();
        $pages = Page::query()
            ->where('published', true)
            ->latest()
            ->limit(3)
            ->get();
        $reviews = Review::query()
            ->with(['user', 'images'])
            ->latestFirst()
            ->limit(3)
            ->get();

        return view('livewire.home.index')
            ->with('homes', $homes)
            ->with('primaryHome', $primaryHome)
            ->with('secondaryHome', $secondaryHome)
            ->with('primaryFeatureImageUrl', $primaryFeatureImage?->url)
            ->with('primaryFeatureImageAlt', $primaryFeatureImage?->alt)
            ->with('secondaryFeatureImageUrl', $secondaryFeatureImage?->url)
            ->with('quoteFeatureImageUrl', $quoteFeatureImage?->url)
            ->with('quoteFeatureImageAlt', $quoteFeatureImage?->alt)
            ->with('primaryHomeImage', $this->homeImageUrl($primaryHome, $primaryFeatureImage?->url))
            ->with('secondaryHomeImage', $this->homeImageUrl($secondaryHome, $secondaryFeatureImage?->url))
            ->with('pastEvents', $pastEvents)
            ->with('futureEvents', $futureEvents)
            ->with('articles', $articles)
            ->with('pages', $pages)
            ->with('reviews', $reviews)
            ->layout('layouts.visitor');
    }

    private function homeImageUrl(?Home $home, ?string $fallback): ?string
    {
        $relatedImage = $home?->images->first();

        if ($relatedImage instanceof Image) {
            return $relatedImage->url;
        }

        if (blank($home?->image)) {
            return $fallback;
        }

        if (Str::startsWith($home->image, ['http://', 'https://', '/'])) {
            return $home->image;
        }

        return Storage::disk(Image::DISK)->url($home->image);
    }
}
