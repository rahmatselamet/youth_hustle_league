<?php

namespace App\Http\Controllers\API\v1;

use Illuminate\Http\Request;
use App\Models\PurposeConsumable;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class PurposeConsumableController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $query = DB::table('purpose_consumables')->get();

            return successResp("",$query);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}
