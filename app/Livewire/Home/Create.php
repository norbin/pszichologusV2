<?php

namespace App\Livewire\Home;

use App\Livewire\Forms\Home\CreateForm;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class Create extends Component
{
    public CreateForm $form;

    public function save(): mixed
    {
        $home = $this->form->store();

        Log::info("Home $home->title created", ['id' => $home->id]);

        session()->flash('flash.banner', __("Home $home->title created"));

        return $this->redirect(route('home'));
    }

    public function render(): mixed
    {
        return view('livewire.home.create');
    }
}
