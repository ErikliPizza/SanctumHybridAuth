<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class LogTest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:log-test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the logging functionality by writing a message to the log file';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        Log::info('hi there! Am working!');
        $this->info('Log message has been written.');

        return 0;
    }
}
