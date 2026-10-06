<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PersonalTask;
use Carbon\Carbon;

// class DeleteOldPersonalTasks extends Command
// {
//     protected $signature = 'personal-tasks:delete-old';
//     protected $description = 'Delete personal tasks 14 days after deadline';

//     public function handle()
//     {
//         $date = Carbon::now()->subDays(14);
//         $deleted = PersonalTask::whereNotNull('deadline')
//             ->where('deadline', '<', $date)
//             ->delete();

//         $this->info("Deleted $deleted old personal tasks.");
//     }
// }

class DeleteOldPersonalTasks extends Command
{
    protected $signature = 'personal-tasks:delete-old';
    protected $description = 'Delete personal tasks 14 days after deadline, or 6 days after completed';

    public function handle()
    {
        $now = Carbon::now();

        // 1. Hapus task completed > 6 hari dari updated_at
        $completedDate = $now->copy()->subDays(6);
        $deletedCompleted = PersonalTask::where('completed', true)
            ->where('updated_at', '<', $completedDate)
            ->delete();

        // 2. Hapus task belum completed, deadline lewat 14 hari
        $deadlineDate = $now->copy()->subDays(14);
        $deletedDeadline = PersonalTask::where('completed', false)
            ->whereNotNull('deadline')
            ->where('deadline', '<', $deadlineDate)
            ->delete();

        $this->info("Deleted $deletedCompleted completed tasks (6 days after completed).");
        $this->info("Deleted $deletedDeadline tasks (14 days after deadline).");
    }
}