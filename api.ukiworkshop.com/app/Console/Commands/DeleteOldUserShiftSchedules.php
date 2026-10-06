<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserShiftSchedule;
use Carbon\Carbon;

class DeleteOldUserShiftSchedules extends Command
{
    protected $signature = 'shift-schedule:cleanup';
    protected $description = 'Delete user shift schedules older than 14 days after end_date';

    public function handle()
    {
        $date = Carbon::now()->subDays(14)->toDateString();
        $count = UserShiftSchedule::where('end_date', '<', $date)->delete();
        $this->info("Deleted $count old user shift schedules.");
    }
}