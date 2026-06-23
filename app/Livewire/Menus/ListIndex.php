<?php

namespace App\Livewire\Menus;

use App\Facades\MenusService;
use App\Livewire\Forms\MenusForm;
use App\Models\Menu;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Features\SupportRedirects\Redirector;

class ListIndex extends Component
{
    public MenusForm $form;

    public $menus;

    public $routes;

    public function mount(): void
    {
        $this->routes = MenusService::routes();

        $this->menus = Menu::order()->get();
    }

    public function save(): Redirector
    {
        $menu = $this->form->store($this->routes);

        session()->flash('flash.banner', "{$menu->name} menu item created successfully.");

        Log::info("{$menu->name} menu item created successfully.");

        return redirect()->route('menus');
    }

    public function render(): View
    {
        return view('livewire.menus.list')
            ->with('menus', $this->menus)
            ->layout('layouts.app');
    }
}
