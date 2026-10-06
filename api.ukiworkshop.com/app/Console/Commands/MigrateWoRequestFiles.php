<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateWoRequestFiles extends Command
{
    protected $signature = 'migrate:wo-request-files';
    protected $description = 'Migrasi file image WO Request ke folder baru sesuai branch';

    public function handle()
    {
        $requests = DB::table('work_order_requests')->whereNotNull('image')->where('image', '!=', '')->get();
        $migrated = 0;
        foreach ($requests as $req) {
            // Ambil nama file dari URL
            $fileUrl = $req->image;
            $fileName = basename($fileUrl);
            $branchId = $req->branch_id ?? 1; // default 1 jika tidak ada
            $oldPath = $fileName; // file lama di storage/app/public/
            $newPath = "wo_request/{$branchId}/{$fileName}";

            // Cek file lama ada di storage
            if (Storage::disk('public')->exists($oldPath)) {
                // Pindahkan ke folder baru
                Storage::disk('public')->move($oldPath, $newPath);
                // Update database
                DB::table('work_order_requests')->where('id', $req->id)->update(['image' => $newPath]);
                $this->info("Migrated: {$oldPath} -> {$newPath}");
                $migrated++;
            } else {
                $this->warn("File not found: {$oldPath} (ID: {$req->id})");
            }
        }
        $this->info("Total migrated: {$migrated}");
    }
}