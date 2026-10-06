<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateUserPhotoFiles extends Command
{
    protected $signature = 'migrate:user-photo-files';
    protected $description = 'Migrasi file photo user ke folder baru sesuai branch';

    public function handle()
    {
        $users = DB::table('users')->whereNotNull('photo')->where('photo', '!=', '')->get();
        $migrated = 0;
        foreach ($users as $user) {
            $fileUrl = $user->photo;
            $fileName = basename(parse_url($fileUrl, PHP_URL_PATH) ?: $fileUrl);
            $branchId = $user->branch_id ?? 1;
            $oldPath = $fileName; // file lama di storage/app/public/
            $newPath = "user/{$branchId}/{$fileName}";

            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->move($oldPath, $newPath);
                DB::table('users')->where('id', $user->id)->update(['photo' => $newPath]);
                $this->info("Migrated: {$oldPath} -> {$newPath}");
                $migrated++;
            } else {
                $this->warn("File not found: {$oldPath} (ID: {$user->id})");
            }
        }
        $this->info("Total migrated: {$migrated}");
    }
}