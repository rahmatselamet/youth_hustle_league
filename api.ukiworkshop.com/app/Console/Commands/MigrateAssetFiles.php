<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateAssetFiles extends Command
{
    protected $signature = 'migrate:asset-files';
    protected $description = 'Migrasi file photo asset ke folder baru sesuai branch';

    public function handle()
    {
        $assets = DB::table('assets')->whereNotNull('photo')->where('photo', '!=', '')->get();
        $migrated = 0;
        foreach ($assets as $asset) {
            $fileUrl = $asset->photo;
            $fileName = basename(parse_url($fileUrl, PHP_URL_PATH) ?: $fileUrl);
            $branchId = $asset->branch_id ?? 1;
            $oldPath = $fileName;
            $newPath = "asset/{$branchId}/{$fileName}";

            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->move($oldPath, $newPath);
                DB::table('assets')->where('id', $asset->id)->update(['photo' => $newPath]);
                $this->info("Migrated: {$oldPath} -> {$newPath}");
                $migrated++;
            } else {
                $this->warn("File not found: {$oldPath} (ID: {$asset->id})");
            }
        }
        $this->info("Total migrated: {$migrated}");
    }
}