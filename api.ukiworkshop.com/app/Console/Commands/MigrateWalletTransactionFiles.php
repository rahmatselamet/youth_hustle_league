<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateWalletTransactionFiles extends Command
{
    protected $signature = 'migrate:wallet-transaction-files';
    protected $description = 'Migrasi file wallet transaction ke folder baru sesuai branch';

    public function handle()
    {
        $transactions = DB::table('wallet_transactions')->whereNotNull('file')->where('file', '!=', '')->get();
        $migrated = 0;
        foreach ($transactions as $trx) {
            $fileUrl = $trx->file;
            $fileName = basename(parse_url($fileUrl, PHP_URL_PATH) ?: $fileUrl);
            $branchId = $trx->branch_id ?? 1;
            $oldPath = $fileName; // file lama di storage/app/public/
            $newPath = "wallet_transaction/{$branchId}/{$fileName}";

            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->move($oldPath, $newPath);
                DB::table('wallet_transactions')->where('id', $trx->id)->update(['file' => $newPath]);
                $this->info("Migrated: {$oldPath} -> {$newPath}");
                $migrated++;
            } else {
                $this->warn("File not found: {$oldPath} (ID: {$trx->id})");
            }
        }
        $this->info("Total migrated: {$migrated}");
    }
}