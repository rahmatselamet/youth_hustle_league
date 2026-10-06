<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateWoSecondPartFiles extends Command
{
    protected $signature = 'migrate:wo-second-part-files';
    protected $description = 'Migrasi file used part image (second part) ke folder baru sesuai branch';

    public function handle()
    {
        $workOrders = DB::table('work_orders')->whereNotNull('files')->where('files', '!=', '')->get();
        $migrated = 0;
        foreach ($workOrders as $wo) {
            // Ambil nama file dari URL
            $fileUrl = $wo->files;
            $fileName = basename($fileUrl);
            $branchId = $wo->branch_id ?? 1; // default 1 jika tidak ada
            $oldPath = $fileName; // file lama di storage/app/public/
            $newPath = "wo_second_part/{$branchId}/{$fileName}";

            // Cek file lama ada di storage
            if (Storage::disk('public')->exists($oldPath)) {
                // Pindahkan ke folder baru
                Storage::disk('public')->move($oldPath, $newPath);
                // Update database
                DB::table('work_orders')->where('id', $wo->id)->update(['files' => $newPath]);
                $this->info("Migrated: {$oldPath} -> {$newPath}");
                $migrated++;
            } else {
                $this->warn("File not found: {$oldPath} (ID: {$wo->id})");
            }
        }
        $this->info("Total migrated: {$migrated}");
    }
}