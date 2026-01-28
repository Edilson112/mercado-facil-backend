<?php

namespace App\Console\Commands;

use App\Models\Log;
use Illuminate\Console\Command;

class LogTask extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:log-task';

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
        $log = new Log();
        $log->operation = "CroanJob";
        $log->description = "Coreu um croan job hoje: " . date('Y-m-d H:i:s');
        $log->module = "CroanJob";
        $log->save();
    }
}
