<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateModelImages extends Command
{
    protected $signature = 'migrate:model-images';
    protected $description = 'Migrasi file image model ke folder baru sesuai branch';

    public function handle()
    {
        $cars = DB::table('cars')->whereNotNull('image')->where('image', '!=', '')->get();
        $migrated = 0;
        foreach ($cars as $car) {
            // Ambil nama file dari URL
            $fileUrl = $car->image;
            $fileName = basename($fileUrl); // gmax-pu-1724264880.png
            $branchId = $car->branch_id;
            $oldPath = $fileName; // file lama di storage/app/public/
            $newPath = "model/{$branchId}/{$fileName}";

            // Cek file lama ada di storage
            if (Storage::disk('public')->exists($oldPath)) {
                // Pindahkan ke folder baru
                Storage::disk('public')->move($oldPath, $newPath);
                // Update database
                DB::table('cars')->where('id', $car->id)->update(['image' => $newPath]);
                $this->info("Migrated: {$oldPath} -> {$newPath}");
                $migrated++;
            } else {
                $this->warn("File not found: {$oldPath} (ID: {$car->id})");
            }
        }
        $this->info("Total migrated: {$migrated}");
    }
}