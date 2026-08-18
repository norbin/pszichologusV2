<?php

namespace App\Console\Commands;

use App\Service\SitemapService;
use Illuminate\Console\Command;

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
    protected $description = 'Generate the public XML sitemap.';

    /**
     * Execute the console command.
     */
    public function handle(SitemapService $sitemapService): int
    {
        $sitemapService->generate();

        $this->info('Sitemap generated successfully!');

        return self::SUCCESS;
    }
}
