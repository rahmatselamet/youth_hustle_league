<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateOutcomeFacturePaymentFiles extends Command
{
    protected $signature = 'migrate:outcome-facture-payment-files';
    protected $description = 'Migrasi file receipt Outcome Facture Payment ke folder baru sesuai branch';

    public function handle()
    {
        $payments = DB::table('outcome_facture_payments')->whereNotNull('payment_detail')->get();
        $migrated = 0;
        foreach ($payments as $payment) {
            $detail = json_decode($payment->payment_detail, true);
            if (!$detail || empty($detail['receipt'])) continue;

            $fileUrl = $detail['receipt'];
            $fileName = basename($fileUrl);
            $branchId = $payment->branch_id ?? 1;
            $oldPath = $fileName; // file lama di storage/app/public/
            $newPath = "outcome_facture_payment/{$branchId}/{$fileName}";

            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->move($oldPath, $newPath);
                // Update JSON di kolom payment_detail
                $detail['receipt'] = $newPath;
                DB::table('outcome_facture_payments')->where('id', $payment->id)->update([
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