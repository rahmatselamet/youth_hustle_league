<?php

namespace App\Exports;

use App\Models\Part;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class PartExport implements FromView
{

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $take = ($this->request->page - 1) * $this->request->limit;
        $query = Part::query();
        // Filter hanya part yang punya part_branches untuk branch_id yang dipilih
        if ($this->request->branch_id) {
            $query->whereHas('partBranches', function($q) {
                $q->where('branch_id', $this->request->branch_id);
            });
        }
        $parts = $query->with(['partBranches' => function($q) {
            if ($this->request->branch_id) {
                $q->where('branch_id', $this->request->branch_id);
            }
        }])->offset($take)->limit($this->request->limit)->orderBy("id","asc")->get();
        return view('export.part', ['parts' => $parts]);
    }
}
