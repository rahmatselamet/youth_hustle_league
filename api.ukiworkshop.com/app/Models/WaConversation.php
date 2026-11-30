<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaConversation extends Model
{
    protected $fillable = [
        'branch_id',
        'phone',
        'customer_id',
        'state',
        'context',
        'greeted_on',
        'handoff_at',
        'last_inbound_at',
        'last_outbound_at',
    ];

    protected $casts = [
        'context' => 'array',
        'greeted_on' => 'date',
        'handoff_at' => 'datetime',
        'last_inbound_at' => 'datetime',
        'last_outbound_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo("App\Models\Customer", "customer_id");
    }

    public function messages()
    {
        return $this->hasMany("App\Models\WaMessage", "wa_conversation_id");
    }

    public function scopeOrder($query, $request)
    {
        if (isValidReq($request, 'orderby') && isValidReq($request, 'sort')) {
            return $query->orderby($request->orderby, $request->sort);
        }
    }

    public function scopeFilter($query, $request)
    {
        if (isValidReq($request, 'phone')) {
            $query->where("phone", "ilike", '%' . $request->phone . '%');
        }

        if (isValidReq($request, 'state')) {
            $query->where("state", $request->state);
        }

        if (isValidReq($request, 'branch_id')) {
            $query->where("branch_id", $request->branch_id);
        }
    }
}
