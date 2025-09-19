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
        // Run the subscription invoice generation daily at 1:00 AM
        $schedule->command('subscriptions:generate-invoices')->dailyAt('01:00');
        
        // You can add more scheduled commands here
        // $schedule->command('another:command')->hourly();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        // Automatically load all commands in app/Console/Commands
        $this->load(__DIR__ . '/Commands');

        // Optionally, require additional console routes if you have any
        // require base_path('routes/console.php');
    }
}
