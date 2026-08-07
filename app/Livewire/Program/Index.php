<?php

namespace App\Livewire\Program;

use App\Models\Program;
use Livewire\Component;

class Index extends Component
{
    public $programs;

    public function mount()
    {
        $this->programs = Program::with('images')
            ->where('published', true)
            ->futureProgram()
            ->latest()
            ->get();
    }

    public function render()
    {
        return view('livewire.program.index')
            ->with(['programs' => $this->programs])
            ->layout('layouts.visitor');
    }
}
