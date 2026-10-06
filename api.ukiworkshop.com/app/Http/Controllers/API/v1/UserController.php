<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\API\v1\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Cleanliness;
use App\Models\Branch;
use App\Models\WorkOrderFactureService;
use App\Models\WorkOrderFacturePart;
use App\Models\SalesOrderFactureItem;
use App\Models\WorkOrder;
use App\Models\WorkOrderRequest;
use App\Models\WorkOrderFacture;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderReceive;
use App\Models\WalletTransaction;
use App\Models\CustomerDeposit;
use App\Models\Consumable;
use App\Models\Outcome;
use App\Models\SalesOrderFacture;
use App\Models\SalesOrder;
use App\Models\DeliverySchedule;
use Auth;
use Carbon\Carbon;

class UserController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = User::where("id", "!=", 1)
                        ->order($request)
                        ->filter($request)
                        ->with(["role","branch","province","city","stall","employee_grade","employee_level"]);
            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);

            return successResp("",$result);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = User::with(["role","branch","province","city","stall","employee_grade","employee_level"])->find($id);
            $query->karu = $query->parentUser;
            if($query){
                return successResp("",$query);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function getReport($id, Request $request){
        if(isValidReq($request,'start_date') && isValidReq($request,'end_date')){
            $user = User::with(["branch","employee_grade","employee_level"])->find($id);
            if($user){
                $data['productivity'] = self::getProductivity($user, $request->start_date, $request->end_date);
                $data['actual_work_day'] = Attendance::getTotalWorkDays($user->id, $request->start_date, $request->end_date);
                $data['actual_work_hour'] = Attendance::getTotalWorkHour($user->id, $request->start_date, $request->end_date);
                $data['total_late'] = Attendance::getTotalLate($user->id, $request->start_date, $request->end_date);
                $data['total_early_leave'] = Attendance::getTotalEarlyLeave($user->id, $request->start_date, $request->end_date);
                $data['attendance'] = Attendance::getAttendanceScore($user, $request->start_date, $request->end_date);
                $data['cleanliness'] = Cleanliness::getMonthlyScore($user->id, $request->start_date, $request->end_date);

                // bonus

                $target_absent_percentage = 30;
                $target_absent_value = 30;
                $actual_absent_percentage = $data['attendance'];
                $actual_absent_value = $actual_absent_percentage / 100 * $target_absent_value;

                $target_cleanliness_percentage = 30;
                $target_cleanliness_value = 30;
                $actual_cleanliness_percentage = $data['cleanliness'];
                $actual_cleanliness_value = $actual_cleanliness_percentage / 100 * $target_cleanliness_value;

                $target_sop_percentage = 40;
                $target_sop_value = 40;
                $actual_sop_percentage = $data['productivity'];
                $actual_sop_value = $actual_sop_percentage / 100 * $target_sop_value;

                $data['score'] = ($actual_absent_percentage + $actual_cleanliness_percentage + $actual_sop_percentage) / 3;

                $data['target_revenue'] = self::getRevenueAchieved($user->branch_id, $request->start_date);
                $data['bonus'] = (($user->employee_level->basic_salary * ($user->branch->bonus_percentage/100)) * ($data['target_revenue'] / 100)) * ($data['score'] / 100);
                return successResp("",$data);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } else {
            return errorResp("Date is required",400);
        }
    }

    public function store(Request $request){
        try {

            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'email|unique:users,email',
                'phone' => 'required|unique:users,phone',
                'photo' => 'mimes:jpeg,jpg,png,gif',
                'password' => 'required|min:6',
                'role_id' => 'required',
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }
            $user = Auth::user();
            $req = $request->all();
            if($request->hasFile('photo')){
                $photo = doUpload($request->photo);
                if(!is_array($photo)){
                    return errorResp($photo,422);
                }
                $req['photo'] = $photo['filename'];
            } else if (!empty($req['photo']) && (str_contains($req['photo'], 'http://') || str_contains($req['photo'], 'https://'))) {
                $pos = strpos($req['photo'], '/storage/');
                if ($pos !== false) {
                    $req['photo'] = substr($req['photo'], $pos + strlen('/storage/'));
                }
            }

            $req['password'] = bcrypt($req['password']);
            $req['stall_id'] = isValidReq($request,'stall_id') ? $request->stall_id : 0;
            $req['parent_user_id'] = isValidReq($request,'parent_user_id') ? $request->parent_user_id : 0;
            $req['fl_weekly_bonus'] = isValidReq($request,'fl_weekly_bonus') ? $request->fl_weekly_bonus : false;
            $req['fl_transportation_allowance'] = isValidReq($request,'fl_transportation_allowance') ? $request->fl_transportation_allowance : false;
            $req['fl_montly_bonus'] = isValidReq($request,'fl_montly_bonus') ? $request->fl_montly_bonus : false;
            $store = User::create($req);
            if( $store ){
                return successResp("Berhasil menyimpan data");
            }else{
                return errorResp("Gagal menyimpan data",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function update($id,Request $request){
        try {

            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'email|unique:users,email,'.$id,
                'phone' => 'required|unique:users,phone,'.$id,
                'password' => 'min:6',
                'role_id' => 'required',
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $data = User::find($id);
            if($data){
                $req = $request->all();
                if($request->hasFile('photo')){
                    $photo = doUpload($request->photo);
                    if(!is_array($photo)){
                        return errorResp($photo,422);
                    }
                    $req['photo'] = $photo['filename'];
                } else if (!empty($req['photo']) && (str_contains($req['photo'], 'http://') || str_contains($req['photo'], 'https://'))) {
                    $pos = strpos($req['photo'], '/storage/');
                    if ($pos !== false) {
                        $req['photo'] = substr($req['photo'], $pos + strlen('/storage/'));
                    }
                }
                if($request->has('password')){
                    $req['password'] = bcrypt($req['password']);
                }else{
                    $req['password'] = $data->password;
                }
                $req['stall_id'] = isValidReq($request,'stall_id') ? $request->stall_id : 0;
                $req['parent_user_id'] = isValidReq($request,'parent_user_id') ? $request->parent_user_id : 0;
                $req['fl_weekly_bonus'] = isValidReq($request,'fl_weekly_bonus') ? $request->fl_weekly_bonus : false;
                $req['fl_transportation_allowance'] = isValidReq($request,'fl_transportation_allowance') ? $request->fl_transportation_allowance : false;
                $req['fl_montly_bonus'] = isValidReq($request,'fl_montly_bonus') ? $request->fl_montly_bonus : false;
                $update = $data->update($req);
                if( $update ){
                    return successResp("Berhasil menyimpan data");
                }else{
                    return errorResp("Gagal menyimpan data",422);
                }
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function delete($id){
        try {
            $data = User::find($id);
            if( $data){
                $data->delete();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public static function getProductivityData($user, $start_date = "", $end_date = ""){
        $req = Request::create('', '', [
            'branch_id' => $user->branch_id,
            'start_date' => $start_date == "" ? Carbon::now()->startOfMonth()->toDateString() : $start_date,
            'end_date' => $end_date == "" ? Carbon::now()->endOfMonth()->toDateString() : $end_date,
            // 'start_date' => "2024-10-01",
            // 'end_date' => "2024-11-01",
            "per_page" => "All"
        ]);
        $report = new ReportController;
        $data = [];
        $result = 0;
        switch($user->role_id){
            case"2":
            case"7":
            case"8":
            case"9":
                $data = $report->productivity($req);
            break;
            case"5":
                $data = $report->productivityCashier($req);
            break;
            case"4":
                $data = $report->productivityAdmin($req);
            break;
            case"3":
                $data = $report->productivityPartman($req);
            break;
            case"6":
                $data = $report->productivityKabeng($req);
            break;
        }

        if(isset($data->original)){
            foreach($data->original['data'] as $r){
                if($r->id == $user->id){
                    $data = $r;
                    break;
                }
            }
        }
        if($user->role_id == 6){
            $wo = $data->wo_close;
            $differenceDate = Carbon::create($req->end_date)->diffInDays(Carbon::create($req->start_date)) + 1;
            $data->differenceDate = $differenceDate;
            $data->target = ($data->target / 3 / 26 + (($data->target / 3 / 26 * 10)) / 100) * $differenceDate;

            $data->actual_nett_profit;
			$data->target_nett_profit = $data->target_nett_profit / 3;
        }
        return $data;
    }

    public static function getProductivity($user, $start_date = "", $end_date = ""){
        $req = Request::create('', '', [
            'branch_id' => $user->branch_id,
            'start_date' => $start_date == "" ? Carbon::now()->startOfMonth()->toDateString() : $start_date,
            'end_date' => $end_date == "" ? Carbon::now()->endOfMonth()->toDateString() : $end_date,
            // 'start_date' => "2024-10-01",
            // 'end_date' => "2024-11-01",
            "per_page" => "All"
        ]);
        $report = new ReportController;
        $data = [];
        $result = 0;
        switch($user->role_id){
            case"2":
            case"7":
            case"8":
            case"9":
                $data = $report->productivity($req);
            break;
            case"5":
                $data = $report->productivityCashier($req);
            break;
            case"4":
                $data = $report->productivityAdmin($req);
            break;
            case"3":
                $data = $report->productivityPartman($req);
            break;
            case"6":
                $data = $report->productivityKabeng($req);
            break;
        }

        if(isset($data->original)){
            foreach($data->original['data'] as $r){
                if($r->id == $user->id){
                    $data = $r;
                    break;
                }
            }
        }

        if(isset($data->id)){
            switch($user->role_id){
                case"3": // partman
                    
                    $cancel_paid = $data->po_no_cancel + $data->so_no_cancel;
			        $cancel_all = $data->po_all + $data->so_all;

                    $daily_checked = $data->checked_wo + $data->checked_so;
			        $daily_all = $data->part_wo_all + $data->part_so_all;

                    $result = array_sum([
                        ($data->wo_all > 0 ? (($data->wo_all - $data->wo_partman_open) / $data->wo_all) : 0),
                        ($cancel_all > 0 ? ($cancel_paid / $cancel_all) : 0),
                        ($daily_all > 0 ? ($daily_checked / $daily_all) : 0),
                        ($data->po_checked_all > 0 ? ($data->po_checked / $data->po_checked_all) : 0)
                    ]) / 4 * 100;
                    
                break;
                case"4": // admin
        
                    $paid = $data->recap_wo + $data->recap_so;
			        $facture = $data->wo_facture + $data->so_facture;

                    $sent_paid = $data->wo_recap_sent + $data->so_recap_sent;
			        $sent_facture = $data->wo_recap_all + $data->so_recap_all;

                    $daily_checked = $data->checked_wo + $data->checked_so;
			        $daily_all = $data->part_wo_all + $data->part_so_all;

                    $result = array_sum([
                        ($facture > 0 ? ($paid / $facture) : 0),
                        ($sent_facture > 0 ? ($sent_paid / $sent_facture) : 0),
                        ($daily_all > 0 ? ($daily_checked / $daily_all) : 0),
                        ($data->po_all > 0 ? ($data->po_checked / $data->po_all) : 0)
                    ]) / 4 * 100;
                break;
                case"5": // cashier
                    $paid = ($data->budget_outcome_otc != null ? $data->budget_outcome_otc : 0) + ($data->budget_outcome_po != null ? $data->budget_outcome_po : 0);
			        $all = $data->anggaranOutcome + $data->anggaranPurchase;

                    $ar_paid = $data->ar_payment_paid_wo + $data->ar_payment_paid_so;
			        $ar_all = $data->ar_payment_all_wo + $data->ar_payment_all_so;

                    $debt_paid = $data->debt_payment_paid_po + $data->debt_payment_paid_otc;
			        $debt_all = $data->debt_payment_all_po + $data->debt_payment_all_otc;

                    $pay = $data->wo_pay + $data->wallet_pay + $data->cd_pay + $data->of_pay + $data->so_pay + $data->po_pay;
                    $voidAll = $data->all_void;
                    
                    $result = ((
                        ($paid <= $all ? 1 : 1 - (($all > 0 ? ($paid / $all) : 0) - 1)) +
                        ($ar_all > 0 ? ($ar_paid / $ar_all) : 0) + 
                        ($debt_all > 0 ? ($debt_paid / $debt_all) : 0) +
                        ($voidAll > 0 ? ($pay / $voidAll) : 0)
                    ) / 4) * 100;
                break;
                case"6": // kabeng
        
                    $wo = $data->wo_close;
                    $differenceDate = Carbon::create($req->end_date)->diffInDays(Carbon::create($req->start_date)) + 1;
                    $target = ($data->target / 3 / 26 + (($data->target / 3 / 26 * 10)) / 100) * $differenceDate;

                    $actual_nett_profit = $data->actual_nett_profit;
			        $target_nett_profit = $data->target_nett_profit / 3;
                    $result = array_sum([
                        ($target > 0 ? ($wo / $target) : 0),
                        ($data->wo_rating / 4.5),
                        ($data->total_raport / 80),
                        ($target_nett_profit > 0 ? ($actual_nett_profit / $target_nett_profit) : 0)
                    ]) / 4 * 100;
                break;
                case"7": // mechanic
                case"2": // car_washer
                    $result = (
                        (
                            ($data->budget_prediction_unit_mechanic > 0 
                                ? $data->total_work_order / $data->budget_prediction_unit_mechanic 
                                : 0
                            ) * 40
                        ) +
                        (
                            ($data->budget_prediction_mechanic > 0 
                                ? $data->amount_service / $data->budget_prediction_mechanic 
                                : 0
                            ) * 15
                        ) +
                        (
                            ($data->approval > 0  
                                ? $data->approval / $data->checklist_order 
                                : 0
                            ) * 25
                        ) +
                        (
                            (
                                $data->rating >= 4.5 
                                    ? (100 / 100) 
                                    : ($data->rating / 4.5)
                            ) * 10
                        ) +
                        (
                            ($data->unit_return == 0 
                                ? (100 / 100 )
                                : ($data->total_work_order > 0 
                                    ? (($data->total_work_order - $data->unit_return) / $data->total_work_order) 
                                    : 0
                                )
                            ) * 10
                        )
                    );
                break;
                case"8": // foreman
                    $result = (
                        (
                            ($data->budget_prediction_unit_karu > 0 
                                ? $data->total_work_order_karu / $data->budget_prediction_unit_karu 
                                : 0
                            ) * 40
                        ) +
                        (
                            ($data->budget_prediction_karu > 0 
                                ? $data->amount_service_karu / $data->budget_prediction_karu 
                                : 0
                            ) * 15
                        ) +
                        (
                            ($data->approval_karu > 0  
                                ? $data->approval_karu / $data->checklist_order_karu 
                                : 0
                            ) * 25
                        ) +
                        (
                            (
                                $data->rating_karu >= 4.5 
                                    ? (100 / 100) 
                                    : ($data->rating_karu / 4.5)
                            ) * 10
                        ) +
                        (
                            ($data->unit_return_karu == 0 
                                ? (100 / 100 )
                                : ($data->total_work_order_karu > 0 
                                    ? (($data->total_work_order_karu - $data->unit_return_karu) / $data->total_work_order_karu) 
                                    : 0
                                )
                            ) * 10
                        )
                    );
                break;
                case"9": // sa
                    $result = (
                        (
                            ($data->budget_prediction_unit_sa > 0 
                                ? $data->total_work_order_sa / $data->budget_prediction_unit_sa 
                                : 0
                            ) * 40
                        ) +
                        (
                            ($data->budget_prediction_sa > 0 
                                ? $data->amount_service_sa / $data->budget_prediction_sa 
                                : 0
                            ) * 15
                        ) +
                        (
                            ($data->approval_sa > 0  
                                ? $data->approval_sa / $data->checklist_order_sa 
                                : 0
                            ) * 25
                        ) +
                        (
                            (
                                $data->rating_sa >= 4.5 
                                    ? (100 / 100) 
                                    : ($data->rating_sa / 4.5)
                            ) * 10
                        ) +
                        (
                            ($data->unit_return_sa == 0 
                                ? (100 / 100 )
                                : ($data->total_work_order_sa > 0 
                                    ? (($data->total_work_order_sa - $data->unit_return_sa) / $data->total_work_order_sa) 
                                    : 0
                                )
                            ) * 10
                        )
                    );
                break;
            }
        }

        return $result;
    }

    public static function getRevenueAchieved($branch_id, $date = ""){
        $req = Request::create('', '', [
            'branch_id' => $branch_id,
            'year' => !$date ? Carbon::now()->format('Y') : Carbon::parse($date)->format('Y') ,
            'month' => !$date ? Carbon::now()->format('m') : Carbon::parse($date)->format('m'),
        ]);
        $report = new ReportController;
        $data = $report->monthly($req);
        $result = 0;
        if(isset($data->original)){
            $data = $data->original['data'];
            $result = $data['target_revenue'] > 0 ? (($data['service_income'] + $data['part_income'] - $data['so_facture_income']) / $data['target_revenue']) * 100 : 0;
        }
        return $result;
    }

    public static function getRevenue($branchId, $year, $month){
        $serviceIncome = WorkOrderFactureService::whereHas('facture', function ($query) use ($branchId, $month, $year) {
            $query->where('branch_id', $branchId);
            $query->where('status', '!=', 'cancel');
            $query->whereMonth('date', $month);
            $query->whereYear('date', $year);
        })
        ->sum('subtotal');

        $partIncome = 0;
        $woFacturePartIncome = WorkOrderFacturePart::whereHas('workOrderFacture', function ($query) use ($branchId, $month, $year) {
            $query->where('branch_id', $branchId);
            $query->whereMonth('date', $month);
            $query->whereYear('date', $year);
            $query->where('status', '!=', 'cancel');
        })->sum('subtotal');


        $soFacturePartIncome = SalesOrderFactureItem::whereHas('so_facture', function ($query) use ($branchId, $month, $year) {
            $query->where('branch_id', $branchId);
            $query->whereMonth('date', $month);
            $query->whereYear('date', $year);
            $query->where('status', '!=', 'cancel');
        })->sum('subtotal');

        $partIncome = $woFacturePartIncome + $soFacturePartIncome;

        return $serviceIncome + $partIncome;
    }

    // public function dashboard(){
    public function dashboard(Request $request){
        $user = User::with('branch')->find(Auth::id());
        $branch = Branch::find($user->branch_id);
        if(!$branch){
            return errorResp("Branch  not exist",422);
        }
        $start_date = Carbon::now()->startOfMonth()->toDateString();
        $end_date = Carbon::now()->endOfMonth()->toDateString();
        
        $data['productivity'] = self::getProductivity($user);
        $data['attendance'] = Attendance::getAttendanceScore($user, $start_date, $end_date);
        $data['cleanliness'] = Cleanliness::getMonthlyScore($user->id, $start_date, $end_date);
        $data['personal_score'] = ($data['productivity'] + $data['attendance'] + $data['cleanliness']) / 3;
        $data['target_revenue'] = self::getRevenueAchieved($user->branch_id);

        // calculate grafik total revenue
        // $year = date('Y');
        $year = $request->has('year') ? $request->year : date('Y');

        // --- Ambil target revenue per bulan ---
        $targetRevenueMonthly = [];
        $targetUnitMonthly = [];
        for ($i=1; $i <= 12; $i++) {
            // Tentukan quarter dari bulan
            $quarter = ceil($i / 3);
            // Ambil target revenue quarter
            $targetRevenueQuarter = \App\Models\BudgetPrediction::where('branch_id', $branch->id)
                ->where('year', $year)
                ->where('quarter', $quarter)
                ->where('type', 'revenue')
                ->first();
            $targetRevenueMonthly[$i] = $targetRevenueQuarter ? ($targetRevenueQuarter->amount / 3) : 0;

            // Ambil target unit quarter
            // (khusus branch 4 ambil tipe 'sales_order', selain itu tetap 'unit')
            $targetUnitType = ($branch->id == 4) ? 'sales_order' : 'unit';
            $targetUnitQuarter = \App\Models\BudgetPrediction::where('branch_id', $branch->id)
                ->where('year', $year)
                ->where('quarter', $quarter)
                // ->where('type', 'unit')
                ->where('type', $targetUnitType)
                ->first();
            $targetUnitMonthly[$i] = $targetUnitQuarter ? ($targetUnitQuarter->amount / 3) : 0;
        }

        $months = [];
        $values = [];
        $target_values = [];
        for ($i=1; $i <= 12; $i++) { // Selalu 12 bulan
            $months[] = bulanIndonesia($i);
            // Jika tahun sekarang, dan bulan di masa depan, isi 0
            if ($year == date('Y') && $i > date('n')) {
                $values[] = 0;
            } else {
                $values[] = self::getRevenue($branch->id, $year, $i);
            }
            $target_values[] = $targetRevenueMonthly[$i];
        }
        $data['revenues'] = [
            "year" => $year,
            "months" => $months,
            "values" => $values,
            "target_values" => $target_values
        ];

        // calculate grafik total unit
        // $year = date('Y');
        $months = [];
        $values = [];
        $target_values = [];
        for ($i=1; $i <= 12; $i++) { // Selalu 12 bulan
            $months[] = bulanIndonesia($i);
            if ($year == date('Y') && $i > date('n')) {
                $values[] = 0;
            } else {
                if($branch->id == 4){
                    $values[] = SalesOrder::where('branch_id', $branch->id)
                                ->where('status', '!=', 'cancel')
                                ->whereMonth('date', $i)
                                ->whereYear('date', $year)
                                ->count();
                } else {
                $values[] = WorkOrder::where('status', '!=', 'cancel')
                            ->where('status', '!=', 'pending')
                            ->where('status', '!=', 'draft')
                            ->whereMonth('date', $i)
                            ->whereYear('date', $year)
                            ->where('branch_id', $branch->id)
                            ->count();
                }
            }
            $target_values[] = $targetUnitMonthly[$i];
        }
        $data['units'] = [
            "year" => $year,
            "months" => $months,
            "values" => $values,
            "target_values" => $target_values
        ];

        $data['cards'] = [];
        switch($user->role_id){
            case"9": // sa
                $data['cards'][] = [
                    "name" => "Estimation Left",
                    "icon" => "fa-clock-o",
                    "value" => WorkOrder::where("status","draft")
                                    ->where("created_by_id", $user->id)
                                    ->where("branch_id", $user->branch_id)
                                    ->count()
                ];

                $data['cards'][] = [
                    "name" => "Vehicle On Duty",
                    "icon" => "fa-taxi",
                    "value" => WorkOrder::whereIn("status",["on_progress","checking_karu","checking_sa"])
                                    ->where("created_by_id", $user->id)
                                    ->where("branch_id", $user->branch_id)
                                    ->count()
                ];

                $data['cards'][] = [
                    "name" => "Followed Up",
                    "icon" => "fa-calendar-o",
                    "value" => WorkOrder::where('status', '!=', 'cancel')
                                ->where('status', '!=', 'pending')
                                ->where('status', '!=', 'draft')
                                ->where('date',">=",Carbon::now()->subMonths(3))
                                ->where('date',"<=",Carbon::now())
                                ->where('branch_id', $user->branch_id)
                                ->count()
                ];
            break;
            case"8": //foreman
                $data['cards'][] = [
                    "name" => "New Assignment",
                    "icon" => "fa-user",
                    "value" => WorkOrder::whereIn("status",["on_progress","checking_karu"])
                                    ->where("karu_id", $user->id)
                                    ->where("branch_id", $user->branch_id)
                                    ->count()
                ];

                $data['cards'][] = [
                    "name" => "Vehicle On Duty",
                    "icon" => "fa-taxi",
                    "value" => WorkOrder::whereIn("status",["on_progress","checking_karu","checking_sa"])
                                    ->where("karu_id", $user->id)
                                    ->where("branch_id", $user->branch_id)
                                    ->count()
                ];

                $data['cards'][] = [
                    "name" => "Request Accepted",
                    "icon" => "fa-check",
                    "value" => WorkOrderRequest::join("work_orders","work_orders.id","work_order_requests.work_order_id")
                                    ->whereIn("work_orders.status",["on_progress","checking_karu","checking_sa"])
                                    ->where("work_orders.karu_id", $user->id)
                                    ->where("work_orders.branch_id", $user->branch_id)
                                    ->where("work_order_requests.status","done")
                                    ->count()
                ];
            break;
            case"7": // mechanic
            case"2": // car washer
                $data['cards'][] = [
                    "name" => "Must Be Started",
                    "icon" => "fa-clock-o",
                    "value" => WorkOrder::whereHas('assignments', function($query) use($user){
                                        $query->where("mechanic_id", $user->id)
                                            ->where("status", "waiting_queue");
                                    })
                                    ->whereIn("status",["on_progress"])
                                    ->where("branch_id", $user->branch_id)
                                    ->count()
                ];

                $data['cards'][] = [
                    "name" => "Vehicle On Duty",
                    "icon" => "fa-taxi",
                    "value" => WorkOrder::whereHas('assignments', function($query) use($user){
                                        $query->where("mechanic_id", $user->id)
                                            ->whereIn("status", ['on_progress','pause_progress','waiting_queue']);
                                    })
                                    ->whereIn("status",["on_progress"])
                                    ->where("branch_id", $user->branch_id)
                                    ->count()
                ];
                $data['cards'][] = [
                    "name" => "Part Must Be Taken",
                    "icon" => "fa-taxi",
                    "value" => WorkOrder::whereHas('parts', function($query) use($user){
                                        $query->where("partman_status", 2)
                                            ->where("pickup_by", '');
                                    })
                                    ->whereIn("status",["on_progress"])
                                    ->where("branch_id", $user->branch_id)
                                    ->count()
                ];
            break;
            case"6": //head
                $req = Request::create('', '', [
                    'branch_id' => $user->branch_id,
                    'start_date' => Carbon::now()->startOfMonth()->toDateString(),
                    'end_date' => Carbon::now()->endOfMonth()->toDateString(),
                    "per_page" => "All"
                ]);
                $arr = [];
                $report = new ReportController;
                $report = $report->productivityKabeng($req);

                if(isset($report->original)){
                    foreach($report->original['data'] as $r){
                        if($r->id == $user->id){
                            $arr = $r;
                            break;
                        }
                    }
                }

                $wt = WalletTransaction::whereIn("status",["waiting_approval"])
                        ->where("branch_id", $user->branch_id)
                        ->count();
                $cd = CustomerDeposit::whereIn("status",["waiting_approval"])
                        ->where("branch_id", $user->branch_id)
                        ->count();
                $cons = Consumable::whereIn("status",["review_kabeng"])
                        ->where("branch_id", $user->branch_id)
                        ->count();
                $outcome = Outcome::whereIn("status",["waiting_approve"])
                        ->where("branch_id", $user->branch_id)
                        ->count();
                $po = PurchaseOrder::whereIn("status",["waiting_approval_kabeng"])
                        ->where("branch_id", $user->branch_id)
                        ->count();
                $data['cards'][] = [
                    "name" => "Need Approval",
                    "icon" => "fa-check",
                    "value" => $wt + $cd + $cons + $outcome + $po
                ];

                $data['cards'][] = [
                    "name" => "Vehicle On Duty",
                    "icon" => "fa-taxi",
                    "value" => WorkOrder::whereIn("status",["on_progress","checking_karu","checking_sa"])
                                    ->where("branch_id", $user->branch_id)
                                    ->count()
                ];
                
                $actual = $arr->actual_nett_profit;
			    $target = $arr->target_nett_profit / 3;
                $data['cards'][] = [
                    "name" => "Nett Profit Achieved",
                    "icon" => "fa-money",
                    "size" => "sm", 
                    "value" => format_rupiah($actual) ."/". format_rupiah($target),
                ];

            break;
            case"5": // cashier
                $req = Request::create('', '', [
                    'branch_id' => $user->branch_id,
                    'start_date' => Carbon::now()->startOfMonth()->toDateString(),
                    'end_date' => Carbon::now()->endOfMonth()->toDateString(),
                    "per_page" => "All"
                ]);
                $arr = [];
                $report = new ReportController;
                $report = $report->productivityCashier($req);

                if(isset($report->original)){
                    foreach($report->original['data'] as $r){
                        if($r->id == $user->id){
                            $arr = $r;
                            break;
                        }
                    }
                }

                
                $data['cards'][] = [
                    "name" => "Cust Must Be Paid",
                    "icon" => "fa-users",
                    "value" => WorkOrderFacture::whereHas('customer', function($query) use($user){
                                    $query->whereHas("customer_type", function($sub) use($user){
                                        $sub->where("name","not ilike","%ACCOUNT RECEIVABLE%");
                                    });
                                })
                                ->whereIn("status",["waiting_payment","partial_payment"])
                                ->where("branch_id", $user->branch_id)
                                ->count()
                ];

                
                $ar_paid = $arr->ar_payment_paid_wo + $arr->ar_payment_paid_so;
			    $ar_all = $arr->ar_payment_all_wo + $arr->ar_payment_all_so;

                $data['cards'][] = [
                    "name" => "AR Must Be Paid",
                    "icon" => "fa-money",
                    "value" => $ar_paid ."/". $ar_all,
                ];

                $debt_paid = $arr->debt_payment_paid_po + $arr->debt_payment_paid_otc;
                $debt_all = $arr->debt_payment_all_po + $arr->debt_payment_all_otc;

                $data['cards'][] = [
                    "name" => "Debt Must Be Paid",
                    "icon" => "fa-money",
                    "value" => $debt_paid ."/". $debt_all,
                ];
            break;
            case"4": // admin
                $req = Request::create('', '', [
                    'branch_id' => $user->branch_id,
                    'start_date' => Carbon::now()->startOfMonth()->toDateString(),
                    'end_date' => Carbon::now()->endOfMonth()->toDateString(),
                    "per_page" => "All"
                ]);
                $arr = [];
                $report = new ReportController;
                $report = $report->productivityAdmin($req);

                if(isset($report->original)){
                    foreach($report->original['data'] as $r){
                        if($r->id == $user->id){
                            $arr = $r;
                            break;
                        }
                    }
                }
                
                $paid = $arr->recap_wo + $arr->recap_so;
			    $facture = $arr->wo_facture + $arr->so_facture;
                $data['cards'][] = [
                    "name" => "Must Be Recap",
                    "icon" => "fa-file",
                    "value" => $paid ."/". $facture,
                ];

                $daily_checked = $arr->checked_wo + $arr->checked_so;
                $daily_all = $arr->part_wo_all + $arr->part_so_all;
                $data['cards'][] = [
                    "name" => "Opname Task",
                    "icon" => "fa-check",
                    "value" => $daily_checked ."/". $daily_all,
                ];

                $data['cards'][] = [
                    "name" => "Purchase Order Task",
                    "icon" => "fa-check",
                    "value" => $arr->po_checked ."/". $arr->po_all
                ];

            break;
            case"3": // partman
                $data['cards'][] = [
                    "name" => "Must Be Supplied",
                    "icon" => "fa-truck",
                    "value" => WorkOrder::whereHas('parts', function($query) use($user){
                                    $query->where("partman_status", 1);
                                })
                                ->whereIn("status",["on_progress"])
                                ->where("branch_id", $user->branch_id)
                                ->count()
                ];

                $data['cards'][] = [
                    "name" => "Follow Up Supplier",
                    "icon" => "fa-arrow-up",
                    "value" => PurchaseOrder::whereIn("status",["waiting_delivery"])
                                    ->where("branch_id", $user->branch_id)
                                    ->count()
                ];
                $data['cards'][] = [
                    "name" => "Outstanding Facture",
                    "icon" => "fa-file",
                    "value" => PurchaseOrderReceive::where("status","waiting_facture")
                                    ->where("branch_id", $user->branch_id)
                                    ->count()
                ];
            break;
        };

        // =====================================================================
        // KHUSUS USER DENGAN branch_id = 4 (Custom Cards Dashboard)
        // =====================================================================
        if($user->branch_id == 4){
            // 1. Facture / Sales Order
            // a. Jumlah facture unik per sales_order_id (status != cancel, bulan berjalan, branch sesuai)
            $soFactureCount = SalesOrderFacture::where("branch_id", $user->branch_id)
                                ->where("status", "!=", "cancel")
                                ->whereBetween("date", [
                                    Carbon::now()->startOfMonth()->toDateString(),
                                    Carbon::now()->toDateString()
                                ])
                                ->distinct("sales_order_id")
                                ->count("sales_order_id");

            // b. Jumlah sales order (status != cancel, bulan berjalan = tgl 1 s/d hari ini, branch sesuai)
            $soTotal = SalesOrder::where("branch_id", $user->branch_id)
                            ->where("status", "!=", "cancel")
                            ->whereBetween("date", [
                                Carbon::now()->startOfMonth()->toDateString(),
                                Carbon::now()->toDateString()
                            ])
                            ->count();

            // 2. Waiting Delivery
            $waitingDelivery = DeliverySchedule::where("branch_id", $user->branch_id)
                                ->where("status", "waiting_delivery")
                                ->count();

            // 3. Nett Profit Achieved
            // ACTUAL: ambil langsung dari ReportController::monthly() (persis nilai "Nett Profit"
            // di halaman report/monthly/index.vue) -- dihitung per branch,
            // TIDAK butuh user role head/kabeng, jadi dijamin tidak 0.
            $reqMonthly = Request::create('', '', [
                'branch_id' => $user->branch_id,
                'month' => Carbon::now()->month,
                'year' => Carbon::now()->year,
            ]);

            $monthlyReport = new ReportController;
            $monthlyData = $monthlyReport->monthly($reqMonthly);

            $actual = 0;
            if(isset($monthlyData->original) && isset($monthlyData->original['data']) && isset($monthlyData->original['data']['laba_bersih'])){
                $actual = $monthlyData->original['data']['laba_bersih'];
            }

            // TARGET: BudgetPrediction type 'nett kuartal berjalan, dibagi 3 (target nett per bulan)
            $quarter = ceil(Carbon::now()->month / 3);
            $targetBudget = \App\Models\BudgetPrediction::where('branch_id', $user->branch_id)
                            ->where('year', Carbon::now()->year)
                            ->where('quarter', $quarter)
                            ->where('type', 'nett')
                            ->first();
            $target = $targetBudget ? ($targetBudget->amount / 3) : 0;

            // Override semua cards khusus branch 4
            $data['cards'] = [
                [
                    "name" => "Facture / Sales Order",
                    "icon" => "fa-file",
                    "value" => $soFactureCount . " / " . $soTotal,
                ],
                [
                    "name" => "Waiting Delivery",
                    "icon" => "fa-truck",
                    "value" => $waitingDelivery
                ],
                [
                    "name" => "Nett Profit Achieved",
                    "icon" => "fa-money",
                    "size" => "sm",
                    "value" => format_rupiah($actual) . "/" . format_rupiah($target),
                ],
            ];
        }

        $work_days = Attendance::getTotalWorkDays($user->id, $start_date, $end_date);
        $target_days = $user->branch->montly_work_day > 0 ? $user->branch->montly_work_day : 1;
        $data['battery_bar'] = round(($work_days / $target_days) * 100, 1);

        return successResp("Berhasil mengambil data", $data);
    }
}
