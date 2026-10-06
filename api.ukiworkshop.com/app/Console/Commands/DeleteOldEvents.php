<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Event;
use Carbon\Carbon;

class DeleteOldEvents extends Command
{
    protected $signature = 'events:delete-old';
    protected $description = 'Delete events older than 30 days from today';

    public function handle()
    {
        $cutoff = Carbon::now()->subDays(30)->toDateString();
        $deleted = Event::where('date', '<', $cutoff)->delete();
        $this->info("Deleted $deleted old events.");
    }
}