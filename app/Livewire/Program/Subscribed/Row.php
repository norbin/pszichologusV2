<?php

namespace App\Livewire\Program\Subscribed;

use App\Events\ProgramUnsubscriber;
use App\Models\Program;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class Row extends Component
{
    public $program;

    public function mount(Program $program)
    {
        $this->program = $program;
    }

    public function unSubscribe()
    {
        if (auth()->check()) {
            $user = auth()->user();
            $result = auth()->user()->unsubscribeProgram($this->program);
            if ($result) {
                Log::info(':user unsubscribed from program :id', ['id' => $this->program->id, 'user' => $user->id]);
                session()->flash('flash.banner', __('You are now unsubscribed from this program'));
                redirect()->route('programs.show', ['program' => $this->program]);
                event(new ProgramUnsubscriber($this->program, $user));
            }
        } else {
            session()->flash('message', 'You need to be logged in to unsubscribe from this program.');
            session()->flash('message-type', 'danger');
        }
    }

    public function render()
    {
        return view('livewire.program.subscribed.row')
            ->with(['program' => $this->program]);
    }
}
