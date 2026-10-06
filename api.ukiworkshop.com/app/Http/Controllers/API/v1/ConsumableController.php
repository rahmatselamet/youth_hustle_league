<?php

namespace App\Http\Controllers\API\v1;

use App\Models\User;
use App\Models\Consumable;
use Illuminate\Http\Request;
use App\Models\ConsumableItem;
use App\Models\Inventory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Auth;

class ConsumableController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;

            $query = Consumable::with(['purposeConsumable','consumableItems'])
                        ->order($request)
                        ->filter($request);

            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);

            return successResp("",$result);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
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
                'employee_id' => 'required|exists:users,id',
                'date' => 'required|date',
                'purpose_consumable_id' => 'required|exists:purpose_consumables,id',
                'note' => 'nullable',
                'subtotal' => 'required',
                'grand_total' => 'required',
                'reject_reason' => 'nullable',
                'status' => 'required|in:review_kabeng,approve,reject',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $employee = User::findOrFail($request->employee_id);
            $user = Auth::user();

            $store = new Consumable;
            $store->no = date('ymdhis');
            $store->branch_id = $user->branch_id;
            $store->date = Carbon::parse($request->date)->format('Y-m-d');
            $store->employee_id = $request->employee_id;
            $store->employee_detail = json_encode($employee);
            $store->note = $request->note;
            $store->purpose_consumable_id = $request->purpose_consumable_id;
            $store->status = $request->status;
            $store->subtotal = $request->subtotal;
            $store->grand_total = toInteger($request->grand_total);
            $store->partman_id = $user->id;
            $store->partman = json_encode($user);

            if( $store->save()){
                $store->setConsumableItem($store->id,$request->items);

                $users = getUserByActions("approval");
                foreach($users as $user){
                    if($user->id){
                        pushNotif([
                            "branch_id" => $user->branch_id,
                            "user_id" => $user->id,
                            "title" => "New Consumable",
                            "message" => "There is new consumable with number ".$store->no." that need your approval,Please check!",
                            "module_type" => "CONSUMABLE",
                            "module_id" => $store->id
                        ]);
                    }
                }

                return successResp("Berhasil menyimpan data",  $store);
            }else{
                return errorResp("Gagal menyimpan data",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id)
    {
        try {

            $query = Consumable::with(['purposeConsumable','consumableItems']);

            if(is_numeric($id)){
                $query = $query->where(function($query) use ($id) {
                    $query->where('id', '=', $id);
                })->first();
            } else{
                $query = $query->where(function($query) use ($id) {
                    $query->where('no', '=', $id);
                })->first();
            }


            return successResp("", $query);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'employee_id' => 'required|exists:users,id',
                'date' => 'required|date',
                'purpose_consumable_id' => 'required|exists:purpose_consumables,id',
                'note' => 'nullable',
                'subtotal' => 'required',
                'items' => 'required',
                'grand_total' => 'required',
                'reject_reason' => 'nullable',
                'status' => 'required|in:review_kabeng,approve,reject',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            $employee = User::findOrFail($request->employee_id);
            $user = Auth::user();

            $store = Consumable::findOrFail($id);
            $store->date = Carbon::parse($request->date)->format('Y-m-d');
            $store->employee_id = $request->employee_id;
            $store->employee_detail = json_encode($employee);
            $store->note = $request->note;
            $store->purpose_consumable_id = $request->purpose_consumable_id;
            $store->status = $request->status;
            $store->subtotal = $request->subtotal;
            $store->grand_total = toInteger($request->grand_total);
            $store->partman_id = $user->id;
            $store->partman = json_encode($user);

            if( $store->save()){
                $store->setConsumableItem($store->id, $request->items);
                $Consumable = Consumable::with(['purposeConsumable','consumableItems'])->find($store->id);
                return successResp("Berhasil menyimpan data", $Consumable);

            }else{
                return errorResp("Gagal menyimpan data",422);
            }

        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function destroy($id)
    {
        try {
            $consumable = Consumable::findOrFail($id);

            // Delete the consumable
            $consumable->delete();
            $consumable->consumableItems()->delete();

            return successResp("Data berhasil dihapus", []);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function updateStatus(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'consumable_id' => "required|exists:consumables,id",
                'status' => 'required|in:review_kabeng,approve,reject,void',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }
            
            $user = Auth::user();
            $store = Consumable::find($request->consumable_id);
            if($store){
                $store->status = $request->status;
                if ($request->status == 'approve'){
                    $consumableItems = ConsumableItem::where('consumable_id',$store->id)->get();
                    try {
                        $store->setInventory($store,$consumableItems);
                    } catch (\Throwable $th) {
                        throw $th;
                    }
                }

                if ($request->status == 'void'){
                    $consumableItems = ConsumableItem::where('consumable_id',$store->id)->get();
                    foreach($consumableItems as $v){
                        Inventory::create([
                            "branch_id" => $store->branch_id,
                            "part_id" => $v->part_id,
                            'type' => 'D',  
                            'qty' => $v->qty,
                            'reference_number' =>  $store->no,
                            'created_by_id' => $user->id,
                            'reference_module' => 'VOID_CO',
                        ]);
                    }
                }

                $store->save();

                $message = "approved";
                if($store->status == 'void'){
                    $message = "voided";
                }
                if($store->status == 'reject'){
                    $message = "rejected";
                }

                pushNotif([
                    "branch_id" => $store->branch_id,
                    "user_id" => $store->partman_id,
                    "title" => "Consumable Status",
                    "message" => "Consumable with number ".$store->no." has been ".$message,
                    "module_type" => "CONSUMABLE",
                    "module_id" => $store->id
                ]);
                return successResp("Berhasil menyimpan data", $store);
            } else {
                return successResp("Data tidak ditemukan",404);
            }

        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }
}
