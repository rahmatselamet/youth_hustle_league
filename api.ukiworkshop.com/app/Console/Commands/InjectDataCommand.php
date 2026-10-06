<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use DB;
use App\Models\Brand;
use App\Models\Type;
use App\Models\Models;
use App\Models\Division;
use App\Models\Part;
use App\Models\Service;
use App\Models\Satuan;
use App\Models\Inventory;
use App\Models\PartModel;
use App\Models\ServiceModel;
use App\Models\Discount;

class InjectDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inject:data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // inject type
        // $csv = DB::table("csv_models")->get();
        // foreach($csv as $r){
        //     $brand = Brand::where("name", $r->brand)->first();
        //     Type::firstOrCreate([
        //         "brand_id" => $brand ? $brand->id : 0,
        //         'name' => $r->type,
        //         'status' => 'active'
        //     ]);
        // }

        // inject models
        // $csv = DB::table("csv_models")->get();
        // foreach($csv as $key => $r){
        //     $brand = Brand::where("name", $r->brand)->first();
        //     $type = Type::where("name", $r->type)->first();
            
        //         Models::firstOrCreate([
        //             "id" => $key + 1,
        //             "branch_id" => 1,
        //             "code" => now(),
        //             "brand_id" =>  $brand ? $brand->id : 0,
        //             "type_id" => $type ? $type->id : 0,
        //             'model' => $r->model,
        //             'cc' => $r->volume_of_cylindrical_chamber != "-" ? $r->volume_of_cylindrical_chamber : 0,
        //             'cylinder' => $r->number_of_cylinder != "-" ? $r->number_of_cylinder : 0,
        //             'year' => $r->year,
        //             'engine_name' => $r->engine_name,
        //             'year_end' => $r->until,
        //             'status' => 'active'
        //         ]);
            
        // }

        // INJECT PART DIVISION
        // $csv = DB::table("csv_part_devisions")->get();
        // foreach($csv as $r){
        //     Division::firstOrCreate([
        //         "branch_id" => 1,
        //         "type" => "part",
        //         'name' => $r->sub_division_of,
        //         'parent_id' => 0,
        //         'status' => 'active'
        //     ]);
        // }

        // INJECT PART SUB DIVISION
        // $csv = DB::table("csv_part_devisions")->get();
        // foreach($csv as $r){
        //     $division = Division::where("type", "part")
        //                     ->where("parent_id", 0)
        //                     ->where("name", $r->sub_division_of)
        //                     ->first();
        //     Division::firstOrCreate([
        //         "branch_id" => 1,
        //         "type" => "part",
        //         'name' => $r->division,
        //         'parent_id' => $division ? $division->id : 0,
        //         'status' => 'active'
        //     ]);
        // }

        // INJECT DATA PART
        // $csv = DB::table("csv_sparepart")->get();
        // foreach($csv as $r){
        //     $division = Division::where("type", "part")
        //                     ->where("parent_id", 0)
        //                     ->where("name", $r->division)
        //                     ->first();
        //     $subdivision = Division::where("type", "part")
        //                     ->where("parent_id","!=", 0)
        //                     ->where("name", $r->sub_division)
        //                     ->first();
        //     Part::firstOrCreate([
        //         "branch_id" => 1,
        //         "code" => $r->code,
        //         "barcode" => $r->barcode,
        //         'merk' => $r->merk,
        //         'hpp' => str_replace(".", "", $r->base_price),
        //         'part_name' => $r->part_name,
        //         'length' => $r->length,
        //         'width' => $r->width,
        //         'height' => $r->height,
        //         'division_id' => $division ? $division->id : 0,
        //         'sub_division_id' => $subdivision ? $subdivision->id : 0,
        //         'brand_id' => 0,
        //         'grade' => $r->grade,
        //         'on_hand' => $r->on_hand ?? 0 ,
        //         'price' => str_replace(".", "", $r->sell_price),
        //         'price_partshop' => str_replace(".", "", $r->partshop_price),
        //         'price_workshop' => str_replace(".", "", $r->workshop_price),
        //         'maximum_discount' => str_replace("%", "", $r->max_discount),
        //         'minimum_stock' => 1,
        //         'maximum_stock' => 1,
        //         'unit' => $r->unit,
        //         'weight' => $r->weight,
        //         'location1' => $r->location_1,
        //         'location2' => $r->location_2,
        //         'supplier' => "",
        //         'photo' => "",
        //         'type_order' => $r->type_order,
        //         'remark' => $r->remark,
        //         'cheaper' => $r->cheaper
        //     ]);
        // }

        // INJECT ON HAND PART
        // $parts = Part::where("on_hand",">",0)->get();
        // foreach($parts as $part){
        //     Inventory::firstOrCreate([
        //         "branch_id" => $part->branch_id,
        //         "part_id" => $part->id,
        //         'type' => 'D',  
        //         'qty' => $part->on_hand,
        //         'reference_number' =>  $part->code,
        //         'created_by_id' => 1,
        //         'reference_module' => 'FIRST_STOCK',
        //     ]);
        // }

        // INJECT PART MODEL
        $csv = DB::table("csv_sparepart")->whereRaw("suitable_for != ''")->get();
        foreach($csv as $r){
            $part = Part::where("barcode", $r->barcode)->where("code", $r->code)->where("part_name", $r->part_name)->first();
            $models = explode(",",$r->suitable_for);
            $models = Models::whereIn("id", $models)->get();
            if($part){
                foreach($models as $model){
                    PartModel::firstOrCreate([
                        "part_id" => $part->id,
                        "brand_id" => $model->brand_id,
                        "model_id" => $model->id,
                        "model_detail" => json_encode($model)
                    ]);
                }
            }
        }

        // INJECT SERVICE DIVISION
        // $csv = DB::table("csv_division")->get();
        // foreach($csv as $r){
        //     Division::firstOrCreate([
        //         "branch_id" => 1,
        //         "type" => "service",
        //         'name' => $r->sub_division_of,
        //         'parent_id' => 0,
        //         'status' => 'active'
        //     ]);
        // }

        // INJECT PART SUB DIVISION
        // $csv = DB::table("csv_division")->get();
        // foreach($csv as $r){
        //     $division = Division::where("type", "service")
        //                     ->where("parent_id", 0)
        //                     ->where("name", $r->sub_division_of)
        //                     ->first();
        //     Division::firstOrCreate([
        //         "branch_id" => 1,
        //         "type" => "service",
        //         'name' => $r->name,
        //         'parent_id' => $division ? $division->id : 0,
        //         'status' => 'active'
        //     ]);
        // }

        //INJECT DATA SERVICE
        // $csv = DB::table("csv_services")->get();
        // foreach($csv as $r){
        //     $division = Division::where("type", "service")
        //                     ->where("parent_id", 0)
        //                     ->where("name", $r->division_service)
        //                     ->first();
        //     $subdivision = Division::where("type", "service")
        //                     ->where("parent_id","!=", 0)
        //                     ->where("name", $r->sub_division_service)
        //                     ->first();
        //     $service_time = str_replace('.00', '', $r->service_time);
        //     if($service_time == '-'){
        //         $service_time = 0;
        //     }
        //     Service::create([
        //         "branch_id" => 1,
        //         "code" => $r->code,
        //         'division_id' => $division ? $division->id : 0,
        //         'sub_division_id' => $subdivision ? $subdivision->id : 0,
        //         'service_name' => $r->service_name,
        //         'service_time' => $service_time,
        //         'price' => $r->price ? str_replace(".", "", $r->price) : round($service_time * 140149),
        //     ]);
        // }

        // INJECT SERVICE MODEL
        // $csv = DB::table("csv_services")->whereRaw("model != ''")->get();
        // foreach($csv as $r){
        //     $service_time = str_replace('.00', '', $r->service_time);
        //     if($service_time == '-'){
        //         $service_time = 0;
        //     }
        //     $service = Service::where("code", $r->code)
        //                         ->where("service_name", $r->service_name)
        //                         ->where("service_time", $service_time)
        //                         ->first();
        //     $models = explode(",",$r->model);
        //     $models = Models::whereIn("id", $models)->get();
        //     if($service){
        //         foreach($models as $model){
        //             ServiceModel::create([
        //                 "service_id" => $service->id,
        //                 "model_id" => $model->id,
        //                 "model_detail" => json_encode($model)
        //             ]);
        //         }
        //     }
        // }

        //INJECT DATA DISCOUNT
        // $csv = DB::table("csv_discounts")->get();
        // foreach($csv as $r){
        //     Discount::firstOrCreate([
        //         "branch_id" => 1,
        //         "name" => $r->name,
        //         "customer_type_id" => "all",
        //         'type' => $r->type,
        //         'value' => str_replace("%","",$r->value),
        //         'period' => null,
        //         'end_priod' => null,
        //         'discount_type' => strtolower($r->discount_type),
        //     ]);
        // }

    }
}
