<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Part;
use App\Models\Branch;
use App\Models\Inventory;
use App\Models\PartBranch;

class PrecalculatePartStats extends Command
{
    protected $signature = 'parts:precalculate-stats';
    protected $description = 'Pre-calculate and update part stats for each branch';

    public function handle()
    {
        $branches = Branch::all();
        $this->info('Starting pre-calculate part stats...');

        foreach ($branches as $branch) {
            $this->info("Processing branch: {$branch->name}");

            // Ambil part_id yang ada di inventories untuk branch ini
            $partIds = Inventory::where('branch_id', $branch->id)
                ->distinct()
                ->pluck('part_id');

            $this->info("Total part to process: " . count($partIds));

            foreach ($partIds as $partId) {
                $part = Part::find($partId);
                if (!$part) continue;

                // Set branch_id di request agar perhitungan sesuai branch
                request()->merge(['branch_id' => $branch->id]);

                // Kalkulasi statistik
                $safetyStock = $part->getSafetyStock($partId);
                $rop = $part->getROP($partId, $safetyStock);
                $max = $part->getMax($partId, $part->hpp, $rop, $safetyStock);
                $movingAnalysis = $part->getMovingAnalys($partId);
                $abcRevenue = $part->getSalesWithRankingAndCumulative($partId);
                $abcQuantity = $part->getQuantityWithRankingAndCumulative($partId);

                // Update ke tabel part_branches
                $pb = PartBranch::firstOrCreate([
                    'part_id' => $partId,
                    'branch_id' => $branch->id,
                ]);
                $pb->minimum_stock = round($safetyStock, 0);
                $pb->maximum_stock = round($max['max'], 0);
                $pb->reorder_point = round($rop, 0);
                $pb->stock_level = round($max['stock_level'], 0);
                $pb->moving_analysis = $movingAnalysis;
                $pb->abc_revenue = $abcRevenue;
                $pb->abc_quantity = $abcQuantity;
                $pb->save();
            }
        }

        $this->info('Pre-calculate part stats finished.');
    }
}