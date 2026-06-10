<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use App\Models\UserRegisteredLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class AuditUserRegisteredListener implements ShouldQueue
{
    use InteractsWithQueue;

    public int $tries = 3;
    public int $backoff = 5;

    public function handle(UserRegistered $event): void
    {
        // throw new \Exception('Audit listener test failed');
        UserRegisteredLog::create([
            'user_id' => $event->user->id,
            'event' => 'user_registered',
        ]);
    }
}
