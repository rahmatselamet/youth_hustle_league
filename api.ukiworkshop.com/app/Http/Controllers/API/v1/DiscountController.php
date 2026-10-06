<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Discount;
use App\Models\DiscountService;
use App\Models\DiscountPart;
use Auth;

class DiscountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index(Request $request)
    // {
    //     try {
    //         $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
    //         $query = Discount::with(['customerType', 'services', 'parts'])
    //                     ->order($request)
    //                     ->filter($request);
            
    //         return successResp("",$query->paginate($perPage));

    //     } catch (Exception $e) {
    //         return errorResp($e->getMessage(),422);
    //     }
    // }
    public function index(Request $request)
    {
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $user = Auth::user();

            $query = Discount::with(['customerType', 'services', 'parts'])
                        ->order($request)
                        ->filter($request);

            if ($user) {
                if ((int) $user->branch_id === 4) {
                    $query->where('branch_id', 4);
                } else {
                    $query->where('branch_id', '!=', 4);
                }
            }

            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);

            return successResp("", $result);

        } catch (\Exception $e) {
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
                'customer_type_id' => 'required',
                'type' => 'required',
                'value' => 'required',
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $data = $request->all();
            /* Insert to service table */
            $store = Discount::create($data);
            if ($store) {

                // Simpan relasi
                if (in_array($request->type, ['Service', 'Coupon'])) {
                    foreach ($request->service_ids ?? [] as $service_id) {
                        DiscountService::create([
                            'discount_id' => $store->id,
                            'type' => $store->type,
                            'value' => $store->value,
                            'discount_type' => $store->discount_type,
                            'service_id' => $service_id,
                            'branch_id' => $store->branch_id,
                        ]);
                    }
                } elseif ($request->type == 'Part') {
                    foreach ($request->part_ids ?? [] as $part_id) {
                        DiscountPart::create([
                            'discount_id' => $store->id,
                            'type' => $store->type,
                            'value' => $store->value,
                            'discount_type' => $store->discount_type,
                            'part_id' => $part_id,
                            'branch_id' => $store->branch_id,
                        ]);
                    }
                }

                return successResp("Discount has been created");
            } else {
                return errorResp("Error while saving discount",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function show($id)
    // {
    //     try {
    //         $query = Discount::with(['customerType', 'services.service', 'parts.part'])->find($id);
    //         if ($query) {
    //             return successResp("",$query);
    //         } else {
    //             return errorResp("Discount not found",422);
    //         }

    //     } catch (Exception $e) {
    //         return errorResp($e->getMessage(),422);
    //     }
    // }
    public function show($id)
    {
        try {
            $user = Auth::user();

            $query = Discount::with(['customerType', 'services.service', 'parts.part'])
                        ->where('id', $id);

            if ($user) {
                if ((int) $user->branch_id === 4) {
                    $query->where('branch_id', 4);
                } else {
                    $query->where('branch_id', '!=', 4);
                }
            }

            $discount = $query->first();

            if ($discount) {
                return successResp("", $discount);
            } else {
                return errorResp("Discount not found", 422);
            }

        } catch (\Exception $e) {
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
                'customer_type_id' => 'required',
                'type' => 'required',
                'value' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            $discount = Discount::find($id);
            if ($discount) {
                $data = $request->all();
                $update = $discount->update($data);

                // Hapus relasi lama
                DiscountService::where('discount_id', $id)->delete();
                DiscountPart::where('discount_id', $id)->delete();

                // Simpan relasi baru
                if (in_array($request->type, ['Service', 'Coupon'])) {
                    foreach ($request->service_ids ?? [] as $service_id) {
                        DiscountService::create([
                            'discount_id' => $discount->id,
                            'type' => $discount->type,
                            'value' => $discount->value,
                            'discount_type' => $discount->discount_type,
                            'service_id' => $service_id,
                            'branch_id' => $discount->branch_id,
                        ]);
                    }
                } elseif ($request->type == 'Part') {
                    foreach ($request->part_ids ?? [] as $part_id) {
                        DiscountPart::create([
                            'discount_id' => $discount->id,
                            'type' => $discount->type,
                            'value' => $discount->value,
                            'discount_type' => $discount->discount_type,
                            'part_id' => $part_id,
                            'branch_id' => $discount->branch_id,
                        ]);
                    }
                }

                return successResp("Discount has been updated");
            } else {
                return errorResp("Discount not found", 422);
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
            $data = Discount::find($id);
            if ($data) {
                $data->delete();

                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Discount not found",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function getDiscountsByServices(Request $request)
    {
        try {
            $serviceIds = $request->input('service_ids', []);
            $customerTypeId = $request->input('customer_type_id');

            if (empty($serviceIds) || !$customerTypeId) {
                return errorResp('service_ids dan customer_type_id wajib diisi', 422);
            }

            // Ambil semua diskon yang berlaku untuk customer_type_id dan service_id terkait
            $today = date('Y-m-d');
                $discounts = \App\Models\Discount::with(['services'])
                    ->where(function($q) use ($customerTypeId) {
                        $q->where('customer_type_id', $customerTypeId)
                        ->orWhere('customer_type_id', 'all');
                    })
                    ->where('type', 'Service')
                    ->whereHas('services', function($q) use ($serviceIds) {
                        $q->whereIn('service_id', $serviceIds);
                    })
                    ->where(function($q) use ($today) {
                        $q->whereNull('period')->orWhere('period', '<=', $today);
                    })
                    ->where(function($q) use ($today) {
                        $q->whereNull('end_priod')->orWhere('end_priod', '>=', $today);
                    })
                    ->get();

            // Susun hasil per service_id
            $result = [];
            foreach ($serviceIds as $sid) {
                $result[$sid] = [];
            }
            foreach ($discounts as $discount) {
                foreach ($discount->services as $ds) {
                    if (in_array($ds->service_id, $serviceIds)) {
                        $result[$ds->service_id][] = [
                            'discount_type' => $ds->discount_type,
                            'value' => $ds->value,
                            'name' => $discount->name,
                            'terms_cond' => $discount->terms_cond,
                            'period' => $discount->period,
                            'end_period' => $discount->end_priod, 
                        ];
                    }
                }
            }

            // Ubah ke array numerik
            $final = [];
            foreach ($result as $sid => $discountsArr) {
                $final[] = [
                    'service_id' => $sid,
                    'discounts' => $discountsArr
                ];
            }

            return successResp('', $final);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }
}
