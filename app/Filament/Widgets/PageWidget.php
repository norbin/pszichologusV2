<?php

namespace App\Filament\Widgets;

use App\Models\Page;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PageWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 4;

    protected function getStats(): array
    {
        $totalPages = Page::query()->count();
        $publishedPages = Page::query()->where('published', true)->count();
        $draftPages = Page::query()->where('published', false)->count();

        return [
            Stat::make(__('Total pages'), $totalPages)
                ->description(__('All pages'))
                ->color('info'),
            Stat::make(__('Published pages'), $publishedPages)
                ->description(__('Visible to visitors'))
                ->color('success'),
            Stat::make(__('Draft pages'), $draftPages)
                ->description(__('Not published yet'))
                ->color('warning'),
        ];
    }
}
