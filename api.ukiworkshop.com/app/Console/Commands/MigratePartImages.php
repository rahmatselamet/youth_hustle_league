<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigratePartImages extends Command
{
    protected $signature = 'migrate:part-images';
    protected $description = 'Migrasi file photo part ke folder baru sesuai branch';

    public function handle()
    {
        $parts = DB::table('parts')->whereNotNull('photo')->where('photo', '!=', '')->get();
        $migrated = 0;
        foreach ($parts as $part) {
            // Ambil nama file dari URL
            $fileUrl = $part->photo;
            $fileName = basename($fileUrl);
            $branchId = $part->branch_id;
            $oldPath = $fileName; // file lama di storage/app/public/
            $newPath = "part/{$branchId}/{$fileName}";

            // Cek file lama ada di storage
            if (Storage::disk('public')->exists($oldPath)) {
                // Pindahkan ke folder baru
                Storage::disk('public')->move($oldPath, $newPath);
                // Update database
                DB::table('parts')->where('id', $part->id)->update(['photo' => $newPath]);
                $this->info("Migrated: {$oldPath} -> {$newPath}");
                $migrated++;
            } else {
                $this->warn("File not found: {$oldPath} (ID: {$part->id})");
            }
        }
        $this->info("Total migrated: {$migrated}");
    }
}