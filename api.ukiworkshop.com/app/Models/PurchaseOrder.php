<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Models\Branch;
use App\Models\PurchaseOrderItem;
use Carbon\Carbon;

class PurchaseOrder extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'no',
        'wo_id',
        'so_id',
        'branch_id',
        'date',
        'expired_at',
        'supplier_type',
        'supplier_id',
        'supplier_detail',
        'subtotal',
        'discount',
        'grand_total',
        'request_amount',
        'status',
        'status_payment',
        'partman_id',
        'partman_detail',
        'kabeng_id',
        'kabeng_detail',
        'kasir_id',
        'kasir_detail',
        'reject_reason',
        'note',
        'cancel_reason'
    ];

    protected $appends = ['status_display', 'status_payment_display', 'print_url'];

    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $branch = Branch::find($model->branch_id);
            if ($branch) {
                $model->no = 'PO' . $branch->code . date('ym');
                $query = PurchaseOrder::where("no","like",$model->no.'%')->orderBy("no","desc")->first();
                if(!$query){
                    $model->no = $model->no . "0001";
                } else {
                    $inc = substr($query->no,-4) + 1;
                    $model->no = $model->no . str_pad($inc, 4, '0', STR_PAD_LEFT);
                }
                $model->save();
            }
        });
    }

    public function getPartmanDetailAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }

    public function getKabengDetailAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }

    public function getKasirDetailAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }

    public function getSupplierDetailAttribute($val)
    {
        $relation = $this->supplier;
        if (!$relation) {
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getPrintUrlAttribute()
    {
        return url('api/v1/purchase-order/print/' . $this->id);
    }

    /**
     * Get the branch for the branch_id.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function wo()
    {
        return $this->belongsTo("App\Models\WorkOrder", "wo_id");
    }

    public function so()
    {
        return $this->belongsTo("App\Models\SalesOrder", "so_id");
    }

    public function receives()
    {
        return $this->hasMany("App\Models\PurchaseOrderReceive", "purchase_order_id");
    }

    public function items()
    {
        return $this->hasMany("App\Models\PurchaseOrderItem", "purchase_order_id");
    }

    public function factures()
    {
        return $this->hasMany("App\Models\PurchaseOrderFacture", "purchase_order_id");
    }

    public function supplier()
    {
        return $this->belongsTo("App\Models\Supplier", "supplier_id");
    }

    protected function getStatusDisplayAttribute($val)
    {
        switch ($this->status) {
            case 'pending':
                return 'Pending';
                break;
            case 'revision':
                return 'Revision';
                break;
            case 'waiting_approval_kabeng':
                return 'Waiting Approval W.Head';
                break;
            case 'waiting_approval_kasir':
                return 'Waiting Approval Cashier';
                break;
            case 'waiting_delivery':
                return 'Waiting Delivery';
                break;
            case 'received':
                return 'Received';
                break;
            case 'reject_kabeng':
                return 'Rejected By W.Head';
                break;
            case 'reject_kasir':
                return 'Rejected By Cashier';
                break;
            case 'cancel':
                return 'Cancel';
                break;
        }
    }

    protected function getStatusPaymentDisplayAttribute($val)
    {
        switch ($this->status_payment) {
            case 'waiting_facture':
                return 'Waiting Facture';
                break;
            case 'waiting_payment':
                return 'Waiting Payment';
                break;
            case 'partial_payment':
                return 'Partial Payment';
                break;
            case 'paid':
                return 'Paid';
                break;
        }
    }

    public function scopeOrder($query, $request)
    {
        if (isValidReq($request, 'orderby') && isValidReq($request, 'sort')) {
            return $query->orderby($request->orderby, $request->sort);
        }
    }

    public function scopeFilter($query, $request)
    {
        if (isValidReq($request, 'key')) {
            $query->where(function ($sub) use ($request) {
                $sub->orWhere("no", "ilike", '%' . $request->key . '%');

                // Tambahan pencarian berdasarkan kode part
                $sub->orWhereHas('items.part', function ($query) use ($request) {
                   $query->where('code', 'ilike', '%' . $request->key . '%');
                }); 
            });
        }
        if (isValidReq($request, 'start_date')) {
            $query->whereDate("date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }
        if (isValidReq($request, 'end_date')) {
            $query->whereDate("date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }
        if (isValidReq($request, 'expired_at')) {
            $query->whereDate("expired_at", Carbon::parse($request->expired_at)->format('Y-m-d'));
        }
        if (isValidReq($request, 'branch_id')) {
            $query->where("branch_id", $request->branch_id);
        }
        if (isValidReq($request, 'supplier_id')) {
            $query->where("supplier_id", $request->supplier_id);
        }
        if (isValidReq($request, 'employee_id')) {
            $query->where("partman_id", $request->employee_id);
        }
        if (isValidReq($request, 'supplier_type')) {
            $query->where("supplier_type", $request->supplier_type);
        }
        if (isValidReq($request, 'status')) {
            if ($request->status == 'approve') {
                $query->whereIn("status", ["waiting_delivery", "received"]);
            } else if ($request->status == 'has_receive') {
                $query->whereHas('receives', function ($subquery) {
                    return $subquery->where('status', "waiting_facture");
                });
            } else {
                $query->where("status", $request->status);
            }
        }

        if (isValidReq($request, 'status_payment')) {
            $query->where("status_payment", $request->status_payment);
        }
    }

    public function setItems($purchase_order_id, $wo_id, $so_id, $items)
    {
        if (is_array($items)) {
            $array = [];
            foreach ($items as $v) {
                $array[] = [
                    "purchase_order_id" => $purchase_order_id,
                    "wo_id" => $wo_id,
                    "so_id" => $so_id,
                    "part_id" => $v['part']['id'],
                    "part_name" => $v['part']['part_name'],
                    "qty" => $v['qty'],
                    "price" => toInteger($v['part']['hpp']),
                    "subtotal" => $v['qty'] * toInteger($v['part']['hpp']),
                    "part_detail" => json_encode($v['part']),
                    "note" => $v['note'],
                    "created_at" => now(),
                    "updated_at" => now(),
                ];
            }
            PurchaseOrderItem::where("purchase_order_id", $purchase_order_id)->delete();
            if (count($array)) {
                PurchaseOrderItem::insert($array);
            }
        }
    }
}
