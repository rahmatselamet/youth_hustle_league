<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\EmployeeLevel;
use Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use App\Imports\EmployeeLevelUpdateImport; // Buat import ini

class EmployeeLevelController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = EmployeeLevel::with('employee_grade')->order($request)
                        ->filter($request);
            
            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = EmployeeLevel::with('employee_grade')->find($id);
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
                'employee_grade_id' => 'required',
                'name' => 'required',
                'basic_salary' => 'required',
                'status' => 'required',
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            if(EmployeeLevel::where("branch_id",$request->branch_id)
                    ->where("employee_grade_id",$request->employee_grade_id)
                    ->where("name",$request->name)
                    ->exists()){
                return errorResp("Name is exist",422);
            }

            $req = $request->all();
            $store = EmployeeLevel::create($req);
            if( $store ){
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
                'employee_grade_id' => 'required',
                'name' => 'required',
                'basic_salary' => 'required',
                'status' => 'required',
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            if(EmployeeLevel::where("branch_id",$request->branch_id)
                    ->where("employee_grade_id",$request->employee_grade_id)
                    ->where("name",$request->name)
                    ->where("id","!=",$id)
                    ->exists()){
                return errorResp("Name is exist",422);
            }

            $data = EmployeeLevel::find($id);
            if($data){
                $req = $request->all();
                $update = $data->update($req);
                if( $update ){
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
            $data = EmployeeLevel::find($id);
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

    public function updateByExcel(Request $request)
    {
        $branch_id = $request->branch_id ?? (auth()->user()->branch_id ?? null);
        if (!$branch_id) {
            return errorResp('Branch ID is required', 422);
        }
        if (!$request->hasFile('file')) {
            return errorResp('No file uploaded', 422);
        }

        $file = $request->file('file');
        $rows = Excel::toArray([], $file)[0];

        // Ambil data employee level sesuai branch dan urutkan seperti export
        $dbData = EmployeeLevel::with('employee_grade')
            ->where('branch_id', $branch_id)
            ->orderBy('id')
            ->get()
            ->values(); // pastikan urutan index 0,1,2,...

        // Lewati header
        array_shift($rows);

        DB::beginTransaction();
        try {
            foreach ($rows as $row) {
                $excelId = (int)($row[0] ?? 0); // Kolom ID di Excel (nomor urut, mulai dari 1)
                if ($excelId < 1) continue;

                // Cari data di database berdasarkan urutan ID (excelId ke-n = index ke (excelId-1))
                $dbRow = $dbData->get($excelId - 1);
                if (!$dbRow) continue;

                // Update kolom yang boleh diubah
                $dbRow->name = $row[2] ?? $dbRow->name;
                $dbRow->basic_salary = $row[3] ?? $dbRow->basic_salary;
                $dbRow->save();
            }
            DB::commit();
            return successResp('Update by Excel success');
        } catch (\Exception $e) {
            DB::rollBack();
            return errorResp('Update by Excel failed: ' . $e->getMessage(), 500);
        }
    }
}