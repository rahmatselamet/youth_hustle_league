<?php

namespace Database\Seeders;
use App\Models\PaymentMethod;

use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        PaymentMethod::truncate();
        PaymentMethod::insert([
            [
                "id" => 1,
                "code" => "01",
                "name" => "Cash",
            ],
            [
                "id" => 2,
                "code" => "02",
                "name" => "Point",
            ],
            [
                "id" => 3,
                "code" => "03",
                "name" => "Transfer Bank",
            ],
            [
                "id" => 4,
                "code" => "04",
                "name" => "Debit Card",
            ],
            [
                "id" => 5,
                "code" => "05",
                "name" => "Credit Card",
            ]
        ]);
    }
}
