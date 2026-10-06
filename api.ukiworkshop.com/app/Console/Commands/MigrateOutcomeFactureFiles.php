<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateOutcomeFactureFiles extends Command
{
    protected $signature = 'migrate:outcome-facture-files';
    protected $description = 'Migrasi file Outcome Facture ke folder baru sesuai branch';

    public function handle()
    {
        $factures = DB::table('outcome_factures')->whereNotNull('file')->where('file', '!=', '')->get();
        $migrated = 0;
        foreach ($factures as $facture) {
            $fileUrl = $facture->file;
            $fileName = basename($fileUrl);
            $branchId = $facture->branch_id ?? 1;
            $oldPath = $fileName; // file lama di storage/app/public/
            $newPath = "outcome_facture/{$branchId}/{$fileName}";

            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->move($oldPath, $newPath);
                DB::table('outcome_factures')->where('id', $facture->id)->update(['file' => $newPath]);
                $this->info("Migrated: {$oldPath} -> {$newPath}");
                $migrated++;
            } else {
                $this->warn("File not found: {$oldPath} (ID: {$facture->id})");
            }
        }
        $this->info("Total migrated: {$migrated}");
    }
}