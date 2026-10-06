<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Role;
use App\Models\RoleMenu;
use App\Models\Menu;
use Auth;

class RoleController extends Controller
{
    public function index(Request $request){
        try {
            $user = Auth::user();

            if ($user->role->name == "Super Admin"){
                $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
                $query = Role::order($request)
                            ->filter($request); 
            } else {
                $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
                $query = Role::where("id", '!=', 1)
                            ->order($request)
                            ->filter($request); 
            }

            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);

            return successResp("",$result);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = Role::with(["menus"])->find($id);
            if($query){
                return successResp("",$query);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function allMenu(Request $request){
        try {
            $user = Auth::user();

            // Builder recursive
            $buildMenu = function($parent_id = 0) use ($user, &$buildMenu) {
                $query = Menu::where('parent_id', $parent_id)
                    ->orderBy('sequence', 'asc');

                // Jika bukan super admin, filter menu tertentu (misal id != 3)
                if ($user->role->name != "Super Admin") {
                    $query->where('id', '!=', 3);
                }

                $menus = $query->get();
                $result = [];
                foreach ($menus as $menu) {
                    $children = $buildMenu($menu->id);
                    $item = [
                        "id" => $menu->id,
                        "name" => $menu->name,
                        "desc" => $menu->desc,
                        "url" => $menu->link,
                        "icon" => $menu->icon,
                        "actions" => $menu->actions,
                        "children" => $children,
                    ];
                    $result[] = $item;
                }
                return $result;
            };

            $menu = $buildMenu(0);
            return successResp("", $menu);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function store(Request $request){
        try {

            $validator = Validator::make($request->all(), [
                'name' => 'required|unique:roles',
                'status' => 'required',
                'menus' => 'required'
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $data               = new Role;
            $data->name         = $request->name;
            $data->status       = $request->status;
            $data->save();
            $data->setMenu($data->id,$request->menus);
            return successResp("Berhasil menyimpan data");
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function update($id,Request $request){
        try {

            $validator = Validator::make($request->all(), [
                'name' => 'required|unique:roles,name,'.$id,
                'status' => 'required',
                'menus' => 'required'
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $data               = Role::find($id);
            if($data){
                $data->name         = $request->name;
                $data->status       = $request->status;
                $data->save();
                $data->setMenu($data->id,$request->menus);
                return successResp("Berhasil menyimpan data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function delete($id){
        try {
            $data = Role::find($id);
            if( $data){
                $data->delete();
                $data->menus()->delete();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}
