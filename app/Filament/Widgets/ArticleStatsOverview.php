<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ArticleStatsOverview extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $totalArticles = Article::query()->count();
        $publishedArticles = Article::query()
            ->where('published', true)
            ->count();
        $draftArticles = Article::query()
            ->where('published', false)
            ->count();

        return [
            Stat::make(__('Total articles'), $totalArticles)
                ->description(__('All articles'))
                ->color('info'),
            Stat::make(__('Published articles'), $publishedArticles)
                ->description(__('Visible to visitors'))
                ->color('success'),
            Stat::make(__('Draft articles'), $draftArticles)
                ->description(__('Not published yet'))
                ->color('warning'),
        ];
    }
}
