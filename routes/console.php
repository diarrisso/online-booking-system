<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule appointment reminders using Jobs
use App\Jobs\SendAppointmentReminders;

// Send reminders 24 hours before
Schedule::job(new SendAppointmentReminders(24))
    ->hourly()
    ->description('Send appointment reminders 24 hours before');

// Send reminders 2 hours before
Schedule::job(new SendAppointmentReminders(2))
    ->everyFifteenMinutes()
    ->between('8:00', '18:00')
    ->description('Send appointment reminders 2 hours before');

// Backup old scheduled commands (can be removed later)
// Schedule::command('appointments:send-reminders --days=1')
//     ->dailyAt('09:00')
//     ->description('Send appointment reminders for tomorrow');

// Schedule::command('appointments:send-reminders --days=0')
//     ->dailyAt('08:00')
//     ->description('Send appointment reminders for today');
