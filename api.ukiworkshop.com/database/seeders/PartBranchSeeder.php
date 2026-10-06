<?php

// untuk tarik data semua dari tabel parts ke part_branches
// namespace Database\Seeders;

// use Illuminate\Database\Seeder;
// use App\Models\Part;
// use App\Models\PartBranch;

// class PartBranchSeeder extends Seeder
// {
//     public function run()
//     {
//         // Ambil semua data part yang punya branch_id
//         $parts = Part::whereNotNull('branch_id')->get();

//         foreach ($parts as $part) {
//             // Cek jika sudah ada, skip
//             $exists = PartBranch::where('part_id', $part->id)
//                 ->where('branch_id', $part->branch_id)
//                 ->first();

//             if (!$exists) {
//                 PartBranch::create([
//                     'part_id' => $part->id,
//                     'branch_id' => $part->branch_id,
//                     'hpp' => $part->hpp ?? 0,
//                     'price' => $part->price ?? 0,
//                     'price_partshop' => $part->price_partshop ?? 0,
//                     'price_workshop' => $part->price_workshop ?? 0,
//                     'maximum_discount' => $part->maximum_discount ?? 0,
//                     'type_order' => $part->type_order ?? null,
//                     'remark' => $part->remark ?? null,
//                     'cheaper' => $part->cheaper ?? null,
//                     'location1' => $part->location1 ?? null,
//                     'location2' => $part->location2 ?? null,
//                 ]);
//             }
//         }
//     }
// }


// untuk tarik data beberapa branch sekaligus
// namespace Database\Seeders;

// use Illuminate\Database\Seeder;
// use App\Models\Part;
// use App\Models\PartBranch;

// class PartBranchSeeder extends Seeder
// {
//     public function run()
//     {
//         // Daftar branch_id yang ingin di-copy
//         $targetBranchIds = [2, 3, 5];

//         // Ambil semua data part
//         $parts = Part::all();

//         foreach ($parts as $part) {
//             foreach ($targetBranchIds as $branchId) {
//                 // Cek jika sudah ada, skip
//                 $exists = PartBranch::where('part_id', $part->id)
//                     ->where('branch_id', $branchId)
//                     ->first();

//                 if (!$exists) {
//                     PartBranch::create([
//                         'part_id' => $part->id,
//                         'branch_id' => $branchId,
//                         'hpp' => $part->hpp ?? 0,
//                         'price' => $part->price ?? 0,
//                         'price_partshop' => $part->price_partshop ?? 0,
//                         'price_workshop' => $part->price_workshop ?? 0,
//                         'maximum_discount' => $part->maximum_discount ?? 0,
//                         'type_order' => $part->type_order ?? null,
//                         'remark' => $part->remark ?? null,
//                         'cheaper' => $part->cheaper ?? null,
//                         'location1' => $part->location1 ?? null,
//                         'location2' => $part->location2 ?? null,
//                     ]);
//                 }
//             }
//         }
//     }
// }


// untuk tarik data hanya ke satu branch tertentu
// namespace Database\Seeders;

// use Illuminate\Database\Seeder;
// use App\Models\Part;
// use App\Models\PartBranch;

// class PartBranchSeeder extends Seeder
// {
//     public function run()
//     {
//         $targetBranchId = 2; // hanya untuk branch_id 2

//         $parts = Part::all();

//         foreach ($parts as $part) {
//             // Cek jika sudah ada, skip
//             $exists = PartBranch::where('part_id', $part->id)
//                 ->where('branch_id', $targetBranchId)
//                 ->first();

//             if (!$exists) {
//                 PartBranch::create([
//                     'part_id' => $part->id,
//                     'branch_id' => $targetBranchId,
//                     'hpp' => $part->hpp ?? 0,
//                     'price' => $part->price ?? 0,
//                     'price_partshop' => $part->price_partshop ?? 0,
//                     'price_workshop' => $part->price_workshop ?? 0,
//                     'maximum_discount' => $part->maximum_discount ?? 0,
//                     'type_order' => $part->type_order ?? null,
//                     'remark' => $part->remark ?? null,
//                     'cheaper' => $part->cheaper ?? null,
//                     'location1' => $part->location1 ?? null,
//                     'location2' => $part->location2 ?? null,
//                 ]);
//             }
//         }
//     }
// }

// jika hanya ingin ambil data branch tertentu dan diubah menjadi branch_id lainnya
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Part;
use App\Models\PartBranch;

class PartBranchSeeder extends Seeder
{
    public function run()
    {
        $sourceBranchId = 1; // ambil dari parts.branch_id = 1
        $targetBranchId = 2; // simpan ke part_branches.branch_id = 2

        // Ambil semua part yang branch_id = 1
        $parts = Part::where('branch_id', $sourceBranchId)->get();

        foreach ($parts as $part) {
            // Cek jika sudah ada, skip
            $exists = PartBranch::where('part_id', $part->id)
                ->where('branch_id', $targetBranchId)
                ->first();

            if (!$exists) {
                PartBranch::create([
                    'part_id' => $part->id,
                    'branch_id' => $targetBranchId,
                    'hpp' => $part->hpp ?? 0,
                    'price' => $part->price ?? 0,
                    'price_partshop' => $part->price_partshop ?? 0,
                    'price_workshop' => $part->price_workshop ?? 0,
                    'maximum_discount' => $part->maximum_discount ?? 0,
                    'type_order' => $part->type_order ?? null,
                    'remark' => $part->remark ?? null,
                    'cheaper' => $part->cheaper ?? null,
                    'location1' => $part->location1 ?? null,
                    'location2' => $part->location2 ?? null,
                ]);
            }
        }
    }
}