<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TypeOfPart;
use Illuminate\Support\Facades\Validator;

class TypeOfPartController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->per_page ?? 10;
        $query = TypeOfPart::with(['division', 'branch']);

        // Search by name
        if ($request->key) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'ilike', '%' . $request->key . '%')
                    ->orWhere('other_name', 'ilike', '%' . $request->key . '%');
            });
        }

        // Order & Sort
        $orderby = $request->orderby ?? 'id';
        $sort = $request->sort ?? 'desc';
        $query->orderBy($orderby, $sort);

        // Jika per_page = -1, ambil semua data
        if ($perPage == -1) {
            $data = $query->get();
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }

        $data = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => [
                'total' => $data->total(),
                'data' => $data->items(),
                'last_page' => $data->lastPage(),
            ]
        ]);
    }

    public function show($id)
    {
        $data = TypeOfPart::with(['division', 'branch'])->find($id);
        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'division_id' => 'required|exists:divisions,id',
            'name' => 'required|string|max:255',
            'other_name' => 'nullable|string|max:255',
            'status' => 'required|in:Active,Inactive',
            'branch_id' => 'required|exists:branches,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $data = TypeOfPart::create($request->all());
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function update(Request $request, $id)
    {
        $typeOfPart = TypeOfPart::find($id);
        if (!$typeOfPart) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'division_id' => 'required|exists:divisions,id',
            'name' => 'required|string|max:255',
            'other_name' => 'nullable|string|max:255',
            'status' => 'required|in:Active,Inactive',
            'branch_id' => 'required|exists:branches,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $typeOfPart->update($request->all());
        return response()->json(['success' => true, 'data' => $typeOfPart]);
    }

    public function destroy($id)
    {
        $typeOfPart = TypeOfPart::find($id);
        if (!$typeOfPart) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }
        $typeOfPart->delete();
        return response()->json(['success' => true, 'message' => 'Deleted successfully']);
    }
}