<?php

namespace App\Livewire\Pages;

use App\Livewire\Forms\Pages\Update\ImageForm;
use App\Livewire\Forms\Pages\Update\LinkForm;
use App\Livewire\Forms\Pages\Update\PageForm;
use App\Livewire\Forms\Pages\Update\SeoForm;
use App\Models\Image;
use App\Models\Link;
use App\Models\Page;
use App\Models\Seo;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;

class Update extends Component
{
    use WithFileUploads;

    public Page $page;

    public PageForm $pageForm;

    public ImageForm $imageForm;

    public LinkForm $linkForm;

    public SeoForm $seoForm;

    public function mount(Page $page)
    {
        $this->page = $page->load(['images', 'links', 'seo']);

        $this->pageForm->set_page($page);

        $image = $this->page->images()->first();
        if ($image instanceof Image) {
            $this->imageForm->set_image($image);
        }

        $link = $this->page->links()->first();
        if ($link instanceof Link) {
            $this->linkForm->set_link($link);
        }

        $seo = $this->page->seo()->first();
        if ($seo instanceof Seo) {
            $this->seoForm->set_seo($seo);
        }
    }

    public function update()
    {
        $page = $this->pageForm->update_page($this->page);

        $this->linkForm->update_link($this->page);

        $this->imageForm->store_image($this->page);

        $this->seoForm->update_seo($this->page);

        Log::info("Page $page->title updated", ['id' => $page->id]);

        session()->flash('flash.banner', __("Page $page->title updated"));

        return $this->redirect(route('pages.show', ['page' => $page]));
    }

    public function deleteImage()
    {
        $this->imageForm->delete_image($this->page);

        Log::info('Image deleted', ['id' => $this->page->id]);

        session()->flash('flash.banner', __('Image for :title deleted', ['title' => $this->page->title]));

        return $this->redirect(route('pages.update', ['page' => $this->page]));
    }

    public function render()
    {
        return view('livewire.pages.update');
    }
}
