<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class SendInactiveUserReminderJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public User $user
    ) {}

    public function handle(): void
    {
        Log::info('Inactive user reminder sent', [
            'user_id' => $this->user->id,
            'email' => $this->user->email,
        ]);

        // Sonra burada Mail göndərəcəyik
    }
}
