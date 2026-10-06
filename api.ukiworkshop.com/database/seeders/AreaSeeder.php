<?php

namespace Database\Seeders;
use DB;

use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        try {
            
            $path = public_path('sql/area.sql');
            $sql = file_get_contents($path);
            DB::unprepared($sql);
        } catch (\Error $e) {
            var_dump($e);
        }
    }
}