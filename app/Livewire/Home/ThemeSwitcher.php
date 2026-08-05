<?php

namespace App\Livewire\Home;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class ThemeSwitcher extends Component
{
    public function render(): View
    {
        return view('livewire.home.theme-switcher');
    }
}
