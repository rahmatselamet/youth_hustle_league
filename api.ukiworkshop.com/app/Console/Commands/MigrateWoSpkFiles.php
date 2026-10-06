<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateWoSpkFiles extends Command
{
    protected $signature = 'migrate:wo-spk-files';
    protected $description = 'Migrasi file SPK di work_orders ke folder baru sesuai branch';

    public function handle()
    {
        $workOrders = DB::table('work_orders')->whereNotNull('spk')->where('spk', '!=', '')->get();
        $migrated = 0;
        foreach ($workOrders as $wo) {
            $fileUrl = $wo->spk;
            // Ambil nama file dari URL (handle jika spk sudah URL lengkap atau path relatif)
            $fileName = basename(parse_url($fileUrl, PHP_URL_PATH) ?: $fileUrl);
            $branchId = $wo->branch_id ?? 1;
            $oldPath = $fileName; // file lama di storage/app/public/
            $newPath = "wo_facture_recap_spk/{$branchId}/{$fileName}";

            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->move($oldPath, $newPath);
                DB::table('work_orders')->where('id', $wo->id)->update(['spk' => $newPath]);
                $this->info("Migrated: {$oldPath} -> {$newPath}");
                $migrated++;
            } else {
                $this->warn("File not found: {$oldPath} (ID: {$wo->id})");
            }
        }
        $this->info("Total migrated: {$migrated}");
    }
}