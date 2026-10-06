<?php

namespace App\Http\Controllers\API\v1;

use Auth;
use App\Models\Role;
use App\Models\User;
use App\Models\Branch;
use App\Models\Budget;
use App\Models\Service;
use App\Models\ServiceBranch;
use Illuminate\Http\Request;
use App\Models\BudgetPrediction;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $query = Branch::withCount([
                'countActiveEmployees as count_employee', // Inactive tidak dihitung
                'countFullyActiveEmployees as number_of_employees' // Inactive & Internship tidak dihitung
            ])
            ->order($request)
            ->filter($request);

            if ($perPage === 'All') {
                $data = $query->get();
            } else {
                $data = $query->paginate($perPage);
            }

            return successResp("", $data);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

#    public function show($id, Request $request)
#    {
#        try {
#            $year = isValidReq($request, 'year') ? $request->year : date('Y');


#            $query = Branch::with(['province', 'city'])->withCount('user as count_employee')->find($id);
#            $query->employee = [];
#            $role = Role::where('name', 'like', '%Workshop Head%')->first();

#            if ($role) {
#                $users = User::where('role_id', $role->id)->where('branch_id', $query->id)->get();
#                $query->employee = $users;
#            }
#            $budgetPrediction = BudgetPrediction::where('branch_id', $id)->where('year', $year)->orderBy('quarter', 'asc')->get();
#            $query->budget_prediction = $budgetPrediction->groupBy('type');


