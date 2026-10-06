<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigratePoFacturePaymentFiles extends Command
{
    protected $signature = 'migrate:po-facture-payment-files';
    protected $description = 'Migrasi file receipt PO Facture Payment ke folder baru sesuai branch';

    public function handle()
    {
        $payments = DB::table('purchase_order_facture_payments')->whereNotNull('receipt')->where('receipt', '!=', '')->get();
        $migrated = 0;
        foreach ($payments as $payment) {
            $fileUrl = $payment->receipt;
            $fileName = basename($fileUrl);
            $branchId = $payment->branch_id ?? 1;
            $oldPath = $fileName; // file lama di storage/app/public/
            $newPath = "purchase_order_facture_payment/{$branchId}/{$fileName}";

            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->move($oldPath, $newPath);
                DB::table('purchase_order_facture_payments')->where('id', $payment->id)->update(['receipt' => $newPath]);
                $this->info("Migrated: {$oldPath} -> {$newPath}");
                $migrated++;
            } else {
                $this->warn("File not found: {$oldPath} (ID: {$payment->id})");
            }
        }
        $this->info("Total migrated: {$migrated}");
    }
}