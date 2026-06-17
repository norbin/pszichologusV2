<?php

namespace App\Livewire\Home;

use App\Livewire\Forms\Home\Update\HomeForm;
use App\Models\Home;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class Update extends Component
{
    public Home $home;

    public HomeForm $form;

    public function mount(Home $home): void
    {
        $this->home = $home;

        $this->form->setHome($home);
    }

    public function update(): mixed
    {
        $home = $this->form->updateHome($this->home);

        Log::info("Home $home->title updated", ['id' => $home->id]);

        session()->flash('flash.banner', __("Home $home->title updated"));

        return $this->redirect(route('home'));
    }

    public function render(): mixed
    {
        return view('livewire.home.update');
    }
}
