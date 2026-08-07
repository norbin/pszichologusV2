<?php

namespace App\Filament\Widgets;

use App\Models\Program;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Str;

class ProgramCountsChart extends ChartWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 5;

    public function getHeading(): ?string
    {
        return __('Programs');
    }

    protected function getData(): array
    {
        $programs = Program::query()
            ->select(['id', 'title', 'date'])
            ->withCount('subscribers')
            ->where('published', true)
            ->orderBy('date')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => __('Subscribers'),
                    'data' => $programs
                        ->pluck('subscribers_count')
                        ->all(),
                ],
            ],
            'labels' => $programs
                ->map(fn (Program $program): string => $this->formatProgramLabel($program))
                ->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    private function formatProgramLabel(Program $program): string
    {
        $firstWord = Str::of($program->title)
            ->squish()
            ->before(' ');

        return Str::limit($firstWord, 10, '').' '.$program->date->format('Y. m. d.');
    }
}
