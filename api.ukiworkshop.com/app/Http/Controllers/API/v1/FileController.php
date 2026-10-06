<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Auth;

class FileController extends Controller
{
    public function index(Request $request){
        //
    }

    // public function upload(Request $request){
    //     try {
    //         $file = doUpload($request->file);
    //         if(!is_array($file)){
    //             return errorResp($file,422);
    //         }
    //         $file = asset('storage/'.getOriginalName($file['filename']));
    //         return successResp("Berhasil menyimpan data", [
    //             "file" => $file
    //         ]);

    //     } catch (Exception $e) {
    //         return errorResp($e->getMessage(),422);
    //     }
    // }

    public function upload(Request $request){
        try {
            // Hapus file lama jika ada
            if ($request->has('old_file') && $request->old_file) {
                \Storage::disk('public')->delete($request->old_file);
            }
            // Ambil menu dan branch_id dari request
            $menu = $request->has('menu') ? $request->menu : 'other';
            $branch_id = $request->has('branch_id') ? $request->branch_id : null;

            $file = doUpload($request->file, $menu, $branch_id);
            if(!is_array($file)){
                return errorResp($file,422);
            }
            $filePath = $file['filename'];
            $fileUrl = asset('storage/'.$filePath);
            return successResp("Berhasil menyimpan data", [
                "file" => $filePath,
                "url" => $fileUrl
            ]);
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}
