<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Attendance;
use App\Models\Branch;
use App\Imports\AttendanceImport;
use Auth;
use Excel;

class AttendanceController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = Attendance::with('employee')->order($request)
                        ->filter($request);
            
            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = Attendance::with('employee')->find($id);
            if($query){
                return successResp("",$query);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function store(Request $request){
       try {

           $validator = Validator::make($request->all(), [
               'branch_id' => 'required',
               'employee_id' => 'required',
               'date' => 'required',
               'entered_at'=> 'required|array',
               'leaved_at'=> 'array'
           ]);
  
           if ($validator->fails()) {
               return errorResp(implode(",",$validator->messages()->all()),422);
           }

           if(Attendance::where("branch_id",$request->branch_id)
                   ->where("employee_id",$request->employee_id)
                   ->where("date",$request->date)
                   ->exists()){
               return errorResp("Employee has submited attendance",422);
           }

           // $branch = Branch::find($request->branch_id);
           // if(!$branch){
           //     return errorResp("Branch  not exist",422);
           // }

           // Ambil shift_id sesuai tanggal absensi
           $date = $request->date;
           $shift_id = \App\Models\User::updateUserShiftByDate($request->employee_id, $date);
           $shift = \App\Models\Shift::find($shift_id);

           if(!$shift){
               return errorResp("Shift not found for this user on date $date",422);
           }

           // $store = new Attendance;
           // $store->branch_id = $request->branch_id;
           // $store->employee_id = $request->employee_id;
           // $store->shift_id = $shift->id;
           // $store->date = $request->date;
           // // $store->entered_at = $request->date ." ". $branch->clock_in;
           // $store->entered_at = $request->date ." ". $shift->clock_in;
           // $store->actual_entered_at = $request->date ." ". $request->entered_at['HH'] .":". $request->entered_at['mm'];
           // if($request->leaved_at['HH']){
           //     // $store->leaved_at = $request->date ." ". $branch->clock_out;
           //     $store->leaved_at = $request->date ." ". $shift->clock_out;
           //     $store->actual_leaved_at = $request->date ." ". $request->leaved_at['HH'] .":". $request->leaved_at['mm'];
           // }

           $store = new Attendance;
           $store->branch_id = $request->branch_id;
           $store->employee_id = $request->employee_id;
           $store->shift_id = $shift->id;
           $store->date = $date;
           $store->entered_at = $date ." ". $shift->clock_in;
           $store->actual_entered_at = $date ." ". $request->entered_at['HH'] .":". $request->entered_at['mm'];
           if($request->leaved_at['HH']){
               $store->leaved_at = $date ." ". $shift->clock_out;
               $store->actual_leaved_at = $date ." ". $request->leaved_at['HH'] .":". $request->leaved_at['mm'];
           }

           if( $store->save() ){
               return successResp("Berhasil menyimpan data");
           }else{
               return errorResp("Gagal menyimpan data",422);
           }
       } catch (Exception $e) {
           return errorResp($e->getMessage(),422);
       }
   }

   public function update($id,Request $request){
       try {

           $validator = Validator::make($request->all(), [
               'branch_id' => 'required',
               'employee_id' => 'required',
               'date' => 'required',
               'entered_at'=> 'required|array',
               'leaved_at'=> 'array'
           ]);
  
           if ($validator->fails()) {
               return errorResp(implode(",",$validator->messages()->all()),422);;
           }

           // $branch = Branch::find($request->branch_id);
           // if(!$branch){
           //     return errorResp("Branch  not exist",422);
           // }

           // Ambil shift_id sesuai tanggal absensi
           $date = $request->date;
           $shift_id = \App\Models\User::updateUserShiftByDate($request->employee_id, $date);
           $shift = \App\Models\Shift::find($shift_id);

           if(!$shift){   
               return errorResp("Shift not found for this user on date $date",422);
           }

           // $data = Attendance::find($id);
           // if($data){
           //     $data->employee_id = $request->employee_id;
           //     $data->shift_id = $shift->id;
           //     $data->date = $request->date;
           //     // $data->entered_at = $request->date ." ". $branch->clock_in;
           //     $data->entered_at = $request->date ." ". $shift->clock_in;
           //     $data->actual_entered_at = $request->date ." ". $request->entered_at['HH'] .":". $request->entered_at['mm'];
           //     if($request->leaved_at['HH']){
           //         // $data->leaved_at = $request->date ." ". $branch->clock_out;
           //         $data->leaved_at = $request->date ." ". $shift->clock_out;
           //         $data->actual_leaved_at = $request->date ." ". $request->leaved_at['HH'] .":". $request->leaved_at['mm'];
           //     }

           $data = Attendance::find($id);
           if($data){
               $data->branch_id = $request->branch_id;
               $data->employee_id = $request->employee_id;
               $data->shift_id = $shift->id;
               $data->date = $date;
               $data->entered_at = $date ." ". $shift->clock_in;
               $data->actual_entered_at = $date ." ". $request->entered_at['HH'] .":". $request->entered_at['mm'];
               if(isset($request->leaved_at['HH']) && $request->leaved_at['HH']){
                   $data->leaved_at = $date ." ". $shift->clock_out;
                   $data->actual_leaved_at = $date ." ". $request->leaved_at['HH'] .":". $request->leaved_at['mm'];
               }

               if( $data->save() ){
                   return successResp("Berhasil menyimpan data");
               }else{
                   return errorResp("Gagal menyimpan data",422);
               }
           }else{
               return errorResp("Data tidak ditemukan",422);
           }

       } catch (Exception $e) {
           return errorResp($e->getMessage(),422);
       }
   }


    public function delete($id){
        try {
            $data = Attendance::find($id);
            if( $data){
                $data->delete();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function importExcel(Request $request)
    {
        try {

            $this->validate($request, [
                'file' => 'required|mimes:csv,xls,xlsx'
            ]);

            $user = Auth::user();
            $branch = Branch::find($user->branch_id);
            if(!$branch){
                return errorResp("Branch  not exist",422);
            }
            $file = $request->file('file');
            $filename = "Attendance - " . date('ymdhis') . " - " . rand() . $file->getClientOriginalName();
            $file->move('excels', $filename);

            Excel::import(new AttendanceImport($branch), public_path('/excels/' . $filename));

            return successResp("Successfully imported");
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }
}