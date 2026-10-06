<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Budget;

class BudgetController extends Controller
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
            $query = Budget::order($request)
                ->filter($request);

            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);

            return successResp("", $result);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request) {}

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
                'type' => 'required',
                'amount' => 'required',
                'quarter' => 'required',
                'year' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            //Check if budget already exists
            $check = Budget::where('type', $request->type)
                ->where('branch_id', $request->branch_id)
                ->where('quarter', $request->quarter)
                ->where('year', $request->year)
                ->first();
            if ($check) {
                return errorResp("Budget already exists", 422);
            }

            $data = $request->all();

            /* Insert to service table */
            $store = Budget::create($data);
            if ($store) {
                return successResp("Budget has been created");
            } else {
                return errorResp("Error while saving budget", 422);
            }
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Budget  $budget
     * @return \Illuminate\Http\Response
     */
    public function show($budget)
    {
        try {
            $query = Budget::find($budget);
            if ($query) {
                return successResp("", $query);
            } else {
                return errorResp("Budget not found", 422);
            }
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Budget  $budget
     * @return \Illuminate\Http\Response
     */
    public function edit(Budget $budget)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Budget  $budget
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $budget)
    {
        try {
            $validator = Validator::make($request->all(), [
                'type' => 'required',
                'amount' => 'required',
                'quarter' => 'required',
                'year' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            //Check if budget already exists


            $service = Budget::find($budget);

            $check = Budget::where('type', $request->type)
                ->where('branch_id', $request->branch_id)
                ->where('quarter', $request->quarter)
                ->where('year', $request->year)
                ->where('id', '!=', $service->id)
                ->first();
            if ($check) {
                return errorResp("Budget already exists", 422);
            }

            if ($service) {
                $data = $request->all();
                $update = $service->update($data);
                if ($update) {
                    return successResp("Budget has been updated");
                } else {
                    return errorResp("Error while saving budget", 422);
                }
            } else {
                return errorResp("Budget not found", 422);
            }
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Budget  $budget
     * @return \Illuminate\Http\Response
     */
    public function destroy($budget)
    {
        try {
            $query = Budget::find($budget);
            if ($query) {
                $query->delete();
                return successResp("Budget has been deleted");
            } else {
                return errorResp("Budget not found", 422);
            }
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function generate(Request $request)
    {
        try {
            $branchId = $request->branch_id;
            $year = $request->year;

            Budget::generateAnggaranOutcome($branchId, $year);
            Budget::generateAnggaranPo($branchId, $year);
            Budget::generateAnggaranSo($branchId, $year);
            Budget::generateAnggaranUnit($branchId, $year);
            Budget::generateAnggaranService($branchId, $year);
            Budget::generateAnggaranPart($branchId, $year);
            Budget::generateAnggaranRevenue($branchId, $year);
            Budget::generateAnggaranNett($branchId, $year);

            return successResp("", "Success");
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }
}
