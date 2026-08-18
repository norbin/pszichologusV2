<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command('app:generate-sitemap')->daily()->at('00:00')->withoutOverlapping();
Schedule::command('app:backup-only-db')->daily()->at('00:30');
Schedule::command('app:backup-only-files')->monthly()->at('01:00');
Schedule::command('app:backup-clean')->monthly()->at('02:00');
