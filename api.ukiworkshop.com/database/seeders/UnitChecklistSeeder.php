<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UnitChecklist;

class UnitChecklistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        UnitChecklist::truncate();
        UnitChecklist::insert([
            [
                "id" => 1,
                "name" => "Lampu-lampu",
                "parent_id" => 0,
            ],[
                "id" => 2,
                "name" => "Lampu Rem",
                "parent_id" => 1,
            ],[
                "id" => 3,
                "name" => "Lampu Kecil Depan",
                "parent_id" => 1,
            ],[
                "id" => 4,
                "name" => "Lampu Kecil Belakang",
                "parent_id" => 1,
            ],[
                "id" => 5,
                "name" => "Lampu Besar",
                "parent_id" => 1,
            ],[
                "id" => 6,
                "name" => "Lampu Jauh",
                "parent_id" => 1,
            ],[
                "id" => 7,
                "name" => "Lampu Kabut",
                "parent_id" => 1,
            ],[
                "id" => 8,
                "name" => "Lampu Hazard",
                "parent_id" => 1,
            ],[
                "id" => 9,
                "name" => "Lampu Sen Depan",
                "parent_id" => 1,
            ],[
                "id" => 10,
                "name" => "Lampu Sen Belakang",
                "parent_id" => 1,
            ],[
                "id" => 11,
                "name" => "Lampu Kabin",
                "parent_id" => 1,
            ],[
                "id" => 12,
                "name" => "Lampu Inst",
                "parent_id" => 1,
            ],[
                "id" => 13,
                "name" => "Washer & Wiper",
                "parent_id" => 0,
            ],[
                "id" => 14,
                "name" => "Washer FR",
                "parent_id" => 13,
            ],[
                "id" => 15,
                "name" => "Air Washer",
                "parent_id" => 13,
            ],[
                "id" => 16,
                "name" => "Washer RR",
                "parent_id" => 13,
            ],[
                "id" => 17,
                "name" => "Wiper FR",
                "parent_id" => 13,
            ],[
                "id" => 18,
                "name" => "Wiper RR",
                "parent_id" => 13,
            ],[
                "id" => 19,
                "name" => "Mesin",
                "parent_id" => 0,
            ],[
                "id" => 20,
                "name" => "V-Belt",
                "parent_id" => 19,
            ],[
                "id" => 21,
                "name" => "Tutup Radiator",
                "parent_id" => 19,
            ],[
                "id" => 22,
                "name" => "Filter AC",
                "parent_id" => 19,
            ],[
                "id" => 23,
                "name" => "Kondisi Kopling",
                "parent_id" => 19,
            ],[
                "id" => 24,
                "name" => "Air Radiator",
                "parent_id" => 19,
            ],[
                "id" => 25,
                "name" => "ACCU Battery",
                "parent_id" => 19,
            ],[
                "id" => 26,
                "name" => "Kebocoran Oli dan Kebocoran Air Radiator",
                "parent_id" => 0,
            ],[
                "id" => 27,
                "name" => "Kaki - Kaki",
                "parent_id" => 0,
            ],[
                "id" => 28,
                "name" => "Bearing",
                "parent_id" => 27,
            ],[
                "id" => 29,
                "name" => "Rack End RH",
                "parent_id" => 27,
            ],[
                "id" => 30,
                "name" => "Rack End LH",
                "parent_id" => 27,
            ],[
                "id" => 31,
                "name" => "Mounting FR RH",
                "parent_id" => 27,
            ],[
                "id" => 32,
                "name" => "Tie Rod RH",
                "parent_id" => 27,
            ],[
                "id" => 33,
                "name" => "Tie Rod LH",
                "parent_id" => 27,
            ],[
                "id" => 34,
                "name" => "Karet Stabil FR",
                "parent_id" => 27,
            ],[
                "id" => 35,
                "name" => "Mounting FR LH",
                "parent_id" => 27,
            ],[
                "id" => 36,
                "name" => "Link Stabil RH",
                "parent_id" => 27,
            ],[
                "id" => 37,
                "name" => "Link Stabil LH",
                "parent_id" => 27,
            ],[
                "id" => 38,
                "name" => "Lateral",
                "parent_id" => 27,
            ],[
                "id" => 39,
                "name" => "Mounting Trans",
                "parent_id" => 27,
            ],[
                "id" => 40,
                "name" => "Sayap",
                "parent_id" => 27,
            ],[
                "id" => 41,
                "name" => "Shock FR",
                "parent_id" => 27,
            ],[
                "id" => 42,
                "name" => "Shock RR",
                "parent_id" => 27,
            ],[
                "id" => 43,
                "name" => "Kondisi Rem",
                "parent_id" => 0,
            ],[
                "id" => 44,
                "name" => "Kampas Rem Depan",
                "parent_id" => 43,
            ],[
                "id" => 45,
                "name" => "Macet Rem",
                "parent_id" => 43,
            ],[
                "id" => 46,
                "name" => "Minyak Rem",
                "parent_id" => 43,
            ],[
                "id" => 47,
                "name" => "Bunyi Caliper depan",
                "parent_id" => 43,
            ],[
                "id" => 48,
                "name" => "Kabel Rem Tangan",
                "parent_id" => 43,
            ],[
                "id" => 49,
                "name" => "Master Cylinder",
                "parent_id" => 43,
            ],[
                "id" => 50,
                "name" => "Info Perbaikan & Saran Perbaikan",
                "parent_id" => 0,
            ]
        ]);
    }
}
