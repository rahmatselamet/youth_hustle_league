<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::group(['namespace' => 'App\Http\Controllers\API\v1'], function () {
    Route::get('/report-service-income', ['uses' => 'ReportController@serviceIncomeExport']);
    Route::get('/pdf-print/{id}', ['uses' => 'WorkOrderFactureController@print']);
});
