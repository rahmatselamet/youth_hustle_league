<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserShiftSchedule;
use Illuminate\Support\Facades\Validator;

class ShiftScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = UserShiftSchedule::with(['user', 'shift', 'branch']);
        if ($request->branch_id) $query->where('branch_id', $request->branch_id);
        if ($request->user_id) $query->where('user_id', $request->user_id);

        // Tambah filter pencarian
        if ($request->search_field && $request->search_key) {
            $key = $request->search_key;
            switch ($request->search_field) {
                case 'user':
                    $query->whereHas('user', function($q) use ($key) {
                        $q->where('name', 'ilike', "%$key%");
                    });
                    break;
                case 'branch':
                    $query->whereHas('branch', function($q) use ($key) {
                        $q->where('name', 'ilike', "%$key%");
                    });
                    break;
                case 'shift':
                    $query->whereHas('shift', function($q) use ($key) {
                        $q->where('name', 'ilike', "%$key%");
                    });
                    break;
                case 'start_date':
                    $query->where('start_date', 'ilike', "%$key%");
                    break;
                case 'end_date':
                    $query->where('end_date', 'ilike', "%$key%");
                    break;
            }
        }

        $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
        $data = $query->orderBy('id', 'desc')->paginate($perPage);

        return successResp('', $data);
    }

    public function show($id)
    {
        $data = \App\Models\UserShiftSchedule::with(['user', 'shift', 'branch'])->find($id);
        if (!$data) return errorResp('Data not found', 404);
        return successResp('', $data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'shift_id' => 'required|exists:shifts,id',
            'branch_id' => 'required|exists:branches,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        if ($validator->fails()) {
            return errorResp(implode(',', $validator->messages()->all()), 422);
        }

        // Cek overlap
        $overlap = UserShiftSchedule::where('user_id', $request->user_id)
            ->where('branch_id', $request->branch_id)
            ->where(function($q) use ($request) {
                $q->whereBetween('start_date', [$request->start_date, $request->end_date])
                  ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                  ->orWhere(function($q2) use ($request) {
                      $q2->where('start_date', '<=', $request->start_date)
                         ->where('end_date', '>=', $request->end_date);
                  });
            })->exists();

        if ($overlap) {
            return errorResp('Schedule overlap with existing shift', 422);
        }

        $data = UserShiftSchedule::create($request->all());
        return successResp('Shift schedule created', $data);
    }

    public function update($id, Request $request)
    {
        $data = UserShiftSchedule::find($id);
        if (!$data) return errorResp('Data not found', 404);

        $validator = Validator::make($request->all(), [
            'shift_id' => 'required|exists:shifts,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        if ($validator->fails()) {
            return errorResp(implode(',', $validator->messages()->all()), 422);
        }

        // Cek overlap (kecuali id ini)
        $overlap = UserShiftSchedule::where('user_id', $data->user_id)
            ->where('branch_id', $data->branch_id)
            ->where('id', '!=', $id)
            ->where(function($q) use ($request) {
                $q->whereBetween('start_date', [$request->start_date, $request->end_date])
                  ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                  ->orWhere(function($q2) use ($request) {
                      $q2->where('start_date', '<=', $request->start_date)
                         ->where('end_date', '>=', $request->end_date);
                  });
            })->exists();

        if ($overlap) {
            return errorResp('Schedule overlap with existing shift', 422);
        }

        $data->update($request->all());
        return successResp('Shift schedule updated', $data);
    }

    public function delete($id)
    {
        $data = UserShiftSchedule::find($id);
        if (!$data) return errorResp('Data not found', 404);
        $data->delete();
        return successResp('Shift schedule deleted');
    }
}
