<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\RoleMenu;
use App\Models\Menu;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if(!Role::find(1)){
            Role::create([
                "id" => 1,
                "name" => "Super Admin",
                "status" => "aktif"
            ]);
        }

        // insert role menu super admin
        RoleMenu::where("role_id", 1)->delete();
        $menus = Menu::all();
        foreach($menus as $menu){
            RoleMenu::create([
                "role_id" => 1,
                "menu_id" => $menu->id,
            ]);
        }
    }
}
