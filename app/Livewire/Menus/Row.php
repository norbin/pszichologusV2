<?php

namespace App\Livewire\Menus;

use App\Livewire\Forms\MenusForm;
use App\Models\Menu;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class Row extends Component
{
    public $menu;

    public MenusForm $form;

    protected $rules = [
        'order_id' => 'required|integer',
    ];

    public function mount(Menu $menu)
    {
        $this->menu = $menu;
        $this->form->name = $menu->name;
        $this->form->order_id = $menu->order_id;
    }

    public function updateOrder()
    {
        $this->form->updateOrder($this->menu);

        session()->flash('flash.banner', "Order of {$this->menu->name} updated to {$this->menu->order_id} successfully.");

        Log::info("Order of {$this->menu->name} updated to {$this->menu->order_id} successfully.");

        return redirect()->route('menus');
    }

    public function delete()
    {
        $this->form->destroy($this->menu->id);

        session()->flash('message', "Menu item {$this->menu->name} deleted successfully.");
        session()->flash('message-type', 'danger');

        Log::info("Menu item {$this->menu->name} deleted successfully.");

        return redirect()->route('menus');
    }

    public function render()
    {
        return view('livewire.menus.row');
    }
}
