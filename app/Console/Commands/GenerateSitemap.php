<?php

namespace App\Console\Commands;

use App\Facades\Application;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-sitemap';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Application::generateSitemap();
        $this->info('Sitemap generated successfully!');
        Log::info('Sitemap generated successfully!');
    }
}
