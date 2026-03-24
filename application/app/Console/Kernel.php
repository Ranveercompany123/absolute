<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Run the command every day at a specific time
        // $schedule->command('customers:inactivate')->dailyAt('02:00');

        // $schedule->command('sendEmail:appointmentReminder')->everyMinute();
        $schedule->command('sendEmail:appointmentReminder')->dailyAt('15:00');
        $schedule->command('my:Update_Leave_balance')->yearlyOn(1, 1, '00:00');
        $schedule->command('my:attendance_update')->dailyAt('12:00');

        // $schedule->command('app:renewal-auto-reminder-email')->everyMinute();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }

    protected $commands = [
        // ...
        // Commands\InactivateCustomers::class,
        Commands\AppointmentReminderSendEmail::class,
        Commands\AttendanceUpdate::class,
        Commands\Update_Leave_balance::class,

        // Commands\RenewalAutoReminderEmail::class,
    ];
}
