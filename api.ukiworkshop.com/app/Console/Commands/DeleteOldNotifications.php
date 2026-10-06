<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Notification;
use Carbon\Carbon;

class DeleteOldNotifications extends Command
{
    protected $signature = 'notifications:cleanup';
    protected $description = 'Delete notifications older than 7 days';

    public function handle()
    {
        $count = Notification::where('created_at', '<', Carbon::now()->subDays(7))->delete();
        $this->info("Deleted $count old notifications.");
    }
}