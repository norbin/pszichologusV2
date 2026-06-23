<?php

namespace App\Livewire\Forms;

use App\Models\Menu;
use Illuminate\Support\Collection;
use Livewire\Attributes\Validate;
use Livewire\Form;

class MenusForm extends Form
{
    public $uri;

    #[Validate('required|integer')]
    public $order_id;

    #[Validate('required|string')]
    public $name;

    public function store(Collection $routes): Menu
    {
        $this->validate([
            'uri' => 'required|string|unique:menus,uri,'.$this->uri]
        );

        $selectedRoute = $routes->firstWhere('uri', $this->uri);

        return Menu::create([
            'name' => $selectedRoute['name'],
            'uri' => $selectedRoute['uri'],
        ]);
    }

    public function updateOrder(Menu $menu): void
    {
        $menu->update([
            'order_id' => $this->order_id,
            'name' => $this->name,
        ]);
    }

    public function destroy(int $id): void
    {
        $menu = Menu::findOrFail($id);

        $menu->delete();
    }
}
