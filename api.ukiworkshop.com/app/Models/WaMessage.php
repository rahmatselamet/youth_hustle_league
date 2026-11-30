<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaMessage extends Model
{
    protected $fillable = [
        'wa_conversation_id',
        'branch_id',
        'wa_message_id',
        'direction',
        'type',
        'body',
        'payload',
        'llm_output',
        'sales_order_id',
        'status',
        'error',
    ];

    protected $casts = [
        'payload' => 'array',
        'llm_output' => 'array',
    ];

    public function conversation()
    {
        return $this->belongsTo("App\Models\WaConversation", "wa_conversation_id");
    }

    public function salesOrder()
    {
        return $this->belongsTo("App\Models\SalesOrder", "sales_order_id");
    }

    public function scopeOrder($query, $request)
    {
        if (isValidReq($request, 'orderby') && isValidReq($request, 'sort')) {
            return $query->orderby($request->orderby, $request->sort);
        }
    }

    public function scopeFilter($query, $request)
    {
        if (isValidReq($request, 'direction')) {
            $query->where("direction", $request->direction);
        }

        if (isValidReq($request, 'status')) {
            $query->where("status", $request->status);
        }

        if (isValidReq($request, 'wa_conversation_id')) {
            $query->where("wa_conversation_id", $request->wa_conversation_id);
        }

        if (isValidReq($request, 'branch_id')) {
            $query->where("branch_id", $request->branch_id);
        }
    }
}
