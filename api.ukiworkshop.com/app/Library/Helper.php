<?php

use Carbon\Carbon;
use App\Models\Branch;
use App\Models\Notification;
use App\Models\User;
use App\Events\NotificationEvent;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

if (!function_exists('successResp')) {
    function successResp($message = "", $data = "", $total = 0)
    {
        $res = ['status' => true];
        $res['message'] = $message;
        $res['data'] = $data ? $data : [];
        $res['total'] = $total;

        return response()->json($res);
    }
}

if (!function_exists('errorResp')) {
    function errorResp($message, $code = 200)
    {
        return response()->json([
            'status' => false,
            "message" => $message,
            "data" => (object)[],
        ], $code);
    }
}

if (!function_exists('isValidReq')) {
    function isValidReq($req, $key)
    {
        return (($req->has($key)) && $req->$key != "");
    }
}

if (!function_exists('getOriginalName')) {
    function getOriginalName($file)
    {
        $name   = explode("/", $file);
        return $name[count($name) - 1];
    }
}

// if (!function_exists('doUpload')) {
//     function doUpload($file)
//     {
//         try {
//             $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), "-");
//             $filename = $filename . "-" . time() . "." . $file->getClientOriginalExtension();

//             // Cek apakah file gambar
//             $mime = $file->getMimeType();
//             if (str_starts_with($mime, 'image/')) {
//                 // Pakai cara baru Intervention Image v3
//                 $manager = new ImageManager(new Driver());
//                 $image = $manager->read($file);
//                 // $compressed = $image->toJpeg(35); // compress ke jpeg kualitas 35
//                 // Jika PNG, simpan sebagai PNG agar transparansi tetap
//                 if ($file->getClientOriginalExtension() === 'png') {
//                     $compressed = $image->toPng(); // interlaced=false, quality=8
//                 } else {
//                     $compressed = $image->toJpeg(35); // compress JPEG
//                 }
//                 Storage::disk('public')->put($filename, $compressed);
//             } else {
//                 Storage::disk('public')->putFileAs("/", $file, $filename);
//             }

//             return [
//                 "filename" => $filename,
//                 "directory" => "/"
//             ];
//         } catch (\Exception $e) {
//             return $e->getMessage();
//         }
//     }
// }

if (!function_exists('doUpload')) {
    function doUpload($file, $menu = null, $branch_id = null)
    {
        try {
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), "-");
            $filename = $filename . "-" . time() . "." . $file->getClientOriginalExtension();

            // Tentukan folder tujuan
            $folder = $menu ? $menu : 'other';
            if ($branch_id) {
                $folder .= '/' . $branch_id;
            }

            $mime = $file->getMimeType();
            if (str_starts_with($mime, 'image/')) {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($file);
                if ($file->getClientOriginalExtension() === 'png') {
                    $compressed = $image->toPng();
                } else {
                    $compressed = $image->toJpeg(35);
                }
                Storage::disk('public')->put($folder . '/' . $filename, $compressed);
            } else {
                Storage::disk('public')->putFileAs($folder, $file, $filename);
            }

            return [
                "filename" => $folder . '/' . $filename,
                "directory" => $folder
            ];
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}

/**
 * Upload file APA ADANYA (tanpa compress / tanpa Intervention Image).
 * Dipakai untuk background supaya kualitas tidak turun / tidak pecah.
 * $folder WAJIB diisi, contoh: 'background/4'
 */
if (!function_exists('doUploadRaw')) {
    function doUploadRaw($file, $folder, $maxKb = 3072)
    {
        try {
            // validasi ukuran (KB). Contoh 3072 = 3 MB
            if ($file->getSize() > ($maxKb * 1024)) {
                return "Ukuran file maksimal " . round($maxKb / 1024, 1) . " MB";
            }

            // validasi mime berdasarkan isi file, bukan nama
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            if (!in_array($file->getMimeType(), $allowed)) {
                return "Format file harus JPG, PNG, atau WEBP";
            }

            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), "-");
            $filename = $filename . "-" . time() . "." . strtolower($file->getClientOriginalExtension());

            $folderPath = public_path('storage/' . trim($folder, '/'));
            if (!is_dir($folderPath)) {
                mkdir($folderPath, 0755, true);
            }

            // move() = copy byte mentah, TIDAK ada re-encode sama sekali
            $file->move($folderPath, $filename);

            return [
                "filename"  => trim($folder, '/') . '/' . $filename,
                "directory" => trim($folder, '/'),
            ];
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}

