<?php

namespace App\Http\Controllers\API\v1;

use Illuminate\Http\Request;
use App\Models\OutcomePurpose;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class OutcomePurposeController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = OutcomePurpose::order($request)
                        ->filter($request);

            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);

            return successResp("",$result);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'code' => 'required',
                'name' => 'required'
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $data = $request->all();
            /* Insert to service table */
            $store = OutcomePurpose::create($data);
            if ($store) {
                return successResp("data has been created",$store);
            } else {
                return errorResp("Error while saving wallet",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id)
    {
        try {
            $query = OutcomePurpose::find($id);
            if ($query) {
                return successResp("",$query);
            } else {
                return errorResp("data not found",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'code' => 'required',
                'name' => 'required'
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $service = OutcomePurpose::find($id);
            if ($service) {
                $data = $request->all();
                $update = $service->update($data);
                if ($update) {
                    return successResp("data has been updated");
                } else {
                    return errorResp("Error while saving wallet",422);
                }
            } else {
                return errorResp("data not found",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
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
            $data = OutcomePurpose::find($id);
            if ($data) {
                $data->delete();

                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("data not found",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}
