<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UniquePart;
use Illuminate\Support\Facades\Validator;

class UniquePartController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->per_page ?? 10;
        $userBranchId = auth()->user()->branch_id;
        // Ambil semua unique_parts yang relasi part-nya punya part_branches dengan branch_id user
        $query = UniquePart::with(['division', 'typeOfPart', 'branch', 'part.partBranches'])
            ->whereHas('part.partBranches', function($q) use ($userBranchId) {
                $q->where('branch_id', $userBranchId);
            });

        // Search by name or code
        if ($request->key) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'ilike', '%' . $request->key . '%')
                  ->orWhere('code', 'ilike', '%' . $request->key . '%')
                  ->orWhere('other_name', 'ilike', '%' . $request->key . '%')
                  ->orWhereHas('part', function($q2) use ($request) {
                      $q2->where('merk', 'ilike', '%' . $request->key . '%');
                  });
            });
        }

        // Order & Sort
        $orderby = $request->orderby ?? 'id';
        $sort = $request->sort ?? 'desc';
        $query->orderBy($orderby, $sort);

        $data = $query->paginate($perPage);

         // Ambil price dan on_hand dari part_branches, merk dari parts
        $data->getCollection()->transform(function($item) use ($userBranchId) {
            // Ambil relasi part
            $part = $item->part;
            // Ambil part_branch untuk branch user
            $partBranch = $part ? $part->partBranches->where('branch_id', $userBranchId)->first() : null;
            $item->price = $partBranch ? $partBranch->price : null;
            $item->on_hand = $part ? $part->stock : null;
            $item->merk = $part ? $part->merk : null;
            return $item;
        });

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
        $data = UniquePart::with(['division', 'typeOfPart', 'branch'])->find($id);
        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function store(Request $request)
    {
        $rules = [
            'division_id' => 'required|exists:divisions,id',
            'part_id' => 'required|exists:parts,id',
            'code' => 'required|string|max:255|unique:unique_parts,code',
            'name' => 'required|string|max:255',
            'other_name' => 'nullable|string|max:255',
            'on_hand' => 'nullable|integer',
            'price' => 'nullable|integer',
            'branch_id' => 'required|exists:branches,id',
        ];

        // Jika division ban, type_of_part_id boleh 0/tidak valid
        if ($request->division_id == 9) {
            $rules['type_of_part_id'] = 'nullable|integer|min:0';
            $request->merge(['type_of_part_id' => 1]);
        } else {
            $rules['type_of_part_id'] = 'required|exists:type_of_parts,id';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $data = UniquePart::create($request->all());
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function update(Request $request, $id)
    {
        $uniquePart = UniquePart::find($id);
        if (!$uniquePart) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }

        $rules = [
            'division_id' => 'required|exists:divisions,id',
            'part_id' => 'required|exists:parts,id',
            'code' => 'required|string|max:255|unique:unique_parts,code,' . $id,
            'name' => 'required|string|max:255',
            'other_name' => 'nullable|string|max:255',
            'on_hand' => 'nullable|integer',
            'price' => 'nullable|integer',
            'branch_id' => 'required|exists:branches,id',
        ];

        // Jika division ban, type_of_part_id boleh 0/tidak valid
        if ($request->division_id == 9) {
            $rules['type_of_part_id'] = 'nullable|integer|min:0';
            $request->merge(['type_of_part_id' => 1]);
        } else {
            $rules['type_of_part_id'] = 'required|exists:type_of_parts,id';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $uniquePart->update($request->all());
        return response()->json(['success' => true, 'data' => $uniquePart]);
    }

    public function destroy($id)
    {
        $uniquePart = UniquePart::find($id);
        if (!$uniquePart) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }
        $uniquePart->delete();
        return response()->json(['success' => true, 'message' => 'Deleted successfully']);
    }

    public function byPartId($partId)
    {
        $data = UniquePart::with(['division', 'typeOfPart', 'branch', 'part.partBranches'])
            ->where('part_id', $partId)
            ->first();

        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }
        return response()->json(['success' => true, 'data' => $data]);
    }
}