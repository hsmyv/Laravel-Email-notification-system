<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class LogUsersCountCommand extends Command
{
    protected $signature = 'users:log-count';

    protected $description = 'Log total users count';

    public function handle(): int
    {
        $count = User::count();

        Log::info('Scheduled users count: ' . $count);

        $this->info('Users count logged: ' . $count);

        return self::SUCCESS;
    }
}
