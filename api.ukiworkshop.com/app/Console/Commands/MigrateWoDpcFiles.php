<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateWoDpcFiles extends Command
{
    protected $signature = 'migrate:wo-dpc-files';
    protected $description = 'Migrasi file DPC di work_orders ke folder baru sesuai branch';

    public function handle()
    {
        $workOrders = DB::table('work_orders')->whereNotNull('dpc')->where('dpc', '!=', '')->get();
        $migrated = 0;
        foreach ($workOrders as $wo) {
            // Ambil nama file dari URL
            $fileUrl = $wo->dpc;
            $fileName = basename($fileUrl);
            $branchId = $wo->branch_id ?? 1; // default 1 jika tidak ada
            $oldPath = $fileName; // file lama di storage/app/public/
            $newPath = "wo_dpc/{$branchId}/{$fileName}";

            // Cek file lama ada di storage
            if (Storage::disk('public')->exists($oldPath)) {
                // Pindahkan ke folder baru
                Storage::disk('public')->move($oldPath, $newPath);
                // Update database
                DB::table('work_orders')->where('id', $wo->id)->update(['dpc' => $newPath]);
                $this->info("Migrated: {$oldPath} -> {$newPath}");
                $migrated++;
            } else {
                $this->warn("File not found: {$oldPath} (ID: {$wo->id})");
            }
        }
        $this->info("Total migrated: {$migrated}");
    }
}