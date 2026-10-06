<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'branch_id', 'user_id','role_id',
        'module_type', 'module_id','title',
        'message', 'is_read'
    ];

    protected $appends = ['link'];

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->where("title","ilike",'%'.$request->key.'%');
            });
        }
        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);;
        }
        if(isValidReq($request,'user_id')){
            $query->where("user_id",$request->user_id);;
        }
        if(isValidReq($request,'role_id')){
            $query->where("role_id",$request->role_id);;
        }
        if(isValidReq($request,'is_read')){
            $query->where("is_read",$request->is_read);;
        }
    }

    public function getLinkAttribute(){
        $link = '';
        $web_url = env('WEB_URL');
        switch($this->module_type){
            case"WO":
                $link = $web_url .'/#/work-order/view/' . $this->module_id;
            break;
            case"CREATE_WO_FACTURE":
                $link = $web_url .'/#/work-order-facture/add';
            break;
            case"WO_FACTURE":
                $link = $web_url .'/#/work-order-facture/view/' . $this->module_id;
            break;
            case"SO_FACTURE":
                $link = $web_url .'/#/sales-order-facture/view/' . $this->module_id;
            break;
            case "CREATE_SO_FACTURE":
                $link = $web_url . '/#/sales-order-facture/add';
            break;
            case"PO":
                $link = $web_url .'/#/purchase-order/view/' . $this->module_id;
            break;
            case"PO_FACTURE":
                $link = $web_url .'/#/purchase-order-facture/view/' . $this->module_id;
            break;
            case"CONSUMABLE":
                $link = $web_url .'/#/consumable/view/' . $this->module_id;
            break;
            case"OC":
                $link = $web_url .'/#/outcome/view/' . $this->module_id;
            break;
            case"OC_FACTURE":
                $link = $web_url .'/#/outcome-facture/view/' . $this->module_id;
            break;
            case"CD":
                $link = $web_url .'/#/customer-deposit/view/' . $this->module_id;
            break;
            case"CD_TRANSFER":
                $link = $web_url .'/#/customer-deposit/view/' . $this->module_id;
            break;
            case"CD_REFUND":
                $link = $web_url .'/#/customer-deposit/view/' . $this->module_id;
            break;
            case"WT":
                $link = $web_url .'/#/wallet-transaction/view/' . $this->module_id;
            break;
            case"PERSONAL_TASK":
                $link = $web_url . '/#/dashboard?showTaskPersonal=1';
            break;
            case"DUTY_PERMISSION":
                $link = $web_url .'/#/duty-permission/view/' . $this->module_id;
            break;
            case"PWC":
                $link = $web_url .'/#/part-warranty-claim/view/' . $this->module_id;
            break;
            case "DELIVERY_SCHEDULE":
                $link = $web_url . '/#/delivery-schedule';
            break;
        }
        return $link;
    }
}