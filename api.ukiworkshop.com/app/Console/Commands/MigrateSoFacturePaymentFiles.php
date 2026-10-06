<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateSoFacturePaymentFiles extends Command
{
    protected $signature = 'migrate:so-facture-payment-files';
    protected $description = 'Migrasi file receipt Sales Order Facture Payment dari kolom payment_detail ke folder baru sesuai branch';

    public function handle()
    {
        $payments = DB::table('sales_order_facture_payment')->whereNotNull('payment_detail')->get();
        $migrated = 0;
        foreach ($payments as $payment) {
            $detail = json_decode($payment->payment_detail, true);
            // Cek jika detail kosong atau receipt kosong
            if (!$detail || empty($detail['receipt'])) continue;

            $fileUrl = $detail['receipt'];
            $fileName = basename($fileUrl);
            $branchId = $payment->branch_id ?? 1;
            $oldPath = $fileName;
            $newPath = "sales_order_facture_payment/{$branchId}/{$fileName}";

            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->move($oldPath, $newPath);
                $detail['receipt'] = $newPath;
                DB::table('sales_order_facture_payment')->where('id', $payment->id)->update([
                    'payment_detail' => json_encode($detail)
                ]);
                $this->info("Migrated: {$oldPath} -> {$newPath}");
                $migrated++;
            } else {
                $this->warn("File not found: {$oldPath} (ID: {$payment->id})");
            }
        }
        $this->info("Total migrated: {$migrated}");
    }
}