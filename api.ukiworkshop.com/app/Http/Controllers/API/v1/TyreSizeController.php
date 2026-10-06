<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TyreSize;
use Illuminate\Support\Facades\Validator;

class TyreSizeController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->per_page ?? 10;
        $query = TyreSize::query();

        if ($request->key) {
            $query->where('name', 'ilike', '%' . $request->key . '%');
        }

        $orderby = $request->orderby ?? 'id';
        $sort = $request->sort ?? 'desc';
        $query->orderBy($orderby, $sort);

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

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $data = TyreSize::create($request->all());
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function update(Request $request, $id)
    {
        $tyreSize = TyreSize::find($id);
        if (!$tyreSize) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $tyreSize->update($request->all());
        return response()->json(['success' => true, 'data' => $tyreSize]);
    }

    public function destroy($id)
    {
        $tyreSize = TyreSize::find($id);
        if (!$tyreSize) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }
        $tyreSize->delete();
        return response()->json(['success' => true, 'message' => 'Deleted successfully']);
    }
}