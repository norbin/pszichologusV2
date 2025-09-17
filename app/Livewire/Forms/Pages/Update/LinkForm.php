<?php

namespace App\Livewire\Forms\Pages\Update;

use App\Models\Link;
use App\Models\Page;
use Livewire\Attributes\Validate;
use Livewire\Form;

class LinkForm extends Form
{
    public ?Link $link = null;

    #[Validate('nullable|string')]
    public $name = null;

    #[Validate('nullable|url|max:255')]
    public $link_url = null;

    public function set_link(Link $link)
    {
        $this->link = $link;
        $this->name = $link->name;
        $this->link_url = $link->url;
    }

    public function update_link(Page $page)
    {
        if ($this->link_url) {
            $this->validate();

            if ($this->link) {
                // Update the existing link
                $this->link->update([
                    'name' => $this->name,
                    'url' => $this->link_url,
                    'linkable_id' => $page->id, // Use the passed Page object
                    'linkable_type' => Page::class,
                ]);
            } else {
                // Create a new link if it doesn't exist
                $page->links()->create([
                    'name' => $this->name,
                    'url' => $this->link_url,
                    'linkable_id' => $page->id,
                    'linkable_type' => Page::class,
                ]);
            }
        }
    }
}
