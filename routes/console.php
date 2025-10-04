<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule appointment reminders
Schedule::command('appointments:send-reminders --days=1')
    ->dailyAt('09:00')
    ->description('Send appointment reminders for tomorrow');

Schedule::command('appointments:send-reminders --days=0')
    ->dailyAt('08:00')
    ->description('Send appointment reminders for today');