#            if ($query) {
#                return successResp("", $query);
#            } else {
#                return errorResp("Data tidak ditemukan", 422);
#            }
#        } catch (Exception $e) {
#            return errorResp($e->getMessage(), 422);
#        }
#    }

    public function show($id, Request $request)
    {
        try {
            $year = isValidReq($request, 'year') ? $request->year : date('Y');

            // Ambil branch dengan relasi province & city
            // Hitung total semua employee TANPA status "Inactive"
            $branch = Branch::with(['province', 'city'])
                ->withCount(['user as count_employee' => function ($query) {
                    $query->where('status', '!=', 'Inactive');
                }])
                ->find($id);

            if (!$branch) {
                return errorResp("Data tidak ditemukan", 422);
            }

            // Hitung number_of_employees (tidak termasuk Inactive & Internship)
            $branch->number_of_employees = $branch->user()
                ->whereNotIn('status', ['Inactive', 'Internship'])
                ->count();

            // Ambil data karyawan yang jadi Workshop Head
            $branch->employee = [];
            $role = Role::where('name', 'like', '%Workshop Head%')->first();

            if ($role) {
                $users = User::where('role_id', $role->id)
                    ->where('branch_id', $branch->id)
                    ->get();

                $branch->employee = $users;
            }

            // Ambil prediksi budget
            $budgetPrediction = BudgetPrediction::where('branch_id', $id)
                ->where('year', $year)
                ->orderBy('quarter', 'asc')
                ->get();

            $branch->budget_prediction = $budgetPrediction->groupBy('type');

            return successResp("", $branch);

        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function store(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'name' => 'required|unique:branches,name',
                'address' => 'required',
                'province_id' => 'required',
                'city_id' => 'required',
                'phone' => 'required',
                'email' => 'required',
                'daily_work_hour' => 'required',
                'weekly_work_day' => 'required',
                'montly_work_day' => 'required',
                'weekly_bonus' => 'required',
                'meal_allowance' => 'required',
                'transportation_allowance' => 'required',
                'healthy_allowance' => 'required',
                'overtime_fee' => 'required',
                'minimum_wage' => 'required',
                'bonus_percentage' => 'required',
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            $req = $request->all();

            // Hash verification_password jika diisi
            if (!empty($req['verification_password'])) {
                $req['verification_password'] = Hash::make($req['verification_password']);
            }

            // Proses upload logo jika ada
            if ($request->hasFile('sidebar_logo')) {
                $file = $request->file('sidebar_logo');
                $filename = uniqid('logo_') . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('img/sidebar_logo'), $filename);
                $req['sidebar_logo'] = $filename;
            }

            // ================= BACKGROUND =================
            // branch_id belum ada (record baru), pakai folder sementara "new" sementara,
            // lalu pindahkan ke folder id setelah record dibuat
            $newBackground = null;
            if ($request->hasFile('background_image')) {
                $uploaded = doUploadRaw($request->background_image, 'background/tmp', 3072);
                if (!is_array($uploaded)) {
                    return errorResp($uploaded, 422);
                }
                $newBackground = $uploaded['filename'];
            }

            $bgType = $request->has('background_type') && $request->background_type !== ''
                ? $request->background_type
                : null;

            if ($bgType !== null && !in_array($bgType, ['default', 'theme', 'color', 'image'])) {
                return errorResp("Format Background Type tidak valid", 422);
            }
            $req['background_type'] = $bgType;

            if ($bgType === 'color') {
                if (!$request->background_value || !preg_match('/^\+#[0-9a-fA-F]{6}([0-9a-fA-F]{2})?$/', $request->background_value)) {
                    return errorResp("Format Background Color tidak valid", 422);
                }
                $req['background_value'] = $request->background_value;
            } else {
                $req['background_value'] = null;
            }

            $req['background_image'] = ($bgType === 'image') ? $newBackground : null;

            if ($request->has('background_blur')) {
                $req['background_blur'] = filter_var($request->background_blur, FILTER_VALIDATE_BOOLEAN);
            }

            if ($request->has('background_overlay')) {
                $ov = (float) $request->background_overlay;
                if ($ov < 0) { $ov = 0; }
                if ($ov > 0.7) { $ov = 0.7; }
                $req['background_overlay'] = $ov;
            }

            $req['code'] = now();
            $store = Branch::create($req);
            
            // pindahkan file dari folder tmp ke folder id branch
            if ($store && $store->background_image && $store->background_type === 'image') {
                $oldPath = public_path('storage/' . $store->background_image);
                $newFolder = public_path('storage/background/' . $store->id);
                if (!is_dir($newFolder)) {
                    mkdir($newFolder, 0755, true);
                }
                $newName = basename($store->background_image);
                if (is_file($oldPath) && rename($oldPath, $newFolder . '/' . $newName)) {
                    $store->background_image = 'background/' . $store->id . '/' . $newName;
                    $store->save();
                    deleteStorageFile('background/tmp/' . $newName);
                }
            }

            if ($store) {
                return successResp("Berhasil menyimpan data");
            } else {
                return errorResp("Gagal menyimpan data", 422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function update($id, Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'name' => 'required|unique:branches,name,' . $id,
                'address' => 'required',
                'province_id' => 'required',
                'city_id' => 'required',
                'phone' => 'required',
                'email' => 'required',
                'daily_work_hour' => 'required',
                'weekly_work_day' => 'required',
                'montly_work_day' => 'required',
                'weekly_bonus' => 'required',
                'meal_allowance' => 'required',
                'transportation_allowance' => 'required',
                'healthy_allowance' => 'required',
                'overtime_fee' => 'required',
                'minimum_wage' => 'required',
                'bonus_percentage' => 'required',
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);;
            }

            $data = Branch::find($id);
            if ($data) {
                $req = $request->all();

                // Hash verification_password jika diisi
                if (!empty($req['verification_password'])) {
                    $req['verification_password'] = Hash::make($req['verification_password']);
                } else {
                    unset($req['verification_password']); // Jangan update jika kosong
                }

                // Proses upload logo jika ada
                if ($request->hasFile('sidebar_logo')) {
                    // Hapus file lama jika ada
                    if ($data->sidebar_logo && file_exists(public_path('img/sidebar_logo/' . $data->sidebar_logo))) {
                        @unlink(public_path('img/sidebar_logo/' . $data->sidebar_logo));
                    }
                    $file = $request->file('sidebar_logo');
                    $filename = uniqid('logo_') . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('img/sidebar_logo'), $filename);
                    $req['sidebar_logo'] = $filename;
                }

                // ================= BACKGROUND =================
                $oldBackground = $data->background_image;
                $newBackground = $oldBackground;

                if ($request->hasFile('background_image')) {
                    $uploaded = doUploadRaw($request->background_image, 'background/' . $data->id, 3072);
                    if (!is_array($uploaded)) {
                        return errorResp($uploaded, 422);
                    }
                    $newBackground = $uploaded['filename'];
                }

                $bgType = $request->has('background_type') && $request->background_type !== ''
                    ? $request->background_type
                    : null;

                if ($bgType !== null && !in_array($bgType, ['default', 'theme', 'color', 'image'])) {
                    return errorResp("Format Background Type tidak valid", 422);
                }
                $req['background_type'] = $bgType;

                if ($bgType === 'color') {
                    if (!$request->background_value || !preg_match('/^\+#[0-9a-fA-F]{6}([0-9a-fA-F]{2})?$/', $request->background_value)) {
                        return errorResp("Format Background Color tidak valid", 422);
                    }
                    $req['background_value'] = $request->background_value;
                } else {
                    $req['background_value'] = null;
                }

                $req['background_image'] = ($bgType === 'image') ? $newBackground : null;

                if ($request->has('background_blur')) {
                    $req['background_blur'] = filter_var($request->background_blur, FILTER_VALIDATE_BOOLEAN);
                }

                if ($request->has('background_overlay')) {
                    $ov = (float) $request->background_overlay;
                    if ($ov < 0) { $ov = 0; }
                    if ($ov > 0.7) { $ov = 0.7; }
                    $req['background_overlay'] = $ov;
                }

                $update = $data->update($req);
                // if ($update) {
                if ($update) {
                    // hapus file lama setelah update sukses
                    if ($oldBackground && $oldBackground !== $data->background_image && isBackgroundPath($oldBackground)) {
                        deleteStorageFile($oldBackground);
                    }
                    return successResp("Berhasil menyimpan data");
                } else {
                    return errorResp("Gagal menyimpan data", 422);
                }
            } else {
                return errorResp("Data tidak ditemukan", 422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function delete($id)
    {
        try {
            $data = Branch::find($id);
            if ($data) {
                $data->delete();
                return successResp("Berhasil menghapus data");
            } else {
                return errorResp("Data tidak ditemukan", 422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function verifyPassword(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'password' => 'required|string',
        ]);

        $branch = Branch::find($request->branch_id);

        if ($branch && $branch->verification_password && Hash::check($request->password, $branch->verification_password)) {
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false, 'message' => 'Please contact management'], 200);
        }
    }

    public function updateServicePrices($branch_id)
    {
        try {
            $branch = Branch::find($branch_id);
            if (!$branch) {
                return errorResp("Branch not found", 422);
            }

            $flatRate = $branch->flat_rate;

            // Ambil semua service yang punya relasi ke branch ini
            $serviceBranches = ServiceBranch::where('branch_id', $branch_id)->get();

            foreach ($serviceBranches as $sb) {
                $service = $sb->service;
                if ($service) {

                    // ABAIKAN jika sub_division_id = 309
                    if ($service->sub_division_id == 309) {
                        continue;
                    }
                    
                    // Hitung ulang price
                    $newPrice = round($service->service_time * $flatRate);

                    // Update price di service_branches
                    $sb->price = $newPrice;
                    $sb->save();

                    // Update price di tabel services jika branch_id utama sama
                    if ($service->branch_id == $branch_id) {
                        $service->price = $newPrice;
                        $service->save();
                    }
                }
            }

            return successResp("Services in this branch have been successfully updated.");
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }
}
