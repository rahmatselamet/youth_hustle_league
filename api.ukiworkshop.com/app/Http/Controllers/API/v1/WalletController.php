<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Wallet;

class WalletController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = Wallet::order($request)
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
                'name' => 'nullable',
                'bank_name' => 'nullable',
                'account_number' => 'nullable',
                'account_name' => 'nullable',
                'cashflow' => 'nullable|boolean',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $data = $request->all();

            $data['cashflow'] = isset($data['cashflow']) ? (bool)$data['cashflow'] : false;

            /* Insert to service table */
            $store = Wallet::create($data);
            if ($store) {
                return successResp("Wallet has been created");
            } else {
                return errorResp("Error while saving wallet",422);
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
    public function show($id)
    {
        try {
            $query = Wallet::find($id);
            if ($query) {
                return successResp("",$query);
            } else {
                return errorResp("Wallet not found",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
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
                'name' => 'nullable',
                'bank_name' => 'nullable',
                'account_number' => 'nullable',
                'account_name' => 'nullable',
                'cashflow' => 'nullable|boolean',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $service = Wallet::find($id);
            if ($service) {
                $data = $request->all();

                $data['cashflow'] = isset($data['cashflow']) ? (bool)$data['cashflow'] : false;
                
                $update = $service->update($data);
                if ($update) {
                    return successResp("Wallet has been updated");
                } else {
                    return errorResp("Error while saving wallet",422);
                }
            } else {
                return errorResp("Wallet not found",422);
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
            $data = Wallet::find($id);
            if ($data) {
                $data->delete();

                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Wallet not found",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}
