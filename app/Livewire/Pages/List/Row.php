<?php

namespace App\Livewire\Pages\List;

use App\Models\Page;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Row extends Component
{
    public $page;

    public function mount(Page $page)
    {
        $this->page = $page;
    }

    public function togglePublish()
    {
        $this->page->update(['published' => ! $this->page->published]);

        $title = $this->page->title;

        session()->flash('message', __("Page $title toggled published successfully."));

        Log::info("Page $title toggled published", ['page_id' => $this->page->id]);

        return redirect()->route('pages.list');
    }

    public function destroy()
    {
        $page = $this->page;

        $this->page->delete();

        if ($image = $this->page->images()->first()) {

            Storage::disk('local')->delete($image->full_path);
        }

        session()->flash('message', __("Page $page->title deleted successfully."));
        session()->flash('message-type', 'danger');

        Log::info("Page $page->title deleted", ['page_id' => $this->page->id]);

        return redirect()->route('pages.list');
    }

    public function render()
    {
        return view('livewire.pages.list.row')->with('page', $this->page);
    }
}
