<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\API\v1\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Payslip;
use App\Models\PayslipItem;
use App\Models\User;
use App\Models\Branch;
use App\Models\Attendance;
use App\Models\Cleanliness;
use App\Models\SopScore;
use App\Models\LoanInstallment;
use App\Models\Outcome;
use Carbon\Carbon;
use Auth;
use PDF;

class PayslipController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = Payslip::with('items') // <-- tambahkan ini
                        ->order($request)
                        ->filter($request);

            // Filter tanggal created_at >= min_created_at jika ada ( agar data payslip lama tidak muncul )
            if ($request->has('min_created_at') && $request->min_created_at) {
                $query->whereDate('created_at', '>=', $request->min_created_at);
            }

            // Tambahkan filter supaya outcome payslip modal tidak double
            if ($request->has('exclude_outcome_payslip') && $request->exclude_outcome_payslip) {
                $purposeId = $request->input('outcome_purpose_id');
                // Ambil payslip_id yang sudah dipakai di outcome dengan status selain reject/cancel
                $usedPayslipIdsQuery = \App\Models\OutcomePayslip::query()
                    ->whereHas('outcome', function($q) {
                        $q->whereNotIn('status', ['reject', 'cancel']);
                    });
                if ($purposeId) {
                    $usedPayslipIdsQuery->where('outcome_purpose_id', $purposeId);
                }
                $usedPayslipIds = $usedPayslipIdsQuery->pluck('payslip_id')->toArray();
                $query->whereNotIn('id', $usedPayslipIds);
            }

            // Tambahkan filter hanya payslip yang punya Monthly Bonus
            if ($request->has('has_monthly_bonus') && $request->has_monthly_bonus) {
                $query->whereHas('items', function($q) {
                    $q->where('name', 'Monthly Bonus');
                });
            }
            
            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = Payslip::with('items')->find($id);
            if($query){
                return successResp("",$query);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public static function getProductivity($user, $request){
        $req = Request::create('', '', [
            'branch_id' => $user->branch_id,
            'start_date' => $request->start_date_bonus,
            'end_date' => $request->end_date_bonus,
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

    public static function getRevenueAchieved($branch_id, $request){
        $req = Request::create('', '', [
            'branch_id' => $branch_id,
            'year' => Carbon::parse($request->start_date_bonus)->format('Y'),
            'month' => Carbon::parse($request->start_date_bonus)->format('m')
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

    public function generate(Request $request){
        try {

            $validator = Validator::make($request->all(), [
                'start_date' => 'required',
                'end_date' => 'required',
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $user = Auth::user();
            $branch = Branch::find($user->branch_id);
            if(!$branch){
                return errorResp("Branch  not exist",422);
            }

            // if(Payslip::where("branch_id", $user->branch_id)
            //         ->whereRaw("'".$request->start_date."' >= start_date and '". $request->start_date."' <= end_date")
            //         ->orWhereRaw("'".$request->end_date."' >= start_date and '". $request->end_date. "' <= end_date")
            //         ->orWhereRaw("'".$request->start_date."' <= start_date and '". $request->end_date."' >= end_date")
            //         ->exists()){
            //     return errorResp("Payslip for selected period have generated",422);
            // }

            // kodingan untuk generate bonus tapi tidak sortir per user
            //if($request->has('fl_generate_bonus') && $request->fl_generate_bonus == true){
            //    if(Payslip::where("branch_id", $user->branch_id)
            //        ->whereRaw("'".$request->start_date_bonus."' >= start_date_bonus and '". $request->start_date_bonus."' <= end_date_bonus")
            //        ->orWhereRaw("'".$request->end_date_bonus."' >= start_date_bonus and '". $request->end_date_bonus. "' <= end_date_bonus")
            //        ->orWhereRaw("'".$request->start_date_bonus."' <= start_date_bonus and '". $request->end_date_bonus."' >= end_date_bonus")
            //        ->exists()){
            //        return errorResp("Monthly Bonus for selected period have generated.",422);
            //    }
            //}

            // Validasi: Cek outcome pinjaman karyawan di cabang ini yang belum di-paid
            //$outcomeLoanUnpaid = Outcome::where('outcome_purpose_id', 20)
            //    ->whereColumn('tenor', '!=', 'installment')
            //    ->whereNotIn('status', ['paid', 'cancel', 'reject'])
            //    ->whereHas('employee', function($q) use ($user) {
            //        $q->where('branch_id', $user->branch_id);
            //    })
            //    ->exists();

            //if ($outcomeLoanUnpaid) {
            //    return errorResp("There is an employee loan that has not been paid. Please complete the outcome first", 422);
            //}

            // Validasi: Cek outcome pinjaman karyawan di cabang ini yang belum di-paid
            $outcomeLoanUnpaidList = Outcome::where('outcome_purpose_id', 20)
                ->whereColumn('tenor', '!=', 'installment')
                ->whereNotIn('status', ['paid', 'cancel', 'reject'])
                ->whereHas('employee', function($q) use ($user) {
                    $q->where('branch_id', $user->branch_id);
                })
                ->with(['employee'])
                ->get();

            if ($outcomeLoanUnpaidList->count() > 0) {
                $outcomeList = $outcomeLoanUnpaidList->map(function($o, $idx) {
                    return ($idx+1) . ". Outcome No. : {$o->no} | Name : " . ($o->employee ? $o->employee->name : '-') . " | Status : {$o->status}";
                })->implode("\n");
                $fullMessage = "There is an employee loan that has not been paid. Please complete the outcome first.\n\nList of Outcome:\n$outcomeList";
                return errorResp($fullMessage, 422);
            }

            $employees = User::where("branch_id", $user->branch_id)
                            ->with(["employee_grade","employee_level","branch"])
                            ->where("status","!=",'Inactive')
                            ->get();

            $mismatchEmployees = [];
            foreach ($employees as $emp) {
                if (Attendance::hasShiftMismatch($emp->id, $request->start_date, $request->end_date)) {
                    $mismatchEmployees[] = $emp->name;
                }
            }
            if (count($mismatchEmployees) > 0) {
                return errorResp(
                    "There are attendance data with shift mismatch. Please correct them first before generating payslip.\n\nList :\n- " .
                    implode("\n- ", $mismatchEmployees), 422
                );
            }

            $target_revenue = 0;
            if($request->has('fl_generate_bonus') && $request->fl_generate_bonus == true){
                $target_revenue = self::getRevenueAchieved($user->branch_id, $request);
            }
            $skippedEmployees = []; // Tambahkan ini sebelum foreach
            $loanSkippedEmployees = []; // Tambahkan ini

            // foreach($employees as $emp){
            //     // Cek sudah ada payslip untuk employee & periode ini
            //     $isExist = Payslip::where('employee_id', $emp->id)
            //         ->where('branch_id', $emp->branch_id)
            //         ->where('start_date', $request->start_date)
            //         ->where('end_date', $request->end_date)
            //         ->exists();
            //     if ($isExist) {
            //         $skippedEmployees[] = $emp->name; // Simpan nama yang di-skip
            //         continue;
            //     }

            foreach($employees as $emp){
                // Validasi overlap payslip per karyawan
                $isOverlap = Payslip::where('employee_id', $emp->id)
                    ->where('branch_id', $emp->branch_id)
                    ->where(function($q) use ($request) {
                        $q->where('start_date', '<=', $request->end_date)
                        ->where('end_date', '>=', $request->start_date);
                    })
                    ->exists();
                if ($isOverlap) {
                    $skippedEmployees[] = $emp->name;
                    continue;
                }

                $actual_work_hours = Attendance::getTotalWorkHour($emp->id, $request->start_date, $request->end_date);
                if($actual_work_hours > 0) {
                    $payslip = new Payslip;
                    $payslip->no = date('ymdhis');
                    $payslip->branch_id = $emp->branch_id;
                    $payslip->employee_id = $emp->id;
                    $payslip->employee_detail = json_encode($emp);
                    $payslip->start_date = $request->start_date;
                    $payslip->end_date = $request->end_date;
                    $payslip->fl_generate_bonus = $request->fl_generate_bonus;
                    $payslip->start_date_bonus = $request->start_date_bonus;
                    $payslip->end_date_bonus = $request->end_date_bonus;
                    $payslip->total_work_hours = $branch->weekly_work_day * $branch->daily_work_hour;
                    $payslip->actual_work_hours = $actual_work_hours;
                    $payslip->take_home_pay = 0;
                    $payslip->status = "approved";
                    $payslip->created_by = json_encode($user);
                    $payslip->updated_by = json_encode($user);
                    $payslip->save();



                    $total_days =  Attendance::getTotalWorkDays($emp->id, $request->start_date, $request->end_date);

                    // basic  salary
                    $salary_per_minute = 0;
                    if($total_days > 0 && $emp->employee_level){
                        $salary_per_day = $emp->employee_level->basic_salary / $branch->montly_work_day;
                        $salary_per_minute = $emp->employee_level->basic_salary / $branch->montly_work_day / $branch->daily_work_hour / 60;
                        $item = new PayslipItem;
                        $item->payslip_id = $payslip->id;
                        $item->type = "D";
                        $item->name = "Basic Salary";
                        $item->note = "Basic Salary (Gaji Pokok)";
                        $item->amount = toInteger($salary_per_day * $total_days);
                        $item->save();
                    }

                    // overtime
                    $overtime = 0;
                    if($payslip->actual_work_hours > $payslip->total_work_hours){
                        $overtime = formatedNumber($payslip->actual_work_hours - $payslip->total_work_hours) * ($salary_per_minute * 60) / 3;
                    }
                    $item = new PayslipItem;
                    $item->payslip_id = $payslip->id;
                    $item->type = "D";
                    $item->name = "Overtime";
                    $item->note = "Overtime";
                    $item->amount = $overtime ;
                    $item->save();

                    if($emp->fl_weekly_bonus == true){
                        // weekly bonus
                        $item = new PayslipItem;
                        $item->payslip_id = $payslip->id;
                        $item->type = "D";
                        $item->name = "Weekly Bonus";
                        $item->note = "Weekly Bonus (Uang Kerajinan)";
                        $item->amount = $payslip->actual_work_hours >= $payslip->total_work_hours ? $branch->weekly_bonus : 0;
                        $item->save();
                    }
                    
                    if($emp->fl_transportation_allowance == true){
                        // transportation
                        $item = new PayslipItem;
                        $item->payslip_id = $payslip->id;
                        $item->type = "D";
                        $item->name = "Transportation Allowance";
                        $item->note = "Transportation Allowance (Uang Transport)";
                        $item->amount = ($total_days > 0 && $branch->transportation_allowance) ? $total_days  * $branch->transportation_allowance :  0;
                        $item->save();
                    }

                    if($emp->fl_meal_allowance == true){
                        // meal allowance
                        $item = new PayslipItem;
                        $item->payslip_id = $payslip->id;
                        $item->type = "D";
                        $item->name = "Meal Allowance";
                        $item->note = "Meal Allowance (Uang Makan)";
                        $item->amount = ($total_days > 0 && $branch->meal_allowance) ? $total_days  * $branch->meal_allowance :  0;
                        $item->save();
                    }
                    
                    //employee loan
                    $outcome = Outcome::where("employee_id", $emp->id)
                                    ->whereHas("outcomePurpose",function($sub){
                                        $sub->where("code",'020');
                                    })
                                    ->whereIn("status", ["paid"])
                                    ->whereRaw("total_payment < request_amount")
                                    ->first();

                    $loanAmount = $outcome ? $outcome->payment_per_installment : 0;

                    // Cek apakah take home pay cukup untuk membayar cicilan pinjaman
                    // Hitung THP SEMENTARA (tanpa potongan loan)
                    $tempTHP = $payslip->calculateTHP($payslip->id);

                    // Jika take home pay cukup, tambahkan installment
                    $loanSkipped = false;
                    if ($outcome && $tempTHP >= $loanAmount) {
                        $item = new PayslipItem;
                        $item->payslip_id = $payslip->id;
                        $item->type = "K";
                        $item->name = "Employee Loan";
                        $item->note = "Employee Loan (Potongan Hutang Mingguan)";
                        $item->amount = $loanAmount;
                        $item->save();

                        $loan = new LoanInstallment;
                        $loan->employee_id = $emp->id;
                        $loan->outcome_id = $outcome->id;
                        $loan->installment = $outcome->installment + 1;
                        $loan->amount = $loanAmount;
                        $loan->save();

                        $outcome->installment = $loan->installment;
                        $outcome->total_payment = $outcome->total_payment + $loan->amount;
                        $outcome->save();
                    } else if ($outcome && $loanAmount > 0) {
                        $loanSkipped = true;
                        $loanSkippedEmployees[] = $emp->name; // Simpan nama yang loan-nya di-skip
                        // Tetap tampilkan item di payslip, tapi amount = 0
                        $item = new PayslipItem;
                        $item->payslip_id = $payslip->id;
                        $item->type = "K";
                        $item->name = "Employee Loan";
                        $item->note = "You Have Installments, But Your Balance is Not Enough";
                        $item->amount = 0;
                        $item->save();
                    }


                    // late
                    $late_minutes = Attendance::getTotalLate($emp->id, $request->start_date, $request->end_date);
                    $item = new PayslipItem;
                    $item->payslip_id = $payslip->id;
                    $item->type = "K";
                    $item->name = "Late";
                    $item->note = "Penalty for arriving late (Potongan datang terlambat)";
                    $item->amount = $late_minutes * $salary_per_minute;
                    $item->save();

                    // early leave
                    $late_minutes = Attendance::getTotalEarlyLeave($emp->id, $request->start_date, $request->end_date);
                    $item = new PayslipItem;
                    $item->payslip_id = $payslip->id;
                    $item->type = "K";
                    $item->name = "Late";
                    $item->note = "Early Leave (Potongan pulang awal)";
                    $item->amount = $late_minutes * $salary_per_minute;
                    $item->save();

                        // monthly bonus
                    if($request->has('fl_generate_bonus') && $request->fl_generate_bonus == true && $emp->employee_level){

                        $productivity = self::getProductivity($emp, $request);
                        
                        // get absent score
                        $payslip->target_absent_percentage = 30;
                        $payslip->target_absent_value = 30;
                        $payslip->actual_absent_percentage = Attendance::getAttendanceScore($emp, $request->start_date_bonus, $request->end_date_bonus);
                        $payslip->actual_absent_value = $payslip->actual_absent_percentage / 100 * $payslip->target_absent_value;

                        $payslip->target_cleanliness_percentage = 30;
                        $payslip->target_cleanliness_value = 30;
                        $payslip->actual_cleanliness_percentage = Cleanliness::getMonthlyScore($emp->id, $request->start_date_bonus, $request->end_date_bonus);
                        $payslip->actual_cleanliness_value = $payslip->actual_cleanliness_percentage / 100 * $payslip->target_cleanliness_value;

                        $payslip->target_sop_percentage = 40;
                        $payslip->target_sop_value = 40;
                        $payslip->actual_sop_percentage = $productivity;
                        $payslip->actual_sop_value = $payslip->actual_sop_percentage / 100 * $payslip->target_sop_value;

                        $payslip->final_score = (($payslip->actual_absent_percentage + $payslip->actual_cleanliness_percentage + $payslip->actual_sop_percentage) / 3);
                        $payslip->score_criteria = $payslip->final_score;

                        $item = new PayslipItem;
                        $item->payslip_id = $payslip->id;
                        $item->type = "D";
                        $item->name = "Monthly Bonus";
                        $item->note = "Monthly Bonus (Bonus Bulanan)";
                        $item->amount = $emp->employee_level->basic_salary * ($branch->bonus_percentage/100) * ($target_revenue / 100) * ($payslip->final_score / 100);
                        $item->save();

                    }



                    $payslip->take_home_pay = $payslip->calculateTHP($payslip->id);
                    $payslip->save();
                }
                
            }

            // Setelah foreach, tampilkan info di response
            $message = "Payslip has been saved";
            if (count($skippedEmployees) > 0) {
                $message .= ". Employee payslip already exists :\n- " . implode("\n- ", $skippedEmployees);
            }
            if (count($loanSkippedEmployees) > 0) {
                $message .= "\n\nThere are employee debts that are not processed because Take Home Pay is not enough.\n";
                foreach ($loanSkippedEmployees as $name) {
                    $message .= "$name\n";
                }
            }

            return successResp($message);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function delete($id){
        try {
            $data = Payslip::with('items')->find($id);
            if($data){
                // Cari dan rollback loan installment jika ada
                foreach ($data->items as $item) {
                    if ($item->name == "Employee Loan" && $item->amount > 0) {
                        // Cari loan installment terkait
                        $loanInstallment = LoanInstallment::where('employee_id', $data->employee_id)
                            ->where('amount', $item->amount)
                            ->orderBy('id', 'desc')
                            ->first();
                        if ($loanInstallment) {
                            // Kurangi installment di outcome
                            $outcome = Outcome::find($loanInstallment->outcome_id);
                            if ($outcome) {
                                $outcome->installment = max(0, $outcome->installment - 1);
                                $outcome->total_payment = max(0, $outcome->total_payment - $loanInstallment->amount);
                                $outcome->save();
                            }
                            $loanInstallment->delete();
                        }
                    }
                }
                // Hapus semua payslip item
                $data->items()->delete();
                // Hapus payslip
                $data->delete();
                return successResp("Berhasil menghapus data dan mengurangi installment jika ada");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function printPayslip($id){
        $payslip = Payslip::with(['branch','items'])->find($id);
        if(!$payslip){
            abort('404');
        }
        $pdf = PDF::loadView('pdf.payslip', ['data' => $payslip]);
        return $pdf->stream('Payslip-Template.pdf');
    }
}