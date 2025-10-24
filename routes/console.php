<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule appointment reminders using Jobs
use App\Jobs\GenerateRecurringInvoices;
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

// Generate recurring invoices daily at 1:00 AM
Schedule::job(new GenerateRecurringInvoices)
    ->dailyAt('01:00')
    ->description('Generate recurring invoices');

// Backup old scheduled commands (can be removed later)
// Schedule::command('appointments:send-reminders --days=1')
//     ->dailyAt('09:00')
//     ->description('Send appointment reminders for tomorrow');

// Schedule::command('appointments:send-reminders --days=0')
//     ->dailyAt('08:00')
//     ->description('Send appointment reminders for today');

// ===== SCHEDULING SYSTEM =====

// Generate time slots daily at 2:00 AM
Schedule::command('slots:generate')
    ->dailyAt('02:00')
    ->description('Generate time slots for all doctors');

// Sync holidays monthly (1st day at 3:00 AM)
Schedule::command('holidays:sync')
    ->monthlyOn(1, '03:00')
    ->description('Sync public holidays from API');

// Cleanup old slots weekly (Sunday at 4:00 AM)
Schedule::command('slots:cleanup')
    ->weekly()
    ->sundays()
    ->at('04:00')
    ->description('Clean up old time slots');
