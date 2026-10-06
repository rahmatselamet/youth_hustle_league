<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shift;
use Illuminate\Support\Facades\Validator;

class ShiftController extends Controller
{
    public function index(Request $request)
    {
        $query = Shift::query();
        if ($request->has('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }
        return successResp("", $query->orderBy('name')->get());
    }

    public function show($id)
    {
        $shift = Shift::find($id);
        if ($shift) {
            return successResp("", $shift);
        }
        return errorResp("Shift not found", 404);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'branch_id' => 'required|exists:branches,id',
            'shifts' => 'required|array',
            'shifts.*.name' => 'required|string|max:255',
            'shifts.*.clock_in' => 'required|string|max:255',
            'shifts.*.clock_out' => 'required|string|max:255',
        ]);
        if ($validator->fails()) {
            return errorResp(implode(",", $validator->messages()->all()), 422);
        }

        foreach ($request->shifts as $shiftData) {
            Shift::create([
                'branch_id' => $request->branch_id,
                'name' => $shiftData['name'],
                'clock_in' => $shiftData['clock_in'],
                'clock_out' => $shiftData['clock_out'],
            ]);
        }
        return successResp("Shifts created successfully");
    }

    public function update($id, Request $request)
    {
        $shift = Shift::find($id);
        if (!$shift) {
            return errorResp("Shift not found", 404);
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'clock_in' => 'required|string|max:255',
            'clock_out' => 'required|string|max:255',
        ]);
        if ($validator->fails()) {
            return errorResp(implode(",", $validator->messages()->all()), 422);
        }
        $shift->update($request->only(['name', 'clock_in', 'clock_out']));
        return successResp("Shift updated successfully");
    }

    public function delete($id)
    {
        $shift = Shift::find($id);
        if (!$shift) {
            return errorResp("Shift not found", 404);
        }
        // Validasi: tidak bisa hapus jika sudah dipakai user/attendance
        $used = $shift->users()->exists() || $shift->attendances()->exists();
        if ($used) {
            return errorResp("Cannot delete shift: already used by user or attendance", 422);
        }
        $shift->delete();
        return successResp("Shift deleted successfully");
    }
}