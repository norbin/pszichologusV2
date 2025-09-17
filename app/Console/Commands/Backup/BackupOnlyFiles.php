<?php

namespace App\Console\Commands\Backup;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class BackupOnlyFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:backup-only-files';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup only files';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Artisan::call('backup:run', ['--only-files' => true]);
    }
}
