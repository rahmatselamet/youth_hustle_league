<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Branch;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Part extends Model
{
    use HasFactory;

    protected $table = 'parts';

    protected $fillable = [
        'code',
        'barcode',
        'merk',
        'hpp',
        'part_name',
        'length',
        'width',
        'height',
        'division_id',
        'sub_division_id',
        'brand_id',
        'grade',
        'on_hand',
        'price',
        'price_partshop',
        'price_workshop',
        'maximum_discount',
        'minimum_stock',
        'maximum_stock',
        'unit',
        'weight',
        'location1',
        'location2',
        'supplier',
        'photo',
        'branch_id',
        'type_order',
        'remark',
        'cheaper',
        'reorder_point',
        'stock_level',
        'moving_analysis',
        'abc_revenue',
        'abc_quantity',
        'follow_up',
        'follow_up_after',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['status_stock', 'stock', 'has_other_branch_stock'];



    protected function getStatusStockAttribute()
    {
        return ($this->stock > 0) ? 'ready' : 'out of stock';
    }

    /**
     * Get the models for the part.
     */
    public function models(): HasMany
    {
        return $this->hasMany(PartModel::class, 'part_id')->with('brand')->orderBy("brand_id", "asc");
    }

    /**
     * Get the division for the division_id.
     */
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    /**
     * Get the sub_division for the sub_division_id.
     */
    public function subDivision(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'sub_division_id');
    }

    /**
     * Get the branch for the branch_id.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    /**
     * Get the brand for the brand_id.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    /**
     * Get the purchase order items for the part.
     */
    public function purchaseOrderItems(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class, 'part_id');
    }

    //relation to inventory
    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class, 'part_id');
    }

    public function stockOpnameChecklists(): HasMany
    {
        return $this->hasMany(PartStockOpnameChecklist::class, 'part_id');
    }

    public function partReportChecklists(): HasMany
    {
        return $this->hasMany(PartReportChecklist::class, 'part_id');
    }

    public function partPurchaseOrderChecklists(): HasMany
    {
        return $this->hasMany(PartPurchaseOrderChecklist::class, 'part_id');
    }



    public function scopeOrder($query, $request)
    {
        if (isValidReq($request, 'orderby') && isValidReq($request, 'sort')) {
            return $query->orderby($request->orderby, $request->sort);
        }
    }
    protected function getStockAttribute()
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        return Inventory::getInventoryDataByPartId($this->id, $branchId);
    }
    public function scopeFilter($query, $request)
    {
        if (isValidReq($request, 'key')) {
            $query->where(function ($sub) use ($request) {
                $sub->orWhere("code", "ilike", '%' . $request->key . '%')
                    ->orWhere("part_name", "ilike", '%' . $request->key . '%')
                    ->orWhere("merk", "ilike", '%' . $request->key . '%')
                    ->orWhere("barcode", "ilike", '%' . $request->key . '%')
                    ->orWhereHas('uniqueParts', function($q) use ($request) {
                        $q->where('other_name', 'ilike', '%' . $request->key . '%');
                    });
            });
        }

        // if (isValidReq($request, 'on_hand')) {
        //     if ($request->on_hand == 'true') {
        //         $query->join('inventories', 'inventories.part_id', '=', 'parts.id')
        //             ->select('parts.*')
        //             ->selectRaw("SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END) as current_stock")
        //             ->groupBy('parts.id')
        //             ->havingRaw('SUM(CASE WHEN inventories.type = \'D\' THEN inventories.qty WHEN inventories.type = \'K\' THEN -inventories.qty ELSE 0 END) > 0');
        //     }
        // }

        if (isValidReq($request, 'part_name')) {
            $query->where("part_name", "ilike", '%' . $request->part_name . '%');
        }

        if (isValidReq($request, 'part_code')) {
            $query->where("code", "ilike", '%' . $request->part_code . '%');
        }

        if (isValidReq($request, 'barcode')) {
            $query->where("barcode", $request->barcode);
        }

        if (isValidReq($request, 'division_id')) {
            $query->where("division_id", $request->division_id);
        }
        if (isValidReq($request, 'sub_division_id')) {
            $query->where("sub_division_id", $request->sub_division_id);
        }
        // if (isValidReq($request, 'branch_id')) {
        //     $query->where("parts.branch_id", $request->branch_id);
        // }

        if (isValidReq($request, 'branch_id')) {
            $query->whereHas('partBranches', function($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            });
        }

        if (isValidReq($request, 'brand_id')) {
            $query->whereHas('models', function ($q) use ($request) {
                $q->where('brand_id', $request->brand_id);
            });
            //->orWhereDoesntHave('models');
        }

        if (isValidReq($request, 'merk')) {
            $query->where('merk', 'ilike', '%' . $request->merk . '%');
        }

        if (isValidReq($request, 'follow_up')) {
            $query->where('follow_up', filter_var($request->follow_up, FILTER_VALIDATE_BOOLEAN));
        }



        if (isValidReq($request, 'model_id')) {
            $query->where(function ($sub) use ($request) {
                $sub->whereHas('models', function ($q) use ($request) {
                    $q->where('model_id', $request->model_id);
                });
                //->orWhereDoesntHave('models');
            });
        }
    }

    public function getPhotoAttribute($value)
    {
        if ($value) {
            // return asset('storage/' . getOriginalName($value));
            return asset('storage/' . $value);
        } else {
            return "https://www.gravatar.com/avatar/" . md5($this->code) . ".jpg";
        }
    }

    public function getDistributionNormal($value)
    {
        // Mencari nilai 'value' yang mendekati
        $distributionNormal = DistributionNormal::orderByRaw('ABS(value - ?)', [$value])
            ->first();

        return $distributionNormal;
    }


    protected static function boot()
    {
        parent::boot();

        static::retrieved(function ($model) {});
    }

    public function scopeWithCalculations($query)
    {
        return $query->with('calculations');
    }

    public function getCalculationsAttribute()
    {
        $safetyStock = $this->getSafetyStock($this->id);
        $rop = $this->getROP($this->id, $safetyStock);

        $this->attributes['getSafetyStock'] = round($safetyStock, 0);
        $this->attributes['getROP'] = round($rop, 0);

        $getMax = $this->getMax($this->id, $this->hpp, $rop, $safetyStock);
        $this->attributes['getMax'] = round($getMax['max'], 0);
        $this->attributes['stock_levels'] = round($getMax['stock_level'], 0);
        $this->attributes['f_order'] = round($getMax['f_order'], 0);

        $this->attributes['partData'] = $this->getSalesWithRankingAndCumulative($this->id);
        $this->attributes['partDataQuantity'] = $this->getQuantityWithRankingAndCumulative($this->id);
        $this->attributes['moving_analysis'] = $this->getMovingAnalys($this->id);
    }



    public function getSalesByPart($partId)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);

        $sales = SalesOrderFactureItem::whereHas('parts', function ($query) use ($partId) {
                $query->where('id', $partId);
            })
            ->join('sales_order_factures', 'sales_order_factures.id', '=', 'sales_order_facture_items.sales_order_facture_id')
            ->where('sales_order_factures.status', '!=', 'cancel')
            ->when($branchId, function($q) use ($branchId) {
                $q->where('sales_order_factures.branch_id', $branchId);
            })
            ->sum('qty');


        $purchase = WorkOrderFacturePart::whereHas('part', function ($query) use ($partId) {
            $query->where('id', $partId);
        })
            ->join('work_order_factures', 'work_order_factures.id', '=', 'work_order_facture_parts.work_order_facture_id')
            ->join('work_orders', 'work_orders.id', '=', 'work_order_factures.work_order_id')
            ->where('work_order_factures.status', '!=', 'cancel')
            ->where('work_orders.partman_status', '=', 'done')
            ->when($branchId, function($q) use ($branchId) {
                $q->where('work_order_factures.branch_id', $branchId);
            })
            ->sum('qty');

        return $sales + $purchase;
    }

    public function getSalesMonthByPart($partId)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);

        // Inisialisasi bulan dari Agustus 2024 sampai bulan saat ini
        $startMonth = Carbon::create(2024, 8, 1);
        $endMonth = Carbon::now()->startOfMonth(); // Sampai bulan ini

        $months = [];
        while ($startMonth->lte($endMonth)) {
            $months[] = $startMonth->format('Y-m'); // Format: "8 => 2024-08"
            $startMonth->addMonth();
        }

        // Query penjualan
        $sales = SalesOrderFactureItem::join('sales_order_factures', 'sales_order_factures.id', '=', 'sales_order_facture_items.sales_order_facture_id')
            ->join('parts', 'parts.id', '=', 'sales_order_facture_items.part_id')
            ->where('parts.id', $partId)
            ->where('sales_order_factures.status', '!=', 'cancel')
            ->when($branchId, function($q) use ($branchId) {
                $q->where('sales_order_factures.branch_id', $branchId);
            })
            ->selectRaw('EXTRACT(MONTH FROM sales_order_factures.date) as month, EXTRACT(YEAR FROM sales_order_factures.date) as year, SUM(sales_order_facture_items.qty) as total_sales')
            ->groupByRaw('EXTRACT(MONTH FROM sales_order_factures.date), EXTRACT(YEAR FROM sales_order_factures.date)');

        // Query pembelian
        $purchase = WorkOrderFacturePart::join('work_order_factures', 'work_order_factures.id', '=', 'work_order_facture_parts.work_order_facture_id')
            ->join('parts', 'parts.id', '=', 'work_order_facture_parts.part_id')
            ->join('work_orders', 'work_orders.id', '=', 'work_order_factures.work_order_id')
            ->where('parts.id', $partId)
            ->where('work_order_factures.status', '!=', 'cancel')
            ->where('work_orders.partman_status', '=', 'done')
            ->when($branchId, function($q) use ($branchId) {
                $q->where('work_order_factures.branch_id', $branchId);
            })
            ->selectRaw('EXTRACT(MONTH FROM work_order_factures.date) as month, EXTRACT(YEAR FROM work_order_factures.date) as year, SUM(work_order_facture_parts.qty) as total_purchase')
            ->groupByRaw('EXTRACT(MONTH FROM work_order_factures.date), EXTRACT(YEAR FROM work_order_factures.date)');

        // Gabungkan data penjualan dan pembelian
        $combinedData = DB::query()
            ->fromSub(function ($query) use ($sales, $purchase) {
                $query->selectRaw('month, year, total_sales, 0 as total_purchase')
                    ->from(DB::raw("({$sales->toSql()}) as q1"))
                    ->mergeBindings($sales->getQuery())
                    ->unionAll(
                        DB::table(DB::raw("({$purchase->toSql()}) as q2"))
                            ->mergeBindings($purchase->getQuery())
                            ->selectRaw('month, year, 0 as total_sales, total_purchase')
                    );
            }, 'sub_query')
            ->selectRaw('month, year, SUM(total_sales) as total_sales, SUM(total_purchase) as total_purchase')
            ->groupBy('month', 'year')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->mapWithKeys(function ($item) {
                return [($item->year . '-' . ($item->month < 10 ? '0' . $item->month : $item->month)) => $item];
            });


        // Rekapitulasi dengan bulan kosong diisi 0
        $result = collect($months)->map(function ($yearMonth, $month) use ($combinedData) {

            return [
                'month' => $yearMonth,
                'total_sales' => $combinedData[$yearMonth]->total_sales ?? 0,
                'total_purchase' => $combinedData[$yearMonth]->total_purchase ?? 0,
            ];
        });

        // Output akhir
        return $result;
    }


    public function getMovingAnalys($partId)
    {
        $montSales = self::getSalesMonthByPart($partId);


        $data = [];

        foreach ($montSales as $item) {
            if ($item['total_sales'] > 0 || $item['total_purchase'] > 0) {
                array_push($data, 1);
            }
        }



        $sumArray = array_sum($data);


        if ($sumArray > 0) {

            $monthPassed = getMonthThatHavePassed() + 1;


            $movingAnalys =  $sumArray / $monthPassed * 100;



            if ($movingAnalys >= 90) {
                return "Fast moving";
            } elseif ($movingAnalys >= 50) {
                return "Medium moving";
            } else if ($movingAnalys >= 10) {
                return "Slow moving";
            } else {
                return "Death stock";
            }
        } else {
            return "Death stock";
        }
    }

    public function getRecycleStock($partId)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);

        // Ambil semua record berdasarkan part_id dan tahun tertentu
        $recycleCount = Inventory::selectRaw("
            inventories.part_id,
                SUM(
                    CASE
                        WHEN inventories.type = 'D' THEN inventories.qty
                        WHEN inventories.type = 'K' THEN -inventories.qty
                        ELSE 0
                    END
                ) OVER (ORDER BY inventories.created_at) as cumulative_stock
            ")
            ->where('part_id', $partId)
            ->when($branchId, function($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            })
            ->get();

        $recycle = 0;
        $lastStock = null;

        foreach ($recycleCount as $item) {
            if ($item->cumulative_stock == 0 && $lastStock !== 0) {
                $recycle++;
            }
            $lastStock = $item->cumulative_stock;
        }

        return $recycle;
    }


    public function getSafetyStock($partId)
    {
        $recycleStock = $this->getRecycleStock($partId);

        $demand = $this->getSalesByPart($partId);


        if ($demand > 0) {
            $z = 1 - ($recycleStock / $demand);
            if ($z > 0) {
                $safetyStock = $this->getDistributionNormal($z);
                $z = $safetyStock->field_x + $safetyStock->field_y;


                $dataPerMonth = [];
                foreach ($this->getSalesMonthByPart($partId) as $item) {
                    array_push($dataPerMonth, $item['total_sales'] + $item['total_purchase']);
                }

                try {
                    $stdDev = getStdev($dataPerMonth);

                    $leadTimeDays = $this->getAverageLeadTimeDays($partId);
                    $sqrt = sqrt($leadTimeDays);
                    $sd = $stdDev * $sqrt;
                    $safetyStock = $z * $sd;


                    return $safetyStock;
                } catch (\Throwable $th) {
                    return 0;
                }
            }
        } else {
            return 0;
        }
    }

    public function getROP($partId, $safetyStock)
    {
        // if ($safetyStock < 1) {
        //     return 0;
        // } else {
        $daysPassed = getDaysThatHavePassed();
        $demand = $this->getSalesByPart($partId);
        $dpd = $demand / $daysPassed;
        $leadTimeDays = $this->getAverageLeadTimeDays($partId);
        $ROP = ($dpd * $leadTimeDays) + $safetyStock;
        return $ROP;
        // }
    }

    public function getMax($partId, $basePrice, $rop, $safetyStock)
    {
        if ($safetyStock > 0) {
            $total = $this->getSalesByPart($partId);
            $demand = $total * 2;

            // Cek basePrice agar tidak menyebabkan pembagian oleh nol
            $basePrices = $basePrice > 0 ? $basePrice * 0.10 : 0;

            if ($basePrice > 0) {
                $demand = $demand * $basePrices;
                $demand = sqrt($demand / ($basePrice * 0.02));
            } else {
                $demand = 0;
            }

            $max = $demand + $rop;

            // Pastikan demand tidak nol untuk menghindari division by zero
            $fOrder = $demand > 0 ? $total / $demand : 0;

            $dataPerMonth = [];

            foreach ($this->getSalesMonthByPart($partId) as $item) {
                array_push($dataPerMonth, $item['total_sales'] + $item['total_purchase']);
            }

            $average = count($dataPerMonth) > 0 ? array_sum($dataPerMonth) / count($dataPerMonth) : 0;

            // Pastikan safetyStock tidak nol untuk menghindari division by zero
            $stockLevel = $safetyStock > 0 ? $average * (1.5 + ($demand / $safetyStock)) : 0;

            $result = [
                'max' => $max,
                'stock_level' => $stockLevel,
                'f_order' => $fOrder,
            ];

            return $result;
        } else {
            return [
                'max' => 0,
                'stock_level' => 0,
                'f_order' => 0,
            ];
        }
    }


    public function getSalesWithRankingAndCumulative($partId)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);

        $totalSales = DB::table('work_order_facture_parts')
            ->join('work_order_factures', 'work_order_factures.id', '=', 'work_order_facture_parts.work_order_facture_id')
            ->when($branchId, function($q) use ($branchId) {
                $q->where('work_order_factures.branch_id', $branchId);
            })
            // ->sum('subtotal');
            ->sum('work_order_facture_parts.subtotal');

        $totalSalesSO = DB::table('sales_order_facture_items')
            ->join('sales_order_factures', 'sales_order_factures.id', '=', 'sales_order_facture_items.sales_order_facture_id')
            ->when($branchId, function($q) use ($branchId) {
                $q->where('sales_order_factures.branch_id', $branchId);
            })
            // ->sum('subtotal');
            ->sum('sales_order_facture_items.subtotal');

        $totalSales = $totalSales + $totalSalesSO;

        // $salesByPart = DB::table('work_order_facture_parts')
        //     ->select('part_id', DB::raw('SUM(subtotal) as total_sales'))
        //     ->groupBy('part_id')
        //     ->unionAll(
        //         DB::table('sales_order_facture_items')
        //             ->select('part_id', DB::raw('SUM(subtotal) as total_sales'))
        //             ->groupBy('part_id')
        //     )
        //     ->get()
        //     ->groupBy('part_id')
        //     ->map(function ($group) {
        //         return (object)[
        //             'part_id' => $group->first()->part_id,
        //             'total_sales' => $group->sum('total_sales')
        //         ];
        //     })
        //     ->values();

        $salesByPart = DB::table('work_order_facture_parts')
            ->join('work_order_factures', 'work_order_factures.id', '=', 'work_order_facture_parts.work_order_facture_id')
            ->select('work_order_facture_parts.part_id', DB::raw('SUM(work_order_facture_parts.subtotal) as total_sales'))
            ->when($branchId, function($q) use ($branchId) {
                $q->where('work_order_factures.branch_id', $branchId);
            })
            ->groupBy('work_order_facture_parts.part_id')
            ->unionAll(
                DB::table('sales_order_facture_items')
                    ->join('sales_order_factures', 'sales_order_factures.id', '=', 'sales_order_facture_items.sales_order_facture_id')
                    ->select('sales_order_facture_items.part_id', DB::raw('SUM(sales_order_facture_items.subtotal) as total_sales'))
                    ->when($branchId, function($q) use ($branchId) {
                        $q->where('sales_order_factures.branch_id', $branchId);
                    })
                    ->groupBy('sales_order_facture_items.part_id')
            )
            ->get()
            ->groupBy('part_id')
            ->map(function ($group) {
                return (object)[
                    'part_id' => $group->first()->part_id,
                    'total_sales' => $group->sum('total_sales')
                ];
            })
            ->values();

        // Hitung persentase dan urutkan
        $salesWithPercentage = $salesByPart->map(function ($item) use ($totalSales) {
            $item->percentage = ($item->total_sales / $totalSales) * 100;
            return $item;
        })->sortByDesc('percentage')->values();


        // Variabel untuk menyimpan persentase kumulatif
        $cumulative = 0;

        // Tambahkan ranking dan persentase kumulatif
        $salesWithRankingAndCumulative = $salesWithPercentage->map(function ($item, $index) use (&$cumulative) {
            $item->ranking = $index + 1; // Tambahkan ranking

            // Jika ini bukan item pertama, tambahkan kumulatif dari data sebelumnya
            if ($index > 0) {
                $cumulative += $item->percentage;
            } else {
                $cumulative = $item->percentage;
            }

            // Tambahkan kolom persentase kumulatif
            $item->cumulative_percentage = $cumulative;

            return $item;
        });

        // Cari berdasarkan part_id
        $partData = $salesWithRankingAndCumulative->first(function ($item) use ($partId) {
            return $item->part_id == $partId;
        });

        if (!$partData) {
            return "C";
        }

        if ($partData->cumulative_percentage < 80) {
            $grade = "A";
        } elseif ($partData->cumulative_percentage < 95) {
            $grade = "B";
        } else {
            $grade = "C";
        }

        return $grade;
    }

    public function getQuantityWithRankingAndCumulative($partId)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);

        $totalSales = DB::table('work_order_facture_parts')
            ->join('work_order_factures', 'work_order_factures.id', '=', 'work_order_facture_parts.work_order_facture_id')
            ->when($branchId, function($q) use ($branchId) {
                $q->where('work_order_factures.branch_id', $branchId);
            })
            ->count();

        $totalSalesSO = DB::table('sales_order_facture_items')
            ->join('sales_order_factures', 'sales_order_factures.id', '=', 'sales_order_facture_items.sales_order_facture_id')
            ->when($branchId, function($q) use ($branchId) {
                $q->where('sales_order_factures.branch_id', $branchId);
            })
            ->count();

        $totalSales = $totalSales + $totalSalesSO;

        // $salesByPart = DB::table('work_order_facture_parts')
        //     ->select('part_id', DB::raw('COUNT(*) as total_sales'))
        //     ->groupBy('part_id')
        //     ->unionAll(
        //         DB::table('sales_order_facture_items')
        //             ->select('part_id', DB::raw('COUNT(*) as total_sales'))
        //             ->groupBy('part_id')
        //     )
        //     ->get()
        //     ->groupBy('part_id')
        //     ->map(function ($group) {
        //         return (object)[
        //             'part_id' => $group->first()->part_id,
        //             'total_sales' => $group->sum('total_sales')
        //         ];
        //     })
        //     ->values();

        $salesByPart = DB::table('work_order_facture_parts')
            ->join('work_order_factures', 'work_order_factures.id', '=', 'work_order_facture_parts.work_order_facture_id')
            ->select('work_order_facture_parts.part_id', DB::raw('COUNT(*) as total_sales'))
            ->when($branchId, function($q) use ($branchId) {
                $q->where('work_order_factures.branch_id', $branchId);
            })
            ->groupBy('work_order_facture_parts.part_id')
            ->unionAll(
                DB::table('sales_order_facture_items')
                    ->join('sales_order_factures', 'sales_order_factures.id', '=', 'sales_order_facture_items.sales_order_facture_id')
                    ->select('sales_order_facture_items.part_id', DB::raw('COUNT(*) as total_sales'))
                    ->when($branchId, function($q) use ($branchId) {
                        $q->where('sales_order_factures.branch_id', $branchId);
                    })
                    ->groupBy('sales_order_facture_items.part_id')
            )
            ->get()
            ->groupBy('part_id')
            ->map(function ($group) {
                return (object)[
                    'part_id' => $group->first()->part_id,
                    'total_sales' => $group->sum('total_sales')
                ];
            })
            ->values();

        // Hitung persentase dan urutkan
        $salesWithPercentage = $salesByPart->map(function ($item) use ($totalSales) {
            $item->percentage = ($item->total_sales / $totalSales) * 100;
            return $item;
        })->sortByDesc('percentage')->values();

        // Variabel untuk menyimpan persentase kumulatif
        $cumulative = 0;

        // Tambahkan ranking dan persentase kumulatif
        $salesWithRankingAndCumulative = $salesWithPercentage->map(function ($item, $index) use (&$cumulative) {
            $item->ranking = $index + 1; // Tambahkan ranking

            // Jika ini bukan item pertama, tambahkan kumulatif dari data sebelumnya
            if ($index > 0) {
                $cumulative += $item->percentage;
            } else {
                $cumulative = $item->percentage;
            }

            // Tambahkan kolom persentase kumulatif
            $item->cumulative_percentage = $cumulative;

            return $item;
        });

        // Cari berdasarkan part_id
        $partData = $salesWithRankingAndCumulative->first(function ($item) use ($partId) {
            return $item->part_id == $partId;
        });

        if (!$partData) {
            return "C";
        }

        if ($partData->cumulative_percentage < 80) {
            $grade = "A";
        } elseif ($partData->cumulative_percentage < 95) {
            $grade = "B";
        } else {
            $grade = "C";
        }

        return $grade;
    }

    public function getAverageLeadTimeDays($partId)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);

        // Query join antar tabel sesuai alur
        $results = \DB::table('purchase_order_receive_items as pori')
            ->join('purchase_order_receives as por', function($join) {
                $join->on('por.id', '=', 'pori.purchase_order_receive_id');
            })
            ->join('purchase_order_items as poi', function($join) {
                $join->on('poi.id', '=', 'pori.purchase_order_items_id');
            })
            ->join('purchase_orders as po', function($join) {
                $join->on('po.id', '=', 'poi.purchase_order_id');
            })
            ->where('pori.part_id', $partId)
            ->where('po.branch_id', $branchId)
            ->whereIn('po.status', ['waiting_delivery', 'received'])
            ->where('por.status', '!=', 'cancel')
            ->select([
                \DB::raw("DATE(pori.created_at) as received_date"),
                \DB::raw("DATE(poi.created_at) as po_date")
            ])
            ->get();

        $leadTimes = [];
        foreach ($results as $row) {
            $received = \Carbon\Carbon::parse($row->received_date);
            $po = \Carbon\Carbon::parse($row->po_date);
            $diff = $received->diffInDays($po);
            $leadTimes[] = $diff > 0 ? $diff : 1; // Jika 0, tetap dihitung 1
        }

        if (count($leadTimes) === 0) {
            return 1;
        }

        return (int) ceil(array_sum($leadTimes) / count($leadTimes));
    }

    public function partBranches()
    {
        return $this->hasMany(PartBranch::class, 'part_id');
    }

    protected $cachedPartBranch = [];

    protected function getPartBranchByBranchId($branchId)
    {
        if (!isset($this->cachedPartBranch[$branchId])) {
            // Cek eager loaded
            $this->cachedPartBranch[$branchId] = $this->relationLoaded('partBranches')
                ? $this->partBranches->where('branch_id', $branchId)->first()
                : $this->partBranches()->where('branch_id', $branchId)->first();
        }
        return $this->cachedPartBranch[$branchId];
    }

    public function getHppAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->hpp !== null) {
                return $pb->hpp;
            }
        }
        return $value;
    }

    public function getPriceAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->price !== null) {
                return $pb->price;
            }
        }
        return $value;
    }

    public function getPricePartshopAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->price_partshop !== null) {
                return $pb->price_partshop;
            }
        }
        return $value;
    }

    public function getPriceWorkshopAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->price_workshop !== null) {
                return $pb->price_workshop;
            }
        }
        return $value;
    }

    public function getMaximumDiscountAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->maximum_discount !== null) {
                return $pb->maximum_discount;
            }
        }
        return $value;
    }

    public function getTypeOrderAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->type_order !== null) {
                return $pb->type_order;
            }
        }
        return $value;
    }

    public function getRemarkAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->remark !== null) {
                return $pb->remark;
            }
        }
        return $value;
    }

    public function getCheaperAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->cheaper !== null) {
                return $pb->cheaper;
            }
        }
        return $value;
    }

    public function getLocation1Attribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->location1 !== null) {
                return $pb->location1;
            }
        }
        return $value;
    }

    public function getLocation2Attribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->location2 !== null) {
                return $pb->location2;
            }
        }
        return $value;
    }

    public function getBranchIdAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->branch_id !== null) {
                return $pb->branch_id;
            }
        }
        return $value;
    }

    public function uniqueParts()
    {
        return $this->hasMany(\App\Models\UniquePart::class, 'part_id');
    }

    public function getMinimumStockAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->minimum_stock !== null) {
                return $pb->minimum_stock;
            }
        }
        // return $value; // jika di part_branches kosong kembali ke parts
        return null; // tidak dikembalikan ke parts jika tidak ada di part_branches
    }

    public function getMaximumStockAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->maximum_stock !== null) {
                return $pb->maximum_stock;
            }
        }
        // return $value; // jika di part_branches kosong kembali ke parts
        return null; // tidak dikembalikan ke parts jika tidak ada di part_branches
    }

    public function getReorderPointAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->reorder_point !== null) {
                return $pb->reorder_point;
            }
        }
        // return $value; // jika di part_branches kosong kembali ke parts
        return null; // tidak dikembalikan ke parts jika tidak ada di part_branches
    }

    public function getStockLevelAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->stock_level !== null) {
                return $pb->stock_level;
            }
        }
        // return $value; // jika di part_branches kosong kembali ke parts
        return null; // tidak dikembalikan ke parts jika tidak ada di part_branches
    }

    public function getMovingAnalysisAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->moving_analysis !== null) {
                return $pb->moving_analysis;
            }
        }
        // return $value; // jika di part_branches kosong kembali ke parts
        return null; // tidak dikembalikan ke parts jika tidak ada di part_branches
    }

    public function getAbcRevenueAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->abc_revenue !== null) {
                return $pb->abc_revenue;
            }
        }
        // return $value; // jika di part_branches kosong kembali ke parts
        return null; // tidak dikembalikan ke parts jika tidak ada di part_branches
    }

    public function getAbcQuantityAttribute($value)
    {
        $branchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        if ($branchId) {
            $pb = $this->getPartBranchByBranchId($branchId);
            if ($pb && $pb->abc_quantity !== null) {
                return $pb->abc_quantity;
            }
        }
        // return $value; // jika di part_branches kosong kembali ke parts
        return null; // tidak dikembalikan ke parts jika tidak ada di part_branches
    }

    public function getHasOtherBranchStockAttribute()
    {
        $currentBranchId = request()->branch_id ?? (auth()->user()->branch_id ?? null);
        $otherBranches = \App\Models\Branch::where('id', '!=', $currentBranchId)->pluck('id');
        foreach ($otherBranches as $branchId) {
            $stock = \App\Models\Inventory::getInventoryDataByPartId($this->id, $branchId);
            if ($stock > 0) {
                return true;
            }
        }
        return false;
    }
}
