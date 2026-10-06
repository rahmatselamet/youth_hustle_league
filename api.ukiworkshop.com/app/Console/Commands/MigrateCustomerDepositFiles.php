<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateCustomerDepositFiles extends Command
{
    protected $signature = 'migrate:customer-deposit-files';
    protected $description = 'Migrasi file customer deposit ke folder baru sesuai branch';

    public function handle()
    {
        $deposits = DB::table('customer_deposits')->whereNotNull('file')->where('file', '!=', '')->get();
        $migrated = 0;
        foreach ($deposits as $deposit) {
            // Ambil nama file dari URL
            $fileUrl = $deposit->file;
            $fileName = basename($fileUrl);
            $branchId = $deposit->branch_id;
            $oldPath = $fileName; // file lama di storage/app/public/
            $newPath = "customer_deposit/{$branchId}/{$fileName}";

            // Cek file lama ada di storage
            if (Storage::disk('public')->exists($oldPath)) {
                // Pindahkan ke folder baru
                Storage::disk('public')->move($oldPath, $newPath);
                // Update database
                DB::table('customer_deposits')->where('id', $deposit->id)->update(['file' => $newPath]);
                $this->info("Migrated: {$oldPath} -> {$newPath}");
                $migrated++;
            } else {
                $this->warn("File not found: {$oldPath} (ID: {$deposit->id})");
            }
        }
        $this->info("Total migrated: {$migrated}");
    }
}