/**
 * Hapus file storage + bersihkan folder (dan parent-nya) kalau sudah kosong.
 * Contoh: deleteStorageFile('background/4/x.jpg') sekaligus hapus folder 'background/4'
 * dan 'background' kalau ternyata sudah tidak ada file lain di dalamnya.
 */
if (!function_exists('deleteStorageFile')) {
    function deleteStorageFile($path)
    {
        try {
            if (!$path) {
                return false;
            }
            $full = public_path('storage/' . $path);
            if (is_file($full)) {
                unlink($full);
            }

            // bersihkan folder kosong sampai 2 level ke atas
            $dir = dirname($full);
            for ($i = 0; $i < 2; $i++) {
                if (is_dir($dir) && count(scandir($dir)) == 2) {
                    rmdir($dir);
                    $dir = dirname($dir);
                } else {
                    break;
                }
            }
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}

/**
 * Cek apakah path adalah file background (pengaman sebelum hapus).
 */
if (!function_exists('isBackgroundPath')) {
    function isBackgroundPath($path)
    {
        if (!$path) {
            return false;
        }
        return strpos($path, 'background/') === 0;
    }
}

function format_rupiah($angka)
{
    return $rupiah = number_format($angka, 0, ',', '.');
}

function getStdev($values)
{
    $count = count($values);
    if ($count === 0) return 0;

    $mean = array_sum($values) / $count;
    $squaredDiffs = array_map(function ($value) use ($mean) {
        return ($value - $mean) ** 2;
    }, $values);

    return sqrt(array_sum($squaredDiffs) / ($count - 1));
}

function getDaysThatHavePassed()
{
    $date = Carbon::create(2024, 8, 26);
    return $date->diffInDays(Carbon::now());
}

function getMonthThatHavePassed()
{
    $date = Carbon::create(2024, 8, 1);
    return $date->diffInMonths(Carbon::now());
}

function terbilang($angka)
{
    $bilangan = array(
        '',
        'Satu',
        'Dua',
        'Tiga',
        'Empat',
        'Lima',
        'Enam',
        'Tujuh',
        'Delapan',
        'Sembilan',
        'Sepuluh',
        'Sebelas'
    );

    if ($angka < 12) {
        return $bilangan[$angka];
    } elseif ($angka < 20) {
        return $bilangan[$angka - 10] . ' Belas';
    } elseif ($angka < 100) {
        return $bilangan[floor($angka / 10)] . ' Puluh ' . $bilangan[$angka % 10];
    } elseif ($angka < 200) {
        return 'Seratus ' . terbilang($angka - 100);
    } elseif ($angka < 1000) {
        return $bilangan[floor($angka / 100)] . ' Ratus ' . terbilang($angka % 100);
    } elseif ($angka < 2000) {
        return 'Seribu ' . terbilang($angka - 1000);
    } elseif ($angka < 1000000) {
        return terbilang(floor($angka / 1000)) . ' Ribu ' . terbilang($angka % 1000);
    } elseif ($angka < 1000000000) {
        return terbilang(floor($angka / 1000000)) . ' Juta ' . terbilang($angka % 1000000);
    } elseif ($angka < 1000000000000) {
        return terbilang(floor($angka / 1000000000)) . ' Milyar ' . terbilang($angka % 1000000000);
    } else {
        return 'Angka terlalu besar';
    }
}


if (!function_exists('dateformat')) {
    function dateformat($date, $format = 'd/m/Y')
    {
        return $date != "-" ? Carbon::parse($date)->format($format) : $date;
    }
}

if (!function_exists('toInteger')) {
    function toInteger($val)
    {
        return intval($val);
    }
}


if (!function_exists('generateNumber')) {
    function generateNumber($val)
    {
        if (strpos($val, ",") || strpos($val, ".")) {
            return number_format($val, 3);
        } else {
            return $val;
        }
    }
}

if (!function_exists('getPersentagePoint')) {
    function getPersentagePoint($branch_id)
    {
        $branch = Branch::find($branch_id);
        if ($branch) {
            return $branch->point_percentage / 100;
        } else {
            return 0;
        }
    }
}

function trimString($string, $length)
{
    if (strlen($string) > $length) {
        return substr($string, 0, $length) . "...";
    } else {
        return $string;
    }
}

function getUserByActions($action)
{
    $users = User::whereHas("role", function ($query) use ($action) {
        $query->whereHas("menus", function ($sub) use ($action) {
            $sub->where("actions", "like", '%"name":"' . $action . '","is_select":1%');
        });
    })
        ->where("branch_id", Auth::user()->branch_id)
        ->get();
    return $users;
}


function getUserByMenu($menu_id, $action = "")
{
    $users = User::whereHas("role", function ($query) use ($menu_id, $action) {
        $query->whereHas("menus", function ($sub) use ($menu_id, $action) {
            $sub->where("menu_id", $menu_id);
            if ($action) {
                $sub->where("actions", "like", '%"name":"' . $action . '","is_select":1%');
            }
        });
    })
        ->where("branch_id", Auth::user()->branch_id)
        ->get();
    return $users;
}

if (!function_exists('pushnotif')) {
    function pushNotif($config)
    {

        $data = Notification::create([
            "branch_id" => $config['branch_id'],
            "user_id" => isset($config['user_id']) ? $config['user_id'] : 0,
            "role_id" => isset($config['role_id']) ? $config['role_id'] : 0,
            "module_type" => $config['module_type'],
            "title" => $config['title'],
            "message" => $config['message'],
            "is_read" => false,
            "module_id" => $config['module_id']
        ]);

        event(new NotificationEvent([
            "user_id" => isset($config['user_id']) ? $config['user_id'] : 0,
            "role_id" => isset($config['role_id']) ? $config['role_id'] : 0,
            "data" => [
                "id" => $data->id,
                "module_type" => $config['module_type'],
                "title" => $config['title'],
                "message" => $config['message'],
                "module_id" => $config['module_id'],
                "link" => $data->link,
            ]
        ]));
        return true;
    }
}


function getQuarter($date)
{
    $month = Carbon::parse($date)->month;
    if ($month >= 1 && $month <= 3) {
        return 1;
    } elseif ($month >= 4 && $month <= 6) {
        return 2;
    } elseif ($month >= 7 && $month <= 9) {
        return 3;
    } else {
        return 4;
    }
}

function getQuarterMonth($month)
{
    if ($month >= 1 && $month <= 3) {
        return 1;
    } elseif ($month >= 4 && $month <= 6) {
        return 2;
    } elseif ($month >= 7 && $month <= 9) {
        return 3;
    } else {
        return 4;
    }
}


if (!function_exists('formatedNumber')) {
    function formatedNumber($val)
    {
        if (strpos((string)$val, '.') !== false) { 
            $formattedNumber = number_format($val, 2, '.', '');
        } else {
            $formattedNumber = $val;
        }
        return $formattedNumber;
    }
}


if (!function_exists('scoreCriteria')) {
    function scoreCriteria($val)
    {
        if ($val > 95) {
            return "Excellent";
        } elseif ($val >= 80) {
            return "Good";
        } elseif ($val >= 60) {
            return "Fair";
        } elseif ($val >= 40) {
            return "Poor";
        } else {
            return "Very Poor";
        }
    }
}

function bulanIndonesia($angkaBulan) {
    // Daftar nama bulan dalam bahasa Indonesia
    $namaBulan = [
        1 => "Jan",
        2 => "Feb",
        3 => "Mar",
        4 => "Apr",
        5 => "Mei",
        6 => "Jun",
        7 => "Jul",
        8 => "Agu",
        9 => "Sep",
        10 => "Okt",
        11 => "Nov",
        12 => "Des"
    ];

    // Pastikan angka bulan valid
    if (isset($namaBulan[$angkaBulan])) {
        return $namaBulan[$angkaBulan];
    } else {
        return "";
    }
}

if (!function_exists('getUsersWithMenuCreate')) {
    function getUsersWithMenuCreate($branch_id, $menu_id = 44)
    {
        return \App\Models\User::where('branch_id', $branch_id)
            ->where('status', '!=', 'Inactive')
            ->whereHas('role', function ($q) use ($menu_id) {
                $q->whereHas('roleMenus', function ($rm) use ($menu_id) {
                    $rm->where('menu_id', $menu_id)
                       ->where('actions', 'like', '%"name":"create","is_select":1%');
                });
            })->get();
    }
}