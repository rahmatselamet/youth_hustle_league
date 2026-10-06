<?php

namespace App\Imports;

use App\Models\Part;
use App\Models\PartBranch;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class PartImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        $partsToUpdate = [];
        $partBranchesToUpsert = [];

        foreach ($rows as $row) {
            // Update ke tabel parts (legacy)
            $part = Part::find($row['id']);
            if ($part) {
                $part->barcode = $row['barcode'];
                $part->code = $row['code'];
                $part->part_name = $row['name'];
                $part->hpp = str_replace(".", "", $row['hpp']);
                $part->price = str_replace(".", "", $row['sell_price']);
                $part->price_partshop = str_replace(".", "", $row['partshop_price']);
                $part->price_workshop = str_replace(".", "", $row['workshop_price']);
                $part->maximum_discount = $row['maximum_discount'];
                $part->type_order = $row['type_order'];
                $part->remark = $row['remark'];
                $part->cheaper = $row['cheaper'];
                $part->correction_price = $row['correction_price'];
                $partsToUpdate[] = $part;

                // Tambahan: update unique_parts yang punya part_id ini
                \App\Models\UniquePart::where('part_id', $part->id)
                    ->update([
                        'name' => $row['name'],
                        'code' => $row['code'],
                    ]);
            }

            // Siapkan data untuk upsert ke part_branches
            $branchId = $row['branch_id'] ?? null;
            if ($branchId) {
                $partBranchesToUpsert[] = [
                    'part_id' => $row['id'],
                    'branch_id' => $branchId,
                    'hpp' => str_replace(".", "", $row['hpp']),
                    'price' => str_replace(".", "", $row['sell_price']),
                    'price_partshop' => str_replace(".", "", $row['partshop_price']),
                    'price_workshop' => str_replace(".", "", $row['workshop_price']),
                    'maximum_discount' => $row['maximum_discount'],
                    'type_order' => $row['type_order'],
                    'remark' => $row['remark'],
                    'cheaper' => $row['cheaper'],
                    'location1' => $row['location1'] ?? null,
                    'location2' => $row['location2'] ?? null,
                ];
            }
        }

        // Bulk update parts
        foreach ($partsToUpdate as $part) {
            $part->save();
        }

        // Bulk upsert part_branches per batch (misal 1000 data per batch)
        $batchSize = 1000;
        if (count($partBranchesToUpsert)) {
            foreach (array_chunk($partBranchesToUpsert, $batchSize) as $batch) {
                PartBranch::upsert(
                    $batch,
                    ['part_id', 'branch_id'],
                    [
                        'hpp', 'price', 'price_partshop', 'price_workshop',
                        'maximum_discount', 'type_order', 'remark', 'cheaper',
                        'location1', 'location2'
                    ]
                );
            }
        }
    }
}
