<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateWoOtherFiles extends Command
{
    protected $signature = 'migrate:wo-other-files';
    protected $description = 'Migrasi file service_history, form_delta, pwc, file_attachment di work_orders ke folder baru sesuai branch';

    public function handle()
    {
        $fields = [
            'service_history' => 'service_history',
            'form_delta' => 'form_delta',
            'pwc' => 'pwc',
            'file_attacment' => 'file_attachment',
        ];

        $workOrders = DB::table('work_orders')->get();
        $migrated = 0;

        foreach ($workOrders as $wo) {
            $branchId = $wo->branch_id ?? 1;
            $updates = [];

            foreach ($fields as $field => $folder) {
                $fileUrl = $wo->$field;
                if ($fileUrl && $fileUrl !== '') {
                    $fileName = basename($fileUrl);
                    $oldPath = $fileName; // file lama di storage/app/public/
                    $newPath = "{$folder}/{$branchId}/{$fileName}";

                    if (Storage::disk('public')->exists($oldPath)) {
                        Storage::disk('public')->move($oldPath, $newPath);
                        $updates[$field] = $newPath;
                        $this->info("Migrated {$field}: {$oldPath} -> {$newPath}");
                        $migrated++;
                    } else {
                        $this->warn("File not found for {$field}: {$oldPath} (WO ID: {$wo->id})");
                    }
                }
            }

            if (!empty($updates)) {
                DB::table('work_orders')->where('id', $wo->id)->update($updates);
            }
        }

        $this->info("Total migrated: {$migrated}");
    }
}