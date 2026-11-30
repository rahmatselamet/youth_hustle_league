<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The console command aliases.
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\MigrateModelImages::class,
        \App\Console\Commands\MigratePartImages::class,
        \App\Console\Commands\MigrateCustomerDepositFiles::class,
        \App\Console\Commands\MigrateWoRequestFiles::class,
        \App\Console\Commands\MigrateWoSecondPartFiles::class,
        \App\Console\Commands\MigrateWoDpcFiles::class,
        \App\Console\Commands\MigrateWoOtherFiles::class,
        \App\Console\Commands\MigrateWoFacturePaymentFiles::class,
        \App\Console\Commands\MigrateSoFacturePaymentFiles::class,
        \App\Console\Commands\MigratePoFactureFiles::class,
        \App\Console\Commands\MigratePoFacturePaymentFiles::class,
        \App\Console\Commands\MigrateOutcomeFactureFiles::class,
        \App\Console\Commands\MigrateOutcomeFacturePaymentFiles::class,
        \App\Console\Commands\MigrateWoSpkFiles::class,
        \App\Console\Commands\MigrateUserPhotoFiles::class,
        \App\Console\Commands\MigrateWalletTransactionFiles::class,
        \App\Console\Commands\MigrateAssetFiles::class,
        \App\Console\Commands\StoreMonthlyNettProfit::class,
    ];
    
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('parts:precalculate-stats')->dailyAt('00:00');
        $schedule->command('personal-tasks:delete-old')->daily();
        $schedule->command('notifications:cleanup')->weekly();
        $schedule->command('events:delete-old')->daily();
        $schedule->command('shift-schedule:cleanup')->daily();
        $schedule->command('nettprofit:store-monthly')->monthlyOn(date('t'), '23:59');
        $schedule->command('wa:remind')->everyMinute()->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
