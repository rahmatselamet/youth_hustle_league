<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OutcomePurpose;

class OutcomePurposeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $outcomes = [
            ['code' => '001', 'name' => 'operasional bengkel'],
            ['code' => '002', 'name' => 'atk'],
            ['code' => '003', 'name' => 'bbm'],
            ['code' => '004', 'name' => 'opex'],
            ['code' => '005', 'name' => 'gaji karyawan'],
            ['code' => '006', 'name' => 'invest bengkel'],
            ['code' => '007', 'name' => 'bonus'],
            ['code' => '008', 'name' => 'kesehatan'],
            ['code' => '009', 'name' => 'thr'],
            ['code' => '010', 'name' => 'kasbon'],
            ['code' => '011', 'name' => 'stooring'],
            ['code' => '012', 'name' => 'opl reimburse'],
            ['code' => '013', 'name' => 'opl'],
            ['code' => '014', 'name' => 'prive'],
        ];

        foreach ($outcomes as $outcomeData) {
            OutcomePurpose::create($outcomeData);
        }
    }
}
