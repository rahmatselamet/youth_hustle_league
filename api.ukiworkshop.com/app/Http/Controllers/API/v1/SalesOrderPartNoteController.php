<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SalesOrderPartNote;
use Illuminate\Support\Facades\Auth;

class SalesOrderPartNoteController extends Controller
{
    public function index(Request $request, $salesOrderId)
    {
        $notes = SalesOrderPartNote::with('part')
            ->where('sales_order_id', $salesOrderId)
            ->get();
        return successResp('', $notes);
    }

    public function store(Request $request, $salesOrderId)
    {
        $data = $request->validate([
            'part_id' => 'required|exists:parts,id',
            'qty' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);
        $data['sales_order_id'] = $salesOrderId;
        $data['created_by'] = Auth::id();
        $data['branch_id'] = Auth::user()->branch_id;
        $data['status'] = 'pending';
        $note = SalesOrderPartNote::create($data);
        return successResp('Note added', $note);
    }

    public function update(Request $request, $id)
    {
        $note = SalesOrderPartNote::findOrFail($id);
        $note->update($request->only(['qty', 'note', 'status']));
        return successResp('Note updated', $note);
    }

    public function destroy($id)
    {
        $note = SalesOrderPartNote::findOrFail($id);
        $note->delete();
        return successResp('Note deleted');
    }

    public function syncStatus($salesOrderId)
    {
        // Ambil semua part notes dan items
        $notes = \App\Models\SalesOrderPartNote::where('sales_order_id', $salesOrderId)->get();
        $items = \App\Models\SalesOrderItem::where('sales_order_id', $salesOrderId)->get();

        foreach ($notes as $note) {
            $item = $items->first(function($i) use ($note) {
                return $i->part_id == $note->part_id && $i->qty == $note->qty;
            });
            $newStatus = $item ? 'completed' : 'pending';
            if ($note->status !== $newStatus) {
                $note->status = $newStatus;
                $note->save();
            }
        }   
        return successResp('Status synced');
    }
}