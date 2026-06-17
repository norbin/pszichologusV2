<?php

namespace App\Livewire\Home\List;

use App\Models\Home;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class Row extends Component
{
    public Home $home;

    public function mount(Home $home): void
    {
        $this->home = $home;
    }

    public function destroy(): mixed
    {
        $home = $this->home;

        $this->home->delete();

        session()->flash('message', __("Home content $home->title deleted successfully."));
        session()->flash('message-type', 'danger');
        Log::info("Home $home->title deleted", ['home_id' => $home->id]);

        return redirect()->route('home.list');
    }

    public function render(): mixed
    {
        return view('livewire.home.list.row')
            ->with('home', $this->home);
    }
}
