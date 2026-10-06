<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DutyPermission;
use Illuminate\Support\Facades\Validator;
use Auth;

class DutyPermissionController extends Controller
{
    public function index(Request $request)
    {
        $query = DutyPermission::with(['employee', 'branch', 'approver']);
        if ($request->branch_id) $query->where('branch_id', $request->branch_id);
        if ($request->employee_id) $query->where('employee_id', $request->employee_id);
        if ($request->status) $query->where('status', $request->status);

        $perPage = $request->per_page ?? 20;
        $data = $query->orderBy('id', 'desc')->paginate($perPage);

        return successResp('', $data);
    }

    public function show($id)
    {
        $data = DutyPermission::with(['employee', 'branch', 'approver'])->find($id);
        if (!$data) return errorResp('Data not found', 404);
        return successResp('', $data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'branch_id' => 'required|exists:branches,id',
            'employee_id' => 'required|exists:users,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'note' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return errorResp(implode(',', $validator->messages()->all()), 422);
        }

        // Cek overlap dengan duty permission lain
        $overlap = DutyPermission::where('employee_id', $request->employee_id)
            ->where('status', '!=', 'rejected')
            ->where(function($q) use ($request) {
                $q->whereBetween('start_date', [$request->start_date, $request->end_date])
                  ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                  ->orWhere(function($q2) use ($request) {
                      $q2->where('start_date', '<=', $request->start_date)
                         ->where('end_date', '>=', $request->end_date);
                  });
            })->exists();

        if ($overlap) {
            return errorResp('Employee already has duty permission in this date range', 422);
        }

        $data = DutyPermission::create([
            'branch_id' => $request->branch_id,
            'employee_id' => $request->employee_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'note' => $request->note,
            'status' => 'pending',
        ]);

        // Kirim notifikasi ke user yang punya permission approve duty permission
        $users = getUserByActions("approval", "duty-permission", $request->branch_id); // pastikan fungsi ini sesuai
        foreach($users as $user){
            if($user->id && $user->id != Auth::id() && $user->id != $data->employee_id){
                pushNotif([
                    "branch_id" => $user->branch_id,
                    "user_id" => $user->id,
                    "title" => "Duty Permission Approval",
                    "message" => "There is a Duty Permission application from ".($data->employee->name ?? '-')." that needs to be approved.",
                    "module_type" => "DUTY_PERMISSION",
                    "module_id" => $data->id
                ]);
            }
        }

        return successResp('Duty permission created', $data);
    }

    public function update($id, Request $request)
    {
        $data = DutyPermission::find($id);
        if (!$data) return errorResp('Data not found', 404);

        if ($data->status != 'pending') {
            return errorResp('Only pending data can be updated', 422);
        }

        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'note' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return errorResp(implode(',', $validator->messages()->all()), 422);
        }

        // Cek overlap (kecuali id ini)
        $overlap = DutyPermission::where('employee_id', $data->employee_id)
            ->where('id', '!=', $id)
            ->where('status', '!=', 'rejected')
            ->where(function($q) use ($request) {
                $q->whereBetween('start_date', [$request->start_date, $request->end_date])
                  ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                  ->orWhere(function($q2) use ($request) {
                      $q2->where('start_date', '<=', $request->start_date)
                         ->where('end_date', '>=', $request->end_date);
                  });
            })->exists();

        if ($overlap) {
            return errorResp('Employee already has duty permission in this date range', 422);
        }

        $data->update([
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'note' => $request->note,
        ]);

        return successResp('Duty permission updated', $data);
    }

    public function approve($id)
    {
        $data = DutyPermission::find($id);
        if (!$data) return errorResp('Data not found', 404);

        if ($data->status != 'pending') {
            return errorResp('Only pending data can be approved', 422);
        }

        // Cek permission approve (frontend: store.state.permission.approve)
        // Backend: pastikan user punya hak approve (bisa pakai policy/gate/role)

        $data->status = 'approved';
        $data->approved_by = Auth::id();
        $data->approved_at = now();
        $data->save();

        pushNotif([
            "branch_id" => $data->branch_id,
            "user_id" => $data->employee_id,
            "title" => "Duty Permission Approved",
            "message" => "Your Duty Permission application has been approved.",
            "module_type" => "DUTY_PERMISSION",
            "module_id" => $data->id
        ]);

        return successResp('Duty permission approved', $data);
    }

    public function reject($id)
    {
        $data = DutyPermission::find($id);
        if (!$data) return errorResp('Data not found', 404);

        if ($data->status != 'pending') {
            return errorResp('Only pending data can be rejected', 422);
        }

        $data->status = 'rejected';
        $data->approved_by = Auth::id();
        $data->approved_at = now();
        $data->save();

        pushNotif([
            "branch_id" => $data->branch_id,
            "user_id" => $data->employee_id,
            "title" => "Duty Permission Rejected",
            "message" => "Your Duty Permission application has been rejected.",
            "module_type" => "DUTY_PERMISSION",
            "module_id" => $data->id
        ]);

        return successResp('Duty permission rejected', $data);
    }

    public function delete($id)
    {
        $data = DutyPermission::find($id);
        if (!$data) return errorResp('Data not found', 404);
        if ($data->status != 'pending') {
            return errorResp('Only pending data can be deleted', 422);
        }
        $data->delete();
        return successResp('Duty permission deleted');
    }
}