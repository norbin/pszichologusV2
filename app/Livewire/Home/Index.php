<?php

namespace App\Livewire\Home;

use App\Models\Home;
use Livewire\Component;

class Index extends Component
{
    public function render(): mixed
    {
        $homes = Home::latest()->get();

        return view('livewire.home.index')
            ->with('homes', $homes)
            ->layout('layouts.visitor');
    }
}
