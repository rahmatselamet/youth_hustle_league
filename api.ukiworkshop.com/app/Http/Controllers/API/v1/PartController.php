<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Part;
use App\Models\Supplier;
use App\Models\PartModel;
use App\Models\PartBranch;
use App\Exports\PartExport;
use App\Imports\PartImport;
use Illuminate\Http\Request;
use App\Models\DistributionNormal;
use Illuminate\Support\Facades\DB;
use App\Models\PartReportChecklist;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\PartStockOpnameChecklist;
use App\Models\PurchaseOrderFactureItem;
use Illuminate\Support\Facades\Validator;
use App\Models\PartPurchaseOrderChecklist;



class PartController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $query = Part::with(['division', 'subDivision', 'branch', 'models', 'uniqueParts'])
                ->order($request)
                ->filter($request);

            if ($request->has('allowed_part_ids') && is_array($request->allowed_part_ids)) {
                $query->whereIn('id', $request->allowed_part_ids);
            }

            return successResp("", $query->paginate($perPage));
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'barcode' => 'required|unique:parts,barcode',
                'division_id' => 'required',
                'part_name' => 'required',
                'grade' => 'required',
                'price' => 'required',
                'hpp' => 'required',
                'maximum_discount' => 'required',
                'minimum_stock' => 'nullable',
                'maximum_stock' => 'nullable',
                'unit' => 'required',
                'length' => 'required',
                'width' => 'required',
                'height' => 'required',
                'weight' => 'required',
                'photo' => 'mimes:jpeg,jpg,png,gif',
                'branch_id' => 'required',
                'follow_up' => 'nullable|boolean',
                'follow_up_after' => 'nullable|integer|min:0',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }


            // Validasi tambahan
            // jika sales price < hpp
            if ($request->price < $request->hpp) {
                return errorResp("Sell Price cannot be less than Base Price.", 422);
            }

            // Memastikan hasil dari (price - discount) tidak kurang dari hpp
            if ($request->price - (($request->maximum_discount / 100) * $request->price) < $request->hpp) {
                return errorResp("Sell Price after discount cannot be less than Base Price.", 422);
            }

            if ($request->price_partshop > 0) {
                if ($request->price_partshop < $request->hpp) {
                    return errorResp("Partshop Price cannot be less than Base Price.", 422);
                }

                //if ($request->price_partshop < $request->price - (($request->maximum_discount / 100) * $request->price)) {
                    //return errorResp("Partshop Price after discount cannot be less than Sale Price.",422);
                //}
            }

            if ($request->price_workshop > 0) {
                if ($request->price_workshop < $request->hpp) {
                    return errorResp("Workshop Price cannot be less than Base Price.", 422);
                }

                //if ($request->price_workshop < $request->price - (($request->maximum_discount / 100) * $request->price)) {
                    //return errorResp("Workshop Price after discount cannot be less than Sale Price.",422);
                //}
            }

            $data = $request->all();
            $data['supplier'] = '-';
            // $data['price'] = ceil($data['price']);

            $data['price'] = (int) ceil((float) $data['price']);

            // === OPSI A: SEMUA HARGA INTEGER RUPIAH ===
            if (isset($data['hpp'])) {
                $data['hpp'] = (int) ceil((float) $data['hpp']);
            }
            if (isset($data['price_partshop'])) {
                $data['price_partshop'] = (int) ceil((float) $data['price_partshop']);
            }
            if (isset($data['price_workshop'])) {
                $data['price_workshop'] = (int) ceil((float) $data['price_workshop']);
            }
            // ==========================================

            $data['follow_up'] = filter_var($request->follow_up, FILTER_VALIDATE_BOOLEAN);
            $data['follow_up_after'] = $data['follow_up'] && $request->follow_up_after !== null && $request->follow_up_after !== ''
                ? (int) $request->follow_up_after
                : null;

            if ($request->hasFile('photo')) {
                $photo = doUpload($request->photo);
                if (!is_array($photo)) {
                    return errorResp($photo, 422);
                }
                $data['photo'] = $photo['filename'];
            }

            /* Insert to part table */
            $store = Part::create($data);
            if ($store) {
                // Insert ke tabel part_branches untuk setiap branch yang dipilih
                $user = auth()->user();
                $branchIds = $request->branch_ids ?? [];
                if (is_string($branchIds)) {
                    $branchIds = json_decode($branchIds, true);
                }
                if ($user->role_id != 1) {
                    $branchIds = [$user->branch_id];
                }
                if (is_array($branchIds) && count($branchIds)) {
                    foreach ($branchIds as $branch) {
                        \App\Models\PartBranch::updateOrCreate(
                            [
                                'part_id' => $store->id,
                                'branch_id' => is_array($branch) ? $branch['id'] : $branch,
                            ],
                            [
                                'hpp' => $data['hpp'] ?? 0,
                                'price' => $data['price'] ?? 0,
                                'price_partshop' => $data['price_partshop'] ?? 0,
                                'price_workshop' => $data['price_workshop'] ?? 0,
                                'maximum_discount' => $data['maximum_discount'] ?? 0,
                                'type_order' => $data['type_order'] ?? null,
                                'remark' => $data['remark'] ?? null,
                                'cheaper' => $data['cheaper'] ?? null,
                                'location1' => $data['location1'] ?? null,
                                'location2' => $data['location2'] ?? null,
                            ]
                        );
                    }
                }

                /* Insert into service models table */
                $data['brands'] = json_decode($data['brands']);
                if (is_array($data['brands'])) {
                    foreach ($data['brands'] as $brand) {
                        foreach ($brand->models as $model) {
                            PartModel::create([
                                'part_id' => $store->id,
                                'brand_id' => $brand->brand_id,
                                'model_id' => $model->id,
                                'model_detail' => json_encode($model),
                            ]);
                        }
                    }
                }
                $part = Part::with(['brand', 'division', 'subDivision', 'branch', 'models'])->find($store->id);
                return successResp("Berhasil menyimpan data", ['part' => $part]);
            } else {
                return errorResp("Gagal menyimpan data", 422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        try {
            $query = Part::with(['division', 'subDivision', 'branch', 'models', 'partBranches'])->find($id);
            $safetyStock = $query->getSafetyStock($id);

            $rop = $query->getROP($id, $safetyStock);
            $getMax = $query->getMax($id, $query->hpp, $rop, $safetyStock);
            $query->getMax = round($getMax['max'], 0);
            $query->stock_levels = round($getMax['stock_level'], 0);
            $query->f_order = round($getMax['f_order'], 0);
            $query->partData = $query->getSalesWithRankingAndCumulative($id);
            $query->partDataQuantity = $query->getQuantityWithRankingAndCumulative($id);
            $query->moving_analysis = $query->getMovingAnalys($id);

            $query->getSafetyStock = round($safetyStock, 0);

            if ($safetyStock < 1) {
                $query->getROP = 0;
                $query->getMax = 0;
                $query->f_order = 0;
                $query->stock_levels = 0;
            } else {
                $rop = $query->getROP($id, $safetyStock);
                $max = $query->getMax($id, $query->hpp, $rop, $safetyStock);
                $query->getROP = round($rop, 0);
                $query->getMax = round($max['max'], 0);
                $query->f_order = round($max['f_order'], 0);
                $query->stock_levels = round($max['stock_level'], 0);
            }

            $partData = $query->getSalesWithRankingAndCumulative($id);
            $partDataQuantity = $query->getQuantityWithRankingAndCumulative($id);

            $query->partData = $partData;
            $query->partDataQuantity = $partDataQuantity;
            $query->movingAnalys = $query->getMovingAnalys($id);

            // Tambahkan branch_ids dari tabel part_branches
            $query->branch_ids = $query->partBranches->pluck('branch_id')->toArray();

            if ($query) {
                return successResp("", $query);
            } else {
                return errorResp("Data tidak ditemukan", 422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'barcode' => 'required|unique:parts,barcode,' . $id,
                'division_id' => 'required',
                'part_name' => 'required',
                'grade' => 'required',
                'price' => 'required',
                'maximum_discount' => 'required',
                'minimum_stock' => 'nullable',
                'maximum_stock' => 'nullable',
                'unit' => 'required',
                'weight' => 'required',
                'branch_id' => 'nullable',
                'follow_up' => 'nullable|boolean',
                'follow_up_after' => 'nullable|integer|min:0',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            // Validasi tambahan
            // jika sales price < hpp
            if ($request->price < $request->hpp) {
                return errorResp("Sell Price cannot be less than Base Price.", 422);
            }

            // Memastikan hasil dari (price - discount) tidak kurang dari hpp
            if ($request->price - (($request->maximum_discount / 100) * $request->price) < $request->hpp) {
                return errorResp("Sell Price after discount cannot be less than Base Price.", 422);
            }

            if ($request->price_partshop > 0) {
                if ($request->price_partshop < $request->hpp) {
                    return errorResp("Partshop Price cannot be less than Base Price.", 422);
                }

                //if ($request->price_partshop < $request->price - (($request->maximum_discount / 100) * $request->price)) {
                    //return errorResp("Partshop Price after discount cannot be less than Sale Price.",422);
                //}
            }

            if ($request->price_workshop > 0) {
                if ($request->price_workshop < $request->hpp) {
                    return errorResp("Workshop Price cannot be less than Base Price.", 422);
                }

                //if ($request->price_workshop < $request->price - (($request->maximum_discount / 100) * $request->price)) {
                    //return errorResp("Workshop Price after discount cannot be less than Sale Price.",422);
                //}
            }

            $part = Part::find($id);
            if ($part) {
                $data = $request->all();
                // $data['price'] = ceil($data['price']);

                $data['price'] = (int) ceil((float) $data['price']);

                // === OPSI A: SEMUA HARGA INTEGER RUPIAH ===
                if (isset($data['hpp'])) {
                    $data['hpp'] = (int) ceil((float) $data['hpp']);
                }
                if (isset($data['price_partshop'])) {
                    $data['price_partshop'] = (int) ceil((float) $data['price_partshop']);
                }
                if (isset($data['price_workshop'])) {
                    $data['price_workshop'] = (int) ceil((float) $data['price_workshop']);
                }
                // ==========================================
                
                $data['follow_up'] = filter_var($request->follow_up, FILTER_VALIDATE_BOOLEAN);
                $data['follow_up_after'] = $data['follow_up'] && $request->follow_up_after !== null && $request->follow_up_after !== ''
                    ? (int) $request->follow_up_after
                    : null;

                /* Upload photo if request has file */
                if ($request->hasFile('photo')) {
                    $photo = doUpload($request->photo);
                    if (!is_array($photo)) {
                        return errorResp($photo, 422);
                    }
                    $data['photo'] = $photo['filename'];
                }

                $update = $part->update($data);
                if ($update) {

                    // Update/insert ke tabel part_branches untuk setiap branch yang dipilih
                    $user = auth()->user();
                    $branchIds = $request->branch_ids ?? [];
                    if (is_string($branchIds)) {
                        $branchIds = json_decode($branchIds, true);
                    }
                    if ($user->role_id != 1) {
                        $branchIds = [$user->branch_id];
                        // Hapus hanya data part_branches untuk cabang user login
                        \App\Models\PartBranch::where('part_id', $part->id)
                            ->where('branch_id', $user->branch_id)
                            ->delete();
                    } else {
                        // Super admin: hapus branch yang tidak dipilih
                        \App\Models\PartBranch::where('part_id', $part->id)
                            ->whereNotIn('branch_id', array_map(function($b) { return is_array($b) ? $b['id'] : $b; }, $branchIds))
                            ->delete();
                    }

                    // Insert/update part_branches yang dipilih
                    foreach ($branchIds as $branch) {
                        \App\Models\PartBranch::updateOrCreate(
                            [
                                'part_id' => $part->id,
                                'branch_id' => is_array($branch) ? $branch['id'] : $branch,
                            ],
                            [
                                'hpp' => $data['hpp'] ?? 0,
                                'price' => $data['price'] ?? 0,
                                'price_partshop' => $data['price_partshop'] ?? 0,
                                'price_workshop' => $data['price_workshop'] ?? 0,
                                'maximum_discount' => $data['maximum_discount'] ?? 0,
                                'type_order' => $data['type_order'] ?? null,
                                'remark' => $data['remark'] ?? null,
                                'cheaper' => $data['cheaper'] ?? null,
                                'location1' => $data['location1'] ?? null,
                                'location2' => $data['location2'] ?? null,
                            ]
                        );
                    }

                    /* Delete part models */
                    PartModel::where('part_id', $part->id)->delete();

                    /* Insert into part models table */
                    $data['brands'] = json_decode($data['brands']);
                    if (is_array($data['brands'])) {
                        foreach ($data['brands'] as $brand) {
                            foreach ($brand->models as $model) {
                                PartModel::create([
                                    'part_id' => $id,
                                    'brand_id' => $brand->brand_id,
                                    'model_id' => $model->id,
                                    'model_detail' => json_encode($model),
                                ]);
                            }
                        }
                    }
                    $part = Part::with(['brand', 'division', 'subDivision', 'branch', 'models'])->find($part->id);
                    return successResp("Berhasil menyimpan data", ['part' => $part]);
                } else {
                    return errorResp("Gagal menyimpan data", 422);
                }
            } else {
                return errorResp("Data tidak ditemukan", 422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
        $items = \App\Models\CustomerDepositItem::where('part_id', $id)->get();

        $canDelete = true;
        $idsToDelete = [];
        foreach ($items as $item) {
            $deposit = $item->customerDeposit;
            if (!$deposit) continue;

            if (in_array($deposit->status, ['void', 'reject'])) {
                $idsToDelete[] = $item->id; // <-- tambahkan ini
                continue;
            }
            if ($deposit->status == 'approve' && strtolower($deposit->used_status) == 'completely used') {
                $idsToDelete[] = $item->id; // <-- tambahkan ini
                continue;
            }
            $canDelete = false;
            break;
        }

        if (!$canDelete) {
            return errorResp('Part is still used in deposit transaction, cannot be deleted.', 422);
        }

        // Hapus item deposit yang sudah lolos kriteria
        if (count($idsToDelete)) {
            \App\Models\CustomerDepositItem::whereIn('id', $idsToDelete)->delete();
        }

            $data = Part::find($id);
            if ($data) {
                // Hapus data terkait di tabel lain
                \App\Models\UniquePart::where('part_id', $id)->delete();
                \App\Models\PartPurchaseOrderChecklist::where('part_id', $id)->delete();
                \App\Models\PartReportChecklist::where('part_id', $id)->delete();
                // \App\Models\PartStockOpnameChecklist::where('part_id', $id)->delete();
                // \App\Models\PartBranch::where('part_id', $id)->delete();
                // \App\Models\PartModel::where('part_id', $id)->delete();
                // \App\Models\Inventory::where('part_id', $id)->delete();

                $data->delete();

                /* Delete service models */
                PartModel::where('part_id', $data->id)->delete();
                return successResp("Successfully deleted data");
            } else {
                return errorResp("Data not found", 422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function export(Request $request)
    {
        return Excel::download(new PartExport($request), 'parts.xlsx');
    }

    public function updatePartByExcel(Request $request)
    {
        try {

            $this->validate($request, [
                'file' => 'required|mimes:csv,xls,xlsx'
            ]);
            $file = $request->file('file');
            $filename = rand() . $file->getClientOriginalName();
            $file->move('excels', $filename);

            Excel::import(new PartImport(), public_path('/excels/' . $filename));

            return successResp("Successfully update");
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function byCode($id)
    {
        try {
            $query = Part::with(['brand', 'division', 'subDivision', 'branch', 'models'])->where([
                'code' => $id
            ])->firstOrFail();

            $queryId = $query->id;

            $supplier = Supplier::whereHas('purchase.items', function ($query) use ($queryId) {
                $query->where('part_id', $queryId);
            })->get();
            $query->supplier = $supplier;

            if ($query) {
                return successResp("", $query);
            } else {
                return errorResp("Data tidak ditemukan", 422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function checkedStockOpname(Request $request)
    {
        $body = $request->all();
        try {
            $part = Part::find($body['part_id']);
            if ($part) {

                $stockOpnameChecklist = $part->stockOpnameChecklists()->where('year', $body['year'])->where('month', $body['month'])->first();

                if ($stockOpnameChecklist) {
                    $stockOpnameChecklist->is_checked = $body['is_checked'];
                    $stockOpnameChecklist->save();
                } else {
                    PartStockOpnameChecklist::create([
                        'part_id' => $part->id,
                        'year' => $body['year'],
                        'month' => $body['month'],
                        'is_checked' => $body['is_checked'],
                        'checked_by_id' => Auth::user()->id
                    ]);
                }
                return successResp("Successfully update");
            } else {
                return errorResp("Data tidak ditemukan", 422);
            }

            return successResp("Successfully update");
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function checkedPartReport(Request $request)
    {
        $body = $request->all();
        try {
            $part = Part::find($body['part_id']);
            if ($part) {

                $stockOpnameChecklist = $part->partReportChecklists()
                    ->where('module_type', $body['module_type'])
                    ->where('module_id', $body['module_id'])
                    ->where('date', $body['date'])
                    ->first();

                if ($stockOpnameChecklist) {
                    $stockOpnameChecklist->is_checked = $body['is_checked'];
                    $stockOpnameChecklist->save();
                } else {
                    PartReportChecklist::create([
                        'part_id' => $part->id,
                        'module_type' => $body['module_type'],
                        'module_id' => $body['module_id'],
                        'date' => $body['date'],
                        'is_checked' => $body['is_checked'],
                        'checked_by_id' => Auth::user()->id
                    ]);
                }
                return successResp("Successfully update");
            } else {
                return errorResp("Data tidak ditemukan", 422);
            }

            return successResp("Successfully update");
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function checkedPurchaseOrder(Request $request)
    {
        $body = $request->all();
        try {
            $part = Part::find($body['part_id']);
            if ($part) {

                $stockOpnameChecklist = $part->partPurchaseOrderChecklists()
                    ->where('purchase_order_id', $body['purchase_order_id'])
                    ->where('date', $body['date'])
                    ->first();

                if ($stockOpnameChecklist) {
                    $stockOpnameChecklist->is_checked = $body['is_checked'];
                    $stockOpnameChecklist->save();
                } else {
                    PartPurchaseOrderChecklist::create([
                        'part_id' => $part->id,
                        'purchase_order_id' => $body['purchase_order_id'],
                        'date' => $body['date'],
                        'is_checked' => $body['is_checked'],
                        'checked_by_id' => Auth::user()->id
                    ]);
                }
                return successResp("Successfully update");
            } else {
                return errorResp("Data tidak ditemukan", 422);
            }

            return successResp("Successfully update");
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function checkInventory(Request $request)
    {
        $partId = $request->part_id;
        $exists = \App\Models\Inventory::where('part_id', $partId)->exists();
        return response()->json(['exists' => $exists]);
    }

    public function stockByBranch($id)
    {
        try {
            $branches = \App\Models\Branch::all();
            $result = [];
            foreach ($branches as $branch) {
                $stock = \App\Models\Inventory::getInventoryDataByPartId($id, $branch->id);
                $result[] = [
                    'branch_id' => $branch->id,
                    'branch_name' => $branch->name,
                    'stock' => $stock,
                ];
            }
            return response()->json(['data' => $result]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
