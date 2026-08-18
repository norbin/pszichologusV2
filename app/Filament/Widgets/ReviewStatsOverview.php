<?php

namespace App\Filament\Widgets;

use App\Models\Review;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ReviewStatsOverview extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 3;

    /**
     * @return array<int, Stat>
     */
    protected function getStats(): array
    {
        $totalReviews = Review::query()->count();
        $publishedReviews = Review::query()
            ->where('published', true)
            ->count();
        $unpublishedReviews = Review::query()
            ->where('published', false)
            ->count();

        return [
            Stat::make(__('Total reviews'), $totalReviews)
                ->description(__('All reviews'))
                ->color('info'),
            Stat::make(__('Published reviews'), $publishedReviews)
                ->description(__('Visible to visitors'))
                ->color('success'),
            Stat::make(__('Unpublished reviews'), $unpublishedReviews)
                ->description(__('Unpublished reviews'))
                ->color('warning'),
        ];
    }
}
