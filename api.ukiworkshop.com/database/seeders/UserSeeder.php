<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::truncate();
        User::create([
            "id" => 1,
            "name" => "Super Admin",
            "email" => "developer@mail.com",
            "phone" => "085726275861",
            "password" => bcrypt('123456'),
            "role_id" => 1,
            "photo" => "",
            "status" => 'aktif'
        ]);
    }
}
