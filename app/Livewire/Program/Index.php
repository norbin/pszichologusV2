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
            ->published()
            ->futureProgram()
            ->latest()
            ->get();
    }

    public function render()
    {
        $pastPrograms = $this->programs->isEmpty()
            ? Program::with('images')->published()->pastProgram()->orderByDesc('date')->get()
            : collect();

        return view('livewire.program.index')
            ->with(['programs' => $this->programs, 'pastPrograms' => $pastPrograms])
            ->layout('layouts.visitor');
    }
}
