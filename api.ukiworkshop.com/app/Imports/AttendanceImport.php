<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStartRow;
use App\Models\Attendance;
use App\Models\User;
use App\Models\DutyPermission;

class AttendanceImport implements ToModel, WithMultipleSheets, WithStartRow
{

    private $branch;

    public function __construct($branch)
    {
        $this->branch = $branch;
    }

    public function sheets(): array
    {
        return [
            'Exception Stat.' => $this,
        ];
    }

    public function startRow(): int
    {
        return 5;
    }

    /**
    * @param array $row
    */
    public function model(array $row)
    {
        $branch = $this->branch;
        if($branch){
            //$row[0] = "1240005";
            $employee = User::where("nik","like",'%'.$row[0])
                                ->where("branch_id", $branch->id)
                                ->where("status","!=",'Inactive')
                                ->first();
            //if($employee){
            //    $date = $row[3];
            //    $actual_entered_at =$row[4] ?? $row[5] ?? $row[6];
            //    $actual_leaved_at =$row[7] ?? $row[6] ?? $row[5];
            //    if($actual_entered_at &&  $actual_leaved_at){
            //        if(!Attendance::where("branch_id", $employee->branch_id)->where("employee_id", $employee->id)->where("date", $date)->count()){
            //            $att = new Attendance;
            //            $att->branch_id = $employee->branch_id;
            //            $att->employee_id = $employee->id;
            //            $att->date = $row[3];
            //            $att->entered_at = $date ." ". $branch->clock_in;
            //            $att->actual_entered_at = $date ." ". $actual_entered_at;
            //            $att->leaved_at = $date ." ". $branch->clock_out;
            //            $att->actual_leaved_at = $date ." ". $actual_leaved_at;
            //            $att->save();
            //            return $att;
            //        }
            //    }
            //}

            if($employee){
                $date = $row[3];

                // Ambil shift_id sesuai tanggal absensi
                $shift_id = \App\Models\User::updateUserShiftByDate($employee->id, $date);
                $shift = \App\Models\Shift::find($shift_id);

                // --- CEK DUTY PERMISSION ---
                $hasDutyPermission = DutyPermission::where('employee_id', $employee->id)
                    ->where('branch_id', $branch->id)
                    ->where('status', 'approved')
                    ->where('start_date', '<=', $date)
                    ->where('end_date', '>=', $date)
                    ->exists();

                //    // Cek jam masuk
            //    if (!empty($row[4])) {
            //        $actual_entered_at = $row[4];
            //    } elseif (!empty($row[5])) {
            //        $actual_entered_at = $row[5];
            //    } elseif (!empty($row[6])) {
            //        $actual_entered_at = $row[6];
            //    } else {
            //        // Jika semua kosong, isi default 13:00:00
            //        $actual_entered_at = "13:00:00";
            //    }

            //    // Cek jam pulang
            //    if (!empty($row[7])) {
            //        $actual_leaved_at = $row[7];
            //    } elseif (!empty($row[6])) {
            //        $actual_leaved_at = $row[6];
            //    } elseif (!empty($row[5])) {
            //        $actual_leaved_at = $row[5];
            //    } else {
            //        // Jika semua kosong, isi default 12:00:00
            //        $actual_leaved_at = "12:00:00";
            //    }

                // Cek jam masuk
                if (!empty($row[4])) {
                    $actual_entered_at = $row[4];
                    $entered_from = 4;
                } elseif (!empty($row[5])) {
                    $actual_entered_at = $row[5];
                    $entered_from = 5;
                } elseif (!empty($row[6])) {
                    $actual_entered_at = $row[6];
                    $entered_from = 6;
                } else {
                    // if ($shift && $shift->clock_in) {
                    //     $actual_entered_at = date('H:i:s', strtotime($shift->clock_in) + (5 * 3600) + (5 * 60));
                    //     $entered_from = 0;
                    // } else {
                    //     return null;
                    // }
                    if ($hasDutyPermission && $shift && $shift->clock_in) {
                        $actual_entered_at = $shift->clock_in;
                        $entered_from = 0;
                    } elseif ($shift && $shift->clock_in) {
                        $actual_entered_at = date('H:i:s', strtotime($shift->clock_in) + (5 * 3600) + (5 * 60));
                        $entered_from = 0;
                    } else {
                        return null;
                    }
                }

                // Cek jam pulang
                if (!empty($row[7])) {
                    $actual_leaved_at = $row[7];
                } elseif (!empty($row[6]) && $entered_from != 6) {
                    // Pakai row[6] untuk jam pulang hanya jika jam masuk bukan dari row[6]
                    $actual_leaved_at = $row[6];
                } elseif (!empty($row[5]) && $entered_from != 5) {
                    $actual_leaved_at = $row[5];
                } else {
                    // if ($shift && $shift->clock_out) {
                    //     $actual_leaved_at = date('H:i:s', strtotime($shift->clock_out) - (5 * 3600) - (5 * 60));
                    // } else {
                    //     return null;
                    // }
                    if ($hasDutyPermission && $shift && $shift->clock_out) {
                        $actual_leaved_at = $shift->clock_out;
                    } elseif ($shift && $shift->clock_out) {
                        $actual_leaved_at = date('H:i:s', strtotime($shift->clock_out) - (5 * 3600) - (5 * 60));
                    } else {
                        return null;
                    }
                }

                // Jika semua row 4,5,6,7 kosong, jangan simpan data
                if (
                    empty($row[4]) && empty($row[5]) && empty($row[6]) && 
                    empty($row[7]) && !$hasDutyPermission
                ) {
                    return null;
                }

                // --- PENAMBAHAN LOGIKA KHUSUS JAM MASUK/PULANG SAMA ATAU SELISIH <=2 MENIT ---
                if ($actual_entered_at && $actual_leaved_at && $shift) {
                    // Hitung selisih dalam detik
                    $inTime = strtotime($actual_entered_at);
                    $outTime = strtotime($actual_leaved_at);
                    $diff = abs($inTime - $outTime);

                    // Jika sama atau selisih <= 2 menit (120 detik)
                    if ($diff <= 120) {
                        // Cek jarak ke clock_in dan clock_out shift
                        $shiftIn = strtotime($shift->clock_in);
                        $shiftOut = strtotime($shift->clock_out);

                        $toShiftIn = abs($inTime - $shiftIn);
                        $toShiftOut = abs($inTime - $shiftOut);

                        // Cek duty permission
                        if ($hasDutyPermission) {
                            // Jika jam lebih dekat ke clock_in
                            if ($toShiftIn <= $toShiftOut) {
                                $actual_entered_at = $actual_entered_at;
                                $actual_leaved_at = $shift->clock_out;
                            } else {
                                $actual_entered_at = $shift->clock_in;
                                $actual_leaved_at = $actual_leaved_at;
                            }
                        } else {
                            // Jika jam lebih dekat ke clock_in
                            if ($toShiftIn <= $toShiftOut) {
                                $actual_entered_at = $actual_entered_at;
                                // Jam pulang = clock_out shift - 5 jam 5 menit
                                $actual_leaved_at = date('H:i:s', strtotime($shift->clock_out) - (5 * 3600) - (5 * 60));
                            } else {
                                // Jam masuk = clock_in shift + 5 jam 5 menit
                                $actual_entered_at = date('H:i:s', strtotime($shift->clock_in) + (5 * 3600) + (5 * 60));
                                $actual_leaved_at = $actual_leaved_at;
                            }
                        }
                    }
                }

                // --- PENAMBAHAN LOGIKA JIKA SALAH SATU JAM KOSONG DAN ADA DUTY PERMISSION ---
                if ((!$actual_entered_at || !$actual_leaved_at) && $shift) {
                    if ($hasDutyPermission) {
                        if (!$actual_entered_at && $actual_leaved_at) {
                            $actual_entered_at = $shift->clock_in;
                        }
                        if (!$actual_leaved_at && $actual_entered_at) {
                            $actual_leaved_at = $shift->clock_out;
                        }
                    } else {
                        if (!$actual_entered_at && $actual_leaved_at) {
                            // Jam masuk = clock_in shift + 5 jam 5 menit
                            $actual_entered_at = date('H:i:s', strtotime($shift->clock_in) + (5 * 3600) + (5 * 60));
                        }
                        if (!$actual_leaved_at && $actual_entered_at) {
                            // Jam pulang = clock_out shift - 5 jam 5 menit
                            $actual_leaved_at = date('H:i:s', strtotime($shift->clock_out) - (5 * 3600) - (5 * 60));
                        }
                    }
                }

                // if($actual_entered_at && $actual_leaved_at){
                //     if(!Attendance::where("branch_id", $employee->branch_id)->where("employee_id", $employee->id)->where("date", $date)->count()){
                //         $att = new Attendance;
                //         $att->branch_id = $employee->branch_id;
                //         $att->employee_id = $employee->id;
                //         $att->date = $row[3];
                //         $shift = $employee->shift;
                //         $att->shift_id = $shift ? $shift->id : null;
                //         // $att->entered_at = $date ." ". $branch->clock_in;
                //         $att->entered_at = $date ." ". $shift->clock_in;
                //         $att->actual_entered_at = $date ." ". $actual_entered_at;
                //         // $att->leaved_at = $date ." ". $branch->clock_out;
                //         $att->leaved_at = $date ." ". $shift->clock_out;
                //         $att->actual_leaved_at = $date ." ". $actual_leaved_at;
                //         $att->save();
                //         return $att;
                //     }
                // }

                if($actual_entered_at && $actual_leaved_at){
                    if(!Attendance::where("branch_id", $employee->branch_id)->where("employee_id", $employee->id)->where("date", $date)->count()){
                        if (!$shift) {
                            \Log::warning("Shift not found for user_id: {$employee->id} on date: {$date}");
                            return null;
                        }
                        $att = new Attendance;
                        $att->branch_id = $employee->branch_id;
                        $att->employee_id = $employee->id;
                        $att->date = $date;
                        $att->shift_id = $shift->id;
                        $att->entered_at = $date ." ". $shift->clock_in;
                        $att->actual_entered_at = $date ." ". $actual_entered_at;
                        $att->leaved_at = $date ." ". $shift->clock_out;
                        $att->actual_leaved_at = $date ." ". $actual_leaved_at;
                        $att->save();
                        return $att;
                    }
                }
            }
        }
    }
}
