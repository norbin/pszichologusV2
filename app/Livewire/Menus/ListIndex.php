<?php

namespace App\Livewire\Menus;

use App\Facades\MenusService;
use App\Livewire\Forms\MenusForm;
use App\Models\Menu;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class ListIndex extends Component
{
    public MenusForm $form;

    public $menus;

    public $routes;

    public $order_ids = [];

    public function mount()
    {
        $this->routes = MenusService::routes();

        $this->menus = Menu::order()->get();

        foreach ($this->menus as $menu) {
            $this->order_ids[$menu->id] = $menu->order_id;
        }
    }

    public function save()
    {
        $menu = $this->form->store($this->routes);

        session()->flash('flash.banner', "{$menu->name} menu item created successfully.");

        Log::info("{$menu->name} menu item created successfully.");

        return redirect()->route('menus');
    }

    public function render()
    {
        return view('livewire.menus.list')
            ->with('menus', $this->menus)
            ->with('order_ids', $this->order_ids)
            ->layout('layouts.app');
    }
}
