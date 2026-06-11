<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Jobs\SendInactiveUserReminderJob;
use App\Models\User;

class DispatchInactiveUserRemindersCommand extends Command
{
    protected $signature = 'users:inactive-reminders';

    protected $description = 'Dispatch reminders for inactive users';

    public function handle(): int
    {
        $users = User::query()
            ->where(function ($query) {
                $query->whereNull('last_login_at')
                    ->orWhere('last_login_at', '<', now()->subDays(7));
            })
            ->get();

        foreach ($users as $user) {
            SendInactiveUserReminderJob::dispatch($user);
        }

        $this->info("Dispatched {$users->count()} jobs");

        return self::SUCCESS;
    }
}
