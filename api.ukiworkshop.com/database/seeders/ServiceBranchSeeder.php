<?php

namespace Database\Seeders;

// untuk tarik data dari tables services ke service_branches
// use Illuminate\Database\Seeder;
// use App\Models\Service;
// use App\Models\ServiceBranch;

// class ServiceBranchSeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      *
//      * @return void
//      */
//     public function run()
//     {
//         // Ambil semua data service yang punya branch_id dan price
//         $services = Service::whereNotNull('branch_id')->whereNotNull('price')->get();

//         foreach ($services as $service) {
//             // Cek jika sudah ada, skip
//             $exists = ServiceBranch::where('service_id', $service->id)
//                 ->where('branch_id', $service->branch_id)
//                 ->first();

//             if (!$exists) {
//                 ServiceBranch::create([
//                     'service_id' => $service->id,
//                     'branch_id' => $service->branch_id,
//                     'price' => $service->price ?? 0,
//                 ]);
//             }
//         }
//     }
// }

// Untuk tarik data dari tabel services ke service_branches branch yang belum
// use Illuminate\Database\Seeder;
// use App\Models\Service;
// use App\Models\ServiceBranch;
// use App\Models\Branch;

// class ServiceBranchSeeder extends Seeder
// {
//     public function run()
//     {
//         $targetBranchId = 2; // Target ke cabang berapa masukan di sini

//         // Ambil flat_rate cabang target
//         $branch = Branch::find($targetBranchId);
//         $flatRate = $branch ? $branch->flat_rate : 0;

//         // Ambil semua service
//         $services = Service::all();

//         foreach ($services as $service) {
//             // Cek jika sudah ada di branch_id target, skip
//             $exists = ServiceBranch::where('service_id', $service->id)
//                 ->where('branch_id', $targetBranchId)
//                 ->first();

//             if (!$exists) {
//                 $price = round($service->service_time * $flatRate);

//                 ServiceBranch::create([
//                     'service_id' => $service->id,
//                     'branch_id' => $targetBranchId,
//                     'price' => $price,
//                 ]);
//             }
//         }
//     }
// }

// Untuk tarik data dari tabel services ke service_branches dari branch tertentu, sub_division_id 309 tidak perlu diubah
use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\ServiceBranch;
use App\Models\Branch;

class ServiceBranchSeeder extends Seeder
{
    public function run()
    {
        $sourceBranchId = 1; // Sumber
        $targetBranchId = 2; // Target

        $targetBranch = Branch::find($targetBranchId);
        $flatRate = $targetBranch ? $targetBranch->flat_rate : 0;

        // Ambil semua service dari branch_id sumber
        $services = Service::where('branch_id', $sourceBranchId)->get();

        foreach ($services as $service) {
            // Cek jika sudah ada di branch_id target, skip
            $exists = ServiceBranch::where('service_id', $service->id)
                ->where('branch_id', $targetBranchId)
                ->first();

            if (!$exists) {
                // Jika sub_division_id = 309, price sama dengan sumber
                if ($service->sub_division_id == 309) {
                    $price = $service->price;
                } else {
                    $price = round($service->service_time * $flatRate);
                }

                ServiceBranch::create([
                    'service_id' => $service->id,
                    'branch_id' => $targetBranchId,
                    'price' => $price,
                ]);
            }
        }
    }
}