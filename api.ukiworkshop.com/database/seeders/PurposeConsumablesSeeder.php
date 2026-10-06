<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PurposeConsumablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['name' => 'Operational Stall'],
            ['name' => 'Asset'],
            ['name' => 'Private'],
            ['name' => 'Other'],
        ];

        DB::table('purpose_consumables')->insert($data);
    }
}
