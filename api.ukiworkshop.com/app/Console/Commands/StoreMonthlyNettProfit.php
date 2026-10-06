<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Branch;
use App\Models\NettProfit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class StoreMonthlyNettProfit extends Command
{
    // Tambahkan argument year dan month (optional)
    protected $signature = 'nettprofit:store-monthly {year?} {month?}';
    protected $description = 'Store monthly nett profit for each branch at end of month';

    public function handle()
    {
        // Ambil dari argument, jika tidak ada pakai bulan & tahun sekarang
        $year = $this->argument('year') ?? Carbon::now()->year;
        $month = $this->argument('month') ?? Carbon::now()->month;
        $date = Carbon::create($year, $month, 1)->endOfMonth()->format('Y-m-d');

        $branches = Branch::all();

        foreach ($branches as $branch) {
            // Cek jika sudah ada record
            $exists = NettProfit::where('branch_id', $branch->id)
                ->where('date', $date)
                ->exists();

            if ($exists) {
                $this->info("Nett profit for branch {$branch->id} and date {$date} already exists. Skipped.");
                continue;
            }

            // 1. Login ke API
            $loginResponse = Http::post(env('API_REPORT_URL') . '/api/v1/login', [
                'nik' => 'E001', // Ganti dengan NIK user yang valid
                'password' => 'rahmatselamet2121', // Ganti dengan password user yang valid
            ]);

            $token = $loginResponse->json('data.token') ?? null;

            if (!$token) {
                $this->error('Gagal login ke API, cek NIK/password!');
                return;
            }

            // Ambil laba bersih dari API report monthly
            $url = env('API_REPORT_URL') . '/api/v1/report/monthly';
            $response = Http::withToken($token)->get($url, [
                'year' => $year,
                'month' => $month,
                'branch_id' => $branch->id
            ]);
            $data = $response->json('data');
            $laba_bersih = $data['laba_bersih'] ?? 0;
            if ($laba_bersih < 0) {
                $laba_bersih = 0;
            }

            NettProfit::create([
                'branch_id' => $branch->id,
                'date' => $date,
                'amount' => $laba_bersih,
                'status' => 'Not Distributed',
                'has_been_paid' => 0,
                'remaining' => $laba_bersih,
            ]);
            $this->info("Nett profit stored for branch {$branch->id} date {$date} amount {$laba_bersih}");
        }
    }
}