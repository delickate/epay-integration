<?php

namespace Delickate\EpayIntegration\Console;

use Illuminate\Console\Command;

class InstallEpayModule extends Command
{
    protected $signature = 'EpayIntegration:install';

    protected $description = 'Install epay-migrations Module';

    public function handle()
    {
        $this->call('vendor:publish', [
            '--tag' => 'epay-migrations'
        ]);

        $this->info('epay-migrations module installed successfully.');
    }
}