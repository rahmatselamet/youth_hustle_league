<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use App\Models\Menu;
use Auth;

class AuthController extends Controller
{
    public function index(){
        //
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nik' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return errorResp(implode(",",$validator->messages()->all()),422);;
        }

        // grab credentials from the request
        $credentials = $request->only('nik' , 'password');

        try {
            $user = User::with(["role","branch"])
                        ->where("nik",$request->nik)
                        ->where("status","!=",'Inactive')
                        ->whereHas("role",function($sub){
                            $sub->where("status",'active');
                        })
                        ->first();

            if ( $user ) {

                if (! $token = JWTAuth::attempt($credentials)) {
                    return errorResp("Invalid NIK or password",422);
                }
            }else {
                return errorResp("Invalid NIK or password",422);
            }
        } catch (JWTException $e) {
            // something went wrong whilst attempting to encode the token
            return errorResp("could not create token",422);
        }

        // all good so return the token
        $user->token    = $token;
        return successResp("Login Berhasil",$user);
    }

    public function me(){
        try {
            $user = User::with(['role','branch'])->where("id",Auth::id())->first();
            return successResp("",$user);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    private function buildMenu($parent_id, $role_id)
    {
        $menus = Menu::with('submenu')
            ->whereHas('role_menu', function($q) use ($role_id) {
                $q->where('role_id', $role_id);
            })
            ->where('parent_id', $parent_id)
            ->orderBy('sequence', 'asc')
            ->get();

        $result = [];
        foreach ($menus as $menu) {
            $children = $this->buildMenu($menu->id, $role_id);
            $item = [
                "id" => $menu->id,
                "name" => $menu->name,
                "url" => $menu->link,
                "icon" => $menu->icon,
            ];
            // Hanya tambahkan children jika memang ada
            if (!empty($children)) {
                $item["children"] = $children;
            }
            $result[] = $item;
        }
        return $result;
    }

    public function myMenu(Request $request){
        try {
            $user  = Auth::user();
            $menu = $this->buildMenu(0, $user->role_id);
            return successResp("", $menu);
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function changePassword(Request $request){
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        if ($validator->fails()) {
            return errorResp(implode(",",$validator->messages()->all()),422);;
        }

        try {
            $user = Auth::user();
            if ( $user ) {
                if (password_verify($request->old_password, $user->password)) {
                    $user->password = bcrypt($request->password);
                    $user->save();
                    return successResp("Berhasil mengubah password.",[]);
                } else {
                    return errorResp("Password lama tidak cocok", 422);
                }
            }else{
                return errorResp("Data tidak ditemukan",403);
            }
        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function changeProfile(Request $request){
        try {

            $data = Auth::user();
            $validator = Validator::make($request->all(),[
                'name' => 'required',
                'email' => 'required|email|unique:users,email,'.$data->id,
                'phone' => 'required|unique:users,phone,'.$data->id,
                'photo' => 'mimes:jpeg,jpg,png'
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            if($data){

                // if($request->hasFile('photo')){
                //     $photo           = doUpload($request->photo);
                //     if(!is_array($photo)){
                //         return errorResp($photo,422);
                //     }
                //     $data->photo = $photo['filename'];
                // }

                $oldBackground = $data->background_image; // simpan path lama untuk dihapus setelah save
                $newBackground = $oldBackground;

                if($request->hasFile('photo')){
                    $photo           = doUpload($request->photo);
                    if(!is_array($photo)){
                        return errorResp($photo,422);
                    }
                    $data->photo = $photo['filename'];
                }

                // upload background (TANPA compress, max 3 MB)
                if($request->hasFile('background_image')){
                    $uploaded = doUploadRaw($request->background_image, 'background/' . $data->branch_id, 3072);
                    if(!is_array($uploaded)){
                        return errorResp($uploaded, 422);
                    }
                    $newBackground = $uploaded['filename'];
                }

                $data->name = $request->name;
                $data->email = $request->email;
                $data->phone = $request->phone;

                // format yang diizinkan: keyword mode auto, atau '+' + hex (6/8 digit)
                $rxKey   = '/^(default|brand|theme|dark|gray|navy|blue|green|purple)$/';
                $rxColor = '/^\+#[0-9a-fA-F]{6}([0-9a-fA-F]{2})?$/';

                if ($request->theme) {
                    if (preg_match($rxKey, $request->theme) || preg_match($rxColor, $request->theme)) {
                        $data->theme = $request->theme;
                    } else {
                        return errorResp("Format Color Theme tidak valid", 422);
                    }
                }

                if ($request->text_color) {
                    if (preg_match($rxKey, $request->text_color) || preg_match($rxColor, $request->text_color)) {
                        $data->text_color = $request->text_color;
                    } else {
                        return errorResp("Format Text Color tidak valid", 422);
                    }
                }

                if ($request->table_color) {
                    if (preg_match($rxKey, $request->table_color) || preg_match($rxColor, $request->table_color)) {
                        $data->table_color = $request->table_color;
                    } else {
                        return errorResp("Format Table Color tidak valid", 422);
                    }
                }

                // ---- background: aturan siapa yang menang ----
                if($request->has('background_inherit')){
                    $data->background_inherit = filter_var($request->background_inherit, FILTER_VALIDATE_BOOLEAN);
                }

                if($data->background_inherit){
                    // ikut branch: hapus setting background milik user + file-nya
                    $data->background_type = null;
                    $data->background_value = null;
                    $data->background_image = null;
                } else {
                    $bgType = $request->background_type ? $request->background_type : null;

                    if ($bgType !== null && !in_array($bgType, ['default', 'theme', 'color', 'image'])) {
                        return errorResp("Format Background Type tidak valid", 422);
                    }
                    $data->background_type = $bgType;

                    if ($bgType === 'color') {
                        if (!$request->background_value || !preg_match($rxColor, $request->background_value)) {
                            return errorResp("Format Background Color tidak valid", 422);
                        }
                        $data->background_value = $request->background_value;
                    } else {
                        $data->background_value = null;
                    }

                    if ($bgType === 'image') {
                        $data->background_image = $newBackground;
                    } else {
                        $data->background_image = null;
                    }
                }

                if($request->has('background_blur')){
                    $data->background_blur = filter_var($request->background_blur, FILTER_VALIDATE_BOOLEAN);
                }

                if($request->has('background_overlay')){
                    $ov = (float) $request->background_overlay;
                    if ($ov < 0) { $ov = 0; }
                    if ($ov > 0.7) { $ov = 0.7; }   // maksimal 70% biar UI tidak ketutupan
                    $data->background_overlay = $ov;
                }
                
                // if( $data->save() ){
                if( $data->save() ){
                    // hapus file lama HANYA setelah DB sukses, dan hanya file background
                    if($oldBackground && $oldBackground !== $data->background_image && isBackgroundPath($oldBackground)){
                        deleteStorageFile($oldBackground);
                    }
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

    public function checkPermission(Request $request){
        try {
            $user   = Auth::user();
            $menus  = Menu::join("role_menus","menus.id","=","role_menus.menu_id")
                            ->where("role_menus.role_id",$user->role_id)
                            ->where("menus.link","/".$request->link)
                            ->select("role_menus.actions")
                            ->first();
            if( $menus ){
                $actions = [];
                foreach($menus->actions as $v){
                    $actions[$v->name] = $v->is_select;
                }
                if($request->has('action') && $request->action){
                    if($actions[$request->action] == 1){
                        return successResp("",$actions);
                    }else{
                        return errorResp("Access Forbidden",403);
                    }

                } else {
                    return successResp("",$actions);
                }
            }else{
                return errorResp("Access Forbidden",403);
            }
        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}    