<?php

use App\Jobs\SendUsersReportJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');



// Schedule::command('users:log-count')->everyMinute();

// Schedule::job(new SendUsersReportJob)->everyMinute();

Schedule::command('users:inactive-reminders')
    ->everyMinute();
