<?php

namespace App\Livewire\Program;

use App\Events\ProgramSubscriber;
use App\Models\Program;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class Show extends Component
{
    public $program;

    public function mount(Program $program): void
    {
        $this->program = $program->load(['user', 'images', 'seo']);
    }

    public function subscribe(): mixed
    {
        if ($this->program->date->isPast()) {
            session()->flash('message', __('This program has already passed.'));
            session()->flash('message-type', 'danger');

            return redirect()->route('programs.show', ['program' => $this->program]);
        }

        if (auth()->check()) {
            $user = auth()->user();

            if (! $user->hasVerifiedEmail()) {
                session()->flash('message', __('Please verify your email address before subscribing to this program.'));
                session()->flash('message-type', 'danger');

                return redirect()->route('filament.account.auth.email-verification.prompt');
            }

            $result = $user->subscribeProgram($this->program);

            if ($result) {
                Log::info(':user subscribed to program :id', ['id' => $this->program->id, 'user' => $user->id]);
                session()->flash('flash.banner', __('You are now subscribed to this program'));
                event(new ProgramSubscriber($this->program, $user));

                return redirect()->route('programs.show', ['program' => $this->program]);
            } else {
                Log::info(':user already subscribed to program :id', ['id' => $this->program->id, 'user' => $user->id]);
                session()->flash('flash.banner', __('You are already subscribed to this program'));

                return redirect()->route('programs.show', ['program' => $this->program]);
            }
        } else {
            session()->flash('message', __('You need to be logged in to subscribe to this program.'));
            session()->flash('message-type', 'danger');

            return redirect(request()->header('Referer')); // Refresh the current page
        }
    }

    public function render()
    {
        $isSubscribable = ! $this->program->date->isPast();
        $isSubscribed = auth()->user()?->subscriptions()
            ->where('program_id', $this->program->id)
            ->exists() ?? false;

        return view('livewire.program.show')->with([
            'calendarUrl' => $this->calendarUrl(),
            'program' => $this->program,
            'isSubscribable' => $isSubscribable,
            'isSubscribed' => $isSubscribed,
        ])
            ->layout('layouts.visitor');
    }

    private function calendarUrl(): string
    {
        $startDate = $this->program->date->copy()->utc();

        return 'https://calendar.google.com/calendar/render?'.http_build_query([
            'action' => 'TEMPLATE',
            'text' => $this->program->title,
            'dates' => $startDate->format('Ymd\THis\Z').'/'.$startDate->copy()->addHour()->format('Ymd\THis\Z'),
            'details' => strip_tags($this->program->description),
            'location' => $this->program->location,
        ], '', '&', PHP_QUERY_RFC3986);
    }
}
