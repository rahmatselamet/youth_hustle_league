<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\v1\ExportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['namespace' => 'App\Http\Controllers\API\v1', 'prefix' => 'v1'], function () {
    Route::post('login', ['uses' => 'AuthController@login']);
    Route::post('whatsapp/webhook', ['uses' => 'WhatsappWebhookController@handle']);

    Route::group(['middleware' => 'jwt.auth'], function () {
        Route::group(['prefix' => 'auth'], function () {
            Route::get('me', ['uses' => 'AuthController@me']);
            Route::get('/mymenu', ['uses' => 'AuthController@myMenu']);
            Route::put('/change-password', ['uses' => 'AuthController@changePassword']);
            Route::post('/change-profile', ['uses' => 'AuthController@changeProfile']);
            Route::post('/check-permission', ['uses' => 'AuthController@checkPermission']);
        });

        Route::group(['prefix' => 'nett-profit'], function () {
            Route::get('/available', ['uses' => 'NettProfitController@available']);
            Route::get('/retained-earning', ['uses' => 'NettProfitController@retainedEarning']);
            Route::get('/status-by-month', ['uses' => 'NettProfitController@statusByMonth']);
        });

        Route::group(['prefix' => 'role'], function () {
            Route::get('/', ['uses' => 'RoleController@index']);
            Route::get('/all-menu', ['uses' => 'RoleController@allMenu']);
            Route::get('/{id}', ['uses' => 'RoleController@show']);
            Route::post('/', ['uses' => 'RoleController@store']);
            Route::put('/{id}', ['uses' => 'RoleController@update']);
            Route::delete('/{id}', ['uses' => 'RoleController@delete']);
        });

        Route::group(['prefix' => 'user'], function () {
            Route::get('/', ['uses' => 'UserController@index']);
            Route::get('/report/{id}', ['uses' => 'UserController@getReport']);
            Route::get('/{id}', ['uses' => 'UserController@show']);
            Route::post('/', ['uses' => 'UserController@store']);
            Route::post('/{id}', ['uses' => 'UserController@update']);
            Route::delete('/{id}', ['uses' => 'UserController@delete']);
        });

        Route::group(['prefix' => 'color'], function () {
            Route::get('/', ['uses' => 'ColorController@index']);
            Route::get('/{id}', ['uses' => 'ColorController@show']);
            Route::post('/', ['uses' => 'ColorController@store']);
            Route::post('/{id}', ['uses' => 'ColorController@update']);
            Route::delete('/{id}', ['uses' => 'ColorController@delete']);
        });

        Route::group(['prefix' => 'stall'], function () {
            Route::get('/', ['uses' => 'StallController@index']);
            Route::get('/{id}', ['uses' => 'StallController@show']);
            Route::post('/', ['uses' => 'StallController@store']);
            Route::post('/{id}', ['uses' => 'StallController@update']);
            Route::delete('/{id}', ['uses' => 'StallController@delete']);
        });

        Route::group(['prefix' => 'satuan'], function () {
            Route::get('/', ['uses' => 'SatuanController@index']);
            Route::get('/{id}', ['uses' => 'SatuanController@show']);
            Route::post('/', ['uses' => 'SatuanController@store']);
            Route::post('/{id}', ['uses' => 'SatuanController@update']);
            Route::delete('/{id}', ['uses' => 'SatuanController@delete']);
        });

        Route::group(['prefix' => 'customer-type'], function () {
            Route::get('/', ['uses' => 'CustomerTypeController@index']);
            Route::get('/{id}', ['uses' => 'CustomerTypeController@show']);
            Route::post('/', ['uses' => 'CustomerTypeController@store']);
            Route::post('/{id}', ['uses' => 'CustomerTypeController@update']);
            Route::delete('/{id}', ['uses' => 'CustomerTypeController@delete']);
        });

        Route::group(['prefix' => 'branch'], function () {
            Route::get('/', ['uses' => 'BranchController@index']);
            Route::post('/verify-password', ['uses' => 'BranchController@verifyPassword']);
            Route::get('/{id}', ['uses' => 'BranchController@show']);
            Route::post('/', ['uses' => 'BranchController@store']);
            Route::post('/{id}', ['uses' => 'BranchController@update']);
            Route::post('/update-service-prices/{branch_id}', ['uses' => 'BranchController@updateServicePrices']);
            Route::delete('/{id}', ['uses' => 'BranchController@delete']);
        });

        Route::group(['prefix' => 'customer'], function () {
            Route::get('/', ['uses' => 'CustomerController@index']);
            Route::get('/deposit-usage', ['uses' => 'CustomerController@depositUsage']);
            Route::get('/point-usage', ['uses' => 'CustomerController@pointUsage']);
            Route::get('/{id}/credit-status', ['uses' => 'CustomerController@creditStatus']);
            Route::get('/check-name', ['uses' => 'CustomerController@checkName']);
            Route::get('/{id}', ['uses' => 'CustomerController@show']);
            Route::post('/', ['uses' => 'CustomerController@store']);
            Route::post('/{id}', ['uses' => 'CustomerController@update']);
            Route::delete('/{id}', ['uses' => 'CustomerController@delete']);
        });

        Route::group(['prefix' => 'supplier'], function () {
            Route::get('/', ['uses' => 'SupplierController@index']);
            Route::get('/{id}', ['uses' => 'SupplierController@show']);
            Route::post('/', ['uses' => 'SupplierController@store']);
            Route::post('/{id}', ['uses' => 'SupplierController@update']);
            Route::delete('/{id}', ['uses' => 'SupplierController@delete']);
        });

        Route::group(['prefix' => 'vendor'], function () {
            Route::get('/', ['uses' => 'VendorController@index']);
            Route::get('/{id}', ['uses' => 'VendorController@show']);
            Route::post('/', ['uses' => 'VendorController@store']);
            Route::post('/{id}', ['uses' => 'VendorController@update']);
            Route::delete('/{id}', ['uses' => 'VendorController@delete']);
        });

        Route::group(['prefix' => 'brand'], function () {
            Route::get('/', ['uses' => 'BrandController@index']);
            Route::get('/{id}', ['uses' => 'BrandController@show']);
            Route::post('/', ['uses' => 'BrandController@store']);
            Route::post('/{id}', ['uses' => 'BrandController@update']);
            Route::delete('/{id}', ['uses' => 'BrandController@delete']);
        });

        Route::group(['prefix' => 'type'], function () {
            Route::get('/', ['uses' => 'TypeController@index']);
            Route::get('/{id}', ['uses' => 'TypeController@show']);
            Route::post('/', ['uses' => 'TypeController@store']);
            Route::post('/{id}', ['uses' => 'TypeController@update']);
            Route::delete('/{id}', ['uses' => 'TypeController@delete']);
        });

        Route::group(['prefix' => 'model'], function () {
            Route::get('/', ['uses' => 'ModelController@index']);
            Route::get('/{id}', ['uses' => 'ModelController@show']);
            Route::post('/', ['uses' => 'ModelController@store']);
            Route::post('/{id}', ['uses' => 'ModelController@update']);
            Route::delete('/{id}', ['uses' => 'ModelController@delete']);
        });

        Route::group(['prefix' => 'division'], function () {
            Route::get('/', ['uses' => 'DivisionController@index']);
            Route::get('/structure/{type}', ['uses' => 'DivisionController@structure']);
            Route::get('/{id}', ['uses' => 'DivisionController@show'])->where('id', '[0-9]+');
            Route::post('/', ['uses' => 'DivisionController@store']);
            Route::post('/{id}', ['uses' => 'DivisionController@update'])->where('id', '[0-9]+');
            Route::delete('/{id}', ['uses' => 'DivisionController@delete'])->where('id', '[0-9]+');
        });

        Route::group(['prefix' => 'type-of-part'], function () {
            Route::get('/', ['uses' => 'TypeOfPartController@index']);
            Route::get('/{id}', ['uses' => 'TypeOfPartController@show']);//->where('id', '[0-9]+');
            Route::post('/', ['uses' => 'TypeOfPartController@store']);
            Route::post('/{id}', ['uses' => 'TypeOfPartController@update']);//->where('id', '[0-9]+');
            Route::delete('/{id}', ['uses' => 'TypeOfPartController@destroy']);//->where('id', '[0-9]+');
        });

        Route::group(['prefix' => 'unique-part'], function () {
            Route::get('/', ['uses' => 'UniquePartController@index']);
            Route::get('/{id}', ['uses' => 'UniquePartController@show']);
            Route::get('/by-part/{partId}', ['uses' => 'UniquePartController@byPartId']);
            Route::post('/', ['uses' => 'UniquePartController@store']);
            Route::post('/{id}', ['uses' => 'UniquePartController@update']);
            Route::delete('/{id}', ['uses' => 'UniquePartController@destroy']);
        });

        Route::group(['prefix' => 'asset-type'], function () {
            Route::get('/', ['uses' => 'AssetTypeController@index']);
            Route::get('/{id}', ['uses' => 'AssetTypeController@show']);
            Route::post('/', ['uses' => 'AssetTypeController@store']);
            Route::post('/{id}', ['uses' => 'AssetTypeController@update']);
            Route::delete('/{id}', ['uses' => 'AssetTypeController@delete']);
        });

        Route::group(['prefix' => 'estimation'], function () {
            Route::get('/', ['uses' => 'EstimationController@index']);
            Route::get('/{id}', ['uses' => 'EstimationController@show']);
            Route::post('/', ['uses' => 'EstimationController@store']);
            Route::post('/{id}', ['uses' => 'EstimationController@update']);
            Route::delete('/{id}', ['uses' => 'EstimationController@delete']);
        });

        Route::get('province', ['uses' => 'AreaController@province']);
        Route::get('city', ['uses' => 'AreaController@city']);

        Route::resource('service', ServiceController::class);

        Route::post('/export-parts', 'PartController@export');
        Route::post('/part/update-by-excel', 'PartController@updatePartByExcel');
        Route::post('/part/checked-stock-opname', 'PartController@checkedStockOpname');
        Route::post('/part/checked-part-report', 'PartController@checkedPartReport');
        Route::post('/part/checked-purchase-order', 'PartController@checkedPurchaseOrder');
        Route::post('/part/check-inventory', 'PartController@checkInventory');
        Route::get('/part/{id}/stock-by-branch', 'PartController@stockByBranch');
        Route::resource('part', PartController::class);

        Route::resource('tyre_size', TyreSizeController::class);

        Route::resource('inventory', InventoryController::class);

        Route::resource('asset', AssetController::class);
        Route::resource('discount', DiscountController::class);
        Route::resource('wallet', WalletController::class);

        Route::post('/budget/generate', ['uses' => 'BudgetController@generate']);
        Route::resource('budget', BudgetController::class);

        Route::resource('vehicle', VehicleController::class);
        Route::post('vehicle/{id}/move-customer', 'VehicleController@moveCustomer');


        Route::group(['prefix' => 'purchase-order'], function () {
            Route::get('/', ['uses' => 'PurchaseOrderController@index']);
            Route::get('/force-eligible', ['uses' => 'PurchaseOrderController@forceEligible']);
            Route::post('/check-budget', ['uses' => 'PurchaseOrderController@checkBudget']);
            Route::get('/waiting-delivery', ['uses' => 'PurchaseOrderController@waitingDelivery']);
            Route::get('/{id}', ['uses' => 'PurchaseOrderController@show']);
            Route::post('/', ['uses' => 'PurchaseOrderController@store']);
            Route::post('/change-status/{id}', ['uses' => 'PurchaseOrderController@changeStatus']);
            Route::post('/{id}', ['uses' => 'PurchaseOrderController@update']);
            Route::delete('/{id}', ['uses' => 'PurchaseOrderController@delete']);
        });

        Route::group(['prefix' => 'purchase-order-receive'], function () {
            Route::get('/', ['uses' => 'PurchaseOrderReceiveController@index']);
            Route::get('/{id}', ['uses' => 'PurchaseOrderReceiveController@show']);
            Route::post('/', ['uses' => 'PurchaseOrderReceiveController@store']);
            Route::post('/cancel/{id}', ['uses' => 'PurchaseOrderReceiveController@cancel']);
        });

        Route::group(['prefix' => 'purchase-order-facture'], function () {
            Route::get('/', ['uses' => 'PurchaseOrderFactureController@index']);
            Route::get('/items', ['uses' => 'PurchaseOrderFactureController@getItems']);
            Route::get('/{id}', ['uses' => 'PurchaseOrderFactureController@show']);
            Route::get('/items/last-price', ['uses' => 'PurchaseOrderFactureController@getLastPrice']);
            Route::post('/save-cut-bills/{id}', ['uses' => 'PurchaseOrderFactureController@saveCutBills']);
            Route::post('/', ['uses' => 'PurchaseOrderFactureController@store']);
            Route::post('/cancel/{id}', ['uses' => 'PurchaseOrderFactureController@cancel']);
            Route::post('/{id}', ['uses' => 'PurchaseOrderFactureController@update']);
            Route::delete('/{id}', ['uses' => 'PurchaseOrderFactureController@delete']);
            Route::get('/check-cancel/{id}', ['uses' => 'PurchaseOrderFactureController@checkCancel']);
            //Route::post('/correction-price-check', ['uses' => 'PurchaseOrderFactureController@storeCorrectionPriceCheck']); //tambahan koreksi harga
        });

        Route::group(['prefix' => 'purchase-order-facture-payment'], function () {
            Route::get('/', ['uses' => 'PurchaseOrderFacturePaymentController@index']);
            Route::get('/{id}', ['uses' => 'PurchaseOrderFacturePaymentController@show']);
            Route::post('/', ['uses' => 'PurchaseOrderFacturePaymentController@store']);
            Route::delete('/{id}', ['uses' => 'PurchaseOrderFacturePaymentController@delete']);
        });

        Route::resource('payment-method', PaymentMethodController::class);

        Route::group(['prefix' => 'work-order'], function () {
            Route::get('/', ['uses' => 'WorkOrderController@index']);
            Route::get('/unit-checklist', ['uses' => 'WorkOrderController@unitChecklists']);
            Route::get('/{id}', ['uses' => 'WorkOrderController@show']);
            Route::get('/{id}/overtime-fee', ['uses' => 'WorkOrderController@overtimeFee']);
            Route::get('/onloc-calc/{no}', ['uses' => 'WorkOrderController@onLocCalculation']);
            Route::post('/', ['uses' => 'WorkOrderController@store']);
            Route::post('/send/{id}', ['uses' => 'WorkOrderController@send']);
            Route::post('/change-status/{id}', ['uses' => 'WorkOrderController@changeStatus']);
            Route::post('/change-status-payment/{id}', ['uses' => 'WorkOrderController@changeStatusPayment']);
            Route::post('/change-status-partman/{id}', ['uses' => 'WorkOrderController@changeStatusPartman']);
            Route::post('/unit-checklist/{id}', ['uses' => 'WorkOrderController@saveUnitChecklists']);
            Route::post('/assign-mechanics', ['uses' => 'WorkOrderController@assignMechanics']);
            Route::post('/start-progress', ['uses' => 'WorkOrderController@startProgress']);
            Route::post('/pause-progress', ['uses' => 'WorkOrderController@pauseProgress']);
            Route::post('/finish-progress', ['uses' => 'WorkOrderController@finishProgress']);
            Route::post('/complete-progress', ['uses' => 'WorkOrderController@completeProgress']);
            Route::post('/complete-complaint', ['uses' => 'WorkOrderController@completeComplaint']);
            Route::post('/upload-second-part/{id}', ['uses' => 'WorkOrderController@uploadSecondPart']);
            Route::post('/upload-dpc/{id}', ['uses' => 'WorkOrderController@uploadDpc']);
            Route::post('/partman/{id}', ['uses' => 'WorkOrderController@updateByPartman']);
            Route::post('/update-part/{id}', ['uses' => 'WorkOrderController@updatePart']);
            Route::post('/work-order-part/{id}/cust-approve', ['uses' => 'WorkOrderController@updateCustApprovePart']);
            Route::post('/rate/{id}', ['uses' => 'WorkOrderController@rate']);
            Route::post('/cancel/{id}', ['uses' => 'WorkOrderController@cancel']);
            Route::post('/return/{id}', ['uses' => 'WorkOrderController@woReturn']);
            Route::post('/reopen_mechanic', ['uses' => 'WorkOrderController@reOpenMechanic']);
            Route::post('/{id}', ['uses' => 'WorkOrderController@update']);
            Route::delete('/service/{id}', ['uses' => 'WorkOrderController@deleteService']);
            Route::delete('/part/{id}', ['uses' => 'WorkOrderController@deletePart']);
            Route::delete('/{id}', ['uses' => 'WorkOrderController@delete']);
        });

        Route::group(['prefix' => 'work-order-request'], function () {
            Route::post('/', ['uses' => 'WorkOrderRequestController@store']);
            Route::put('/done/{id}', ['uses' => 'WorkOrderRequestController@done']);
            Route::put('/reject/{id}', ['uses' => 'WorkOrderRequestController@reject']);
            Route::post('/{id}', ['uses' => 'WorkOrderRequestController@update']);
            Route::delete('/{id}', ['uses' => 'WorkOrderRequestController@delete']);
        });

        Route::group(['prefix' => 'work-order-facture'], function () {
            Route::get('/', ['uses' => 'WorkOrderFactureController@index']);
            Route::get('/{id}', ['uses' => 'WorkOrderFactureController@show']);
            Route::post('/', ['uses' => 'WorkOrderFactureController@store']);
            Route::post('/update-pph21/{id}', ['uses' => 'WorkOrderFactureController@updatePph21']);
            Route::post('/update-service-discount/{id}', ['uses' => 'WorkOrderFactureController@updateServiceDiscount']);
            Route::get('/split-print/history/{id}', ['uses' => 'WorkOrderFactureController@splitPrintHistory']);
            Route::get('/split-print/print/{split_id}', ['uses' => 'WorkOrderFactureController@splitPrintReprint']);
            Route::post('/split-print/{id}', ['uses' => 'WorkOrderFactureController@splitPrint']);
            Route::post('/merge-print', ['uses' => 'WorkOrderFactureController@mergePrint']);
            Route::post('/calculate-special-discount/{id}', ['uses' => 'WorkOrderFactureController@calculateSpecialDiscount']);
            Route::post('/special_discount/{id}', ['uses' => 'WorkOrderFactureController@specialDiscount']);
            Route::post('/update_note/{id}', ['uses' => 'WorkOrderFactureController@updateNote']);
            Route::post('/cancel/{id}', ['uses' => 'WorkOrderFactureController@cancel']);
            Route::post('/close/{id}', ['uses' => 'WorkOrderFactureController@close']);
            Route::post('/{id}', ['uses' => 'WorkOrderFactureController@update']);
            Route::delete('/{id}', ['uses' => 'WorkOrderFactureController@delete']);
            Route::delete('/split-print/{id}', ['uses' => 'WorkOrderFactureController@deleteSplitPrint']);
            Route::get('/check-cancel/{id}', ['uses' => 'WorkOrderFactureController@checkCancel']);
        });

        Route::group(['prefix' => 'work-order-facture-payment'], function () {
            Route::get('/', ['uses' => 'WorkOrderFacturePaymentController@index']);
            Route::get('/{id}', ['uses' => 'WorkOrderFacturePaymentController@show']);
            Route::post('/', ['uses' => 'WorkOrderFacturePaymentController@store']);
            Route::delete('/{id}', ['uses' => 'WorkOrderFacturePaymentController@delete']);
        });

        Route::group(['prefix' => 'work-order-facture-recap'], function () {
            Route::get('/', ['uses' => 'WorkOrderFactureRecapController@index']);
            Route::get('/{id}', ['uses' => 'WorkOrderFactureRecapController@show']);
            Route::post('/', ['uses' => 'WorkOrderFactureRecapController@store']);
            Route::post('/print-merge', ['uses' => 'WorkOrderFactureRecapController@printRecapMerge']);
            Route::post('/send/{id}', ['uses' => 'WorkOrderFactureRecapController@send']);
            Route::post('/upload-spk/{id}', ['uses' => 'WorkOrderFactureRecapController@uploadSPK']);
            Route::post('/{id}', ['uses' => 'WorkOrderFactureRecapController@update']);
            Route::delete('/{id}', ['uses' => 'WorkOrderFactureRecapController@delete']);
        });

        Route::group(['prefix' => 'work-order-facture-recap-item'], function () {
            Route::get('/{id}', ['uses' => 'WorkOrderFactureRecapItemsController@show']);
        });

        Route::group(['prefix' => 'coupon-service-recap'], function () {
            Route::get('/available', ['uses' => 'CouponServiceRecapController@available']);
            Route::get('/', ['uses' => 'CouponServiceRecapController@index']);
            Route::get('/{id}', ['uses' => 'CouponServiceRecapController@show']);
            Route::post('/', ['uses' => 'CouponServiceRecapController@store']);
            Route::post('/send/{id}', ['uses' => 'CouponServiceRecapController@send']);
            Route::post('/paid/{id}', ['uses' => 'CouponServiceRecapController@paid']);
            Route::post('/claim/{id}', ['uses' => 'CouponServiceRecapController@claim']);
            Route::post('/{id}', ['uses' => 'CouponServiceRecapController@update']);
            Route::delete('/{id}', ['uses' => 'CouponServiceRecapController@delete']);
        });

        Route::group(['prefix' => 'purchase-order-facture-recap'], function () {
            Route::get('/', ['uses' => 'PurchaseOrderFactureRecapController@index']);
            Route::get('/{id}', ['uses' => 'PurchaseOrderFactureRecapController@show']);
            Route::post('/', ['uses' => 'PurchaseOrderFactureRecapController@store']);
            Route::post('/send/{id}', ['uses' => 'PurchaseOrderFactureRecapController@send']);
            Route::post('/{id}', ['uses' => 'PurchaseOrderFactureRecapController@update']);
            Route::delete('/{id}', ['uses' => 'PurchaseOrderFactureRecapController@delete']);
        });

        Route::group(['prefix' => 'sales-order-facture-recap'], function () {
            Route::get('/', ['uses' => 'SalesOrderFactureRecapController@index']);
            Route::get('/{id}', ['uses' => 'SalesOrderFactureRecapController@show']);
            Route::post('/', ['uses' => 'SalesOrderFactureRecapController@store']);
            Route::post('/send/{id}', ['uses' => 'SalesOrderFactureRecapController@send']);
            Route::post('/{id}', ['uses' => 'SalesOrderFactureRecapController@update']);
            Route::delete('/{id}', ['uses' => 'SalesOrderFactureRecapController@delete']);
        });

        Route::group(['prefix' => 'sales-order-facture-recap-items'], function () {
            Route::get('/{id}', ['uses' => 'SalesOrderFactureRecapItemsController@show']);
        });

        Route::group(['prefix' => 'outcome-facture-recap'], function () {
            Route::get('/', ['uses' => 'OutcomeFactureRecapController@index']);
            Route::get('/{id}', ['uses' => 'OutcomeFactureRecapController@show']);
            Route::post('/', ['uses' => 'OutcomeFactureRecapController@store']);
            Route::post('/send/{id}', ['uses' => 'OutcomeFactureRecapController@send']);
            Route::post('/{id}', ['uses' => 'OutcomeFactureRecapController@update']);
            Route::delete('/{id}', ['uses' => 'OutcomeFactureRecapController@delete']);
        });

        Route::group(['prefix' => 'report'], function () {
            Route::get('/popular-times', ['uses' => 'ReportController@popularTimes']);
            Route::get('/customer-map', ['uses' => 'ReportController@customerMap']);
            Route::get('/top-customers', ['uses' => 'ReportController@topCustomers']);
            Route::get('/customer-type-pie', ['uses' => 'ReportController@customerTypePie']);
            Route::get('/brand-pie', ['uses' => 'ReportController@brandPie']);
            Route::get('/brand-model-pie', ['uses' => 'ReportController@brandModelPie']);
            Route::get('/top-customers-total', ['uses' => 'ReportController@topCustomersByTotal']);
            Route::get('/service-income', ['uses' => 'ReportController@serviceIncome']);
            Route::post('/service-income/export', ['uses' => 'ReportController@serviceIncomeExport']);
            Route::get('/unit-enter', ['uses' => 'ReportController@unitEnter']);
            Route::post('/unit-enter/export', ['uses' => 'ReportController@unitEnterExport']);
            Route::get('/unit-entry-summary', ['uses' => 'ReportController@unitEntrySummary']);
            Route::get('/stock-sparepart', ['uses' => 'ReportController@stockSparepart']);
            Route::post('/stock-sparepart/export', ['uses' => 'ReportController@stockSparepartExport']);
            Route::get('/outcome', ['uses' => 'ReportController@outcome']);
            Route::post('/outcome/export', ['uses' => 'ReportController@outcomeExport']);
            Route::get('/service', ['uses' => 'ReportController@service']);
            Route::post('/service/export', ['uses' => 'ReportController@serviceExport']);
            Route::get('/productivity', ['uses' => 'ReportController@productivity']);
            Route::get('/productivity-cashier', ['uses' => 'ReportController@productivityCashier']);
            Route::get('/productivity-admin', ['uses' => 'ReportController@productivityAdmin']);
            Route::get('/productivity-partman', ['uses' => 'ReportController@productivityPartman']);
            Route::get('/productivity-kabeng', ['uses' => 'ReportController@productivityKabeng']);
            Route::post('/productivity/export', ['uses' => 'ReportController@productivityExport']);
            Route::get('/part', ['uses' => 'ReportController@part']);
            Route::post('/part/export', ['uses' => 'ReportController@partExport']);
            Route::get('/income', ['uses' => 'ReportController@income']);
            Route::post('/income/export', ['uses' => 'ReportController@incomeExport']);
            Route::get('/receive', ['uses' => 'ReportController@receive']);
            Route::post('/receive/export', ['uses' => 'ReportController@receiveExport']);
            Route::get('/customer-receivables-summary', ['uses' => 'ReportController@customerReceivablesSummary']);
            Route::get('/customer-deposit', ['uses' => 'ReportController@customerDeposit']);
            Route::post('/customer-deposit/export', ['uses' => 'ReportController@customerDepositExport']);
            Route::get('/sales-order', ['uses' => 'ReportController@salesOrder']);
            Route::post('/sales-order/export', ['uses' => 'ReportController@salesOrderExport']);
            Route::get('/purchase-order', ['uses' => 'ReportController@purchaseOrder']);
            Route::get('/purchase-order/received-history', ['uses' => 'ReportController@purchaseOrderReceivedHistory']);
            Route::get('/purchase-order/facture-history', ['uses' => 'ReportController@purchaseOrderFactureHistory']);
            Route::post('/purchase-order/export', ['uses' => 'ReportController@purchaseOrderExport']);
            Route::post('/purchase-order/unreceived-parts/export', ['uses' => 'ExportController@exportUnreceivedParts']);
            Route::get('/supplier', ['uses' => 'ReportController@supplier']);
            Route::post('/supplier/export', ['uses' => 'ReportController@supplierExport']);
            Route::get('/stock-opname', ['uses' => 'ReportController@stockOpname']);
            Route::post('/stock-opname/export', ['uses' => 'ReportController@stockOpnameExport']);
            Route::get('/order-part', ['uses' => 'ReportController@orderPart']);
            Route::post('/order-part/export', ['uses' => 'ReportController@orderPartExport']);
            Route::get('/unit-service', ['uses' => 'ReportController@unitService']);
            Route::post('/unit-service/export', ['uses' => 'ReportController@unitServiceExport']);
            Route::get('/daily', ['uses' => 'ReportController@daily']);
            Route::post('/daily/export', ['uses' => 'ReportController@dailyExport']);
            Route::get('/monthly', ['uses' => 'ReportController@monthly']);
            Route::post('/monthly/export', ['uses' => 'ReportController@monthlyExport']);
            Route::get('/follow-up', ['uses' => 'ReportController@followUp']);
            Route::post('/follow-up/checklist', ['uses' => 'ReportController@saveFollowUpChecklist']);
            Route::delete('/follow-up/checklist', ['uses' => 'ReportController@deleteFollowUpChecklist']);
            Route::get('/anggaran', ['uses' => 'ReportController@anggaran']);
        });

        Route::group(['prefix' => 'sales-order'], function () {
            Route::get('/', ['uses' => 'SalesOrderController@index']);
            Route::get('/{id}', ['uses' => 'SalesOrderController@show']);
            Route::get('/{id}/available-items', ['uses' => 'SalesOrderController@availableItems']);
            Route::get('/{id}/has-facture', ['uses' => 'SalesOrderController@hasFacture']);
            Route::get('/{id}/return-consignments', ['uses' => 'SalesOrderController@getReturnConsignments']);
            Route::post('/', ['uses' => 'SalesOrderController@store']);
            Route::post('/cancel/{id}', ['uses' => 'SalesOrderController@cancel']);
            Route::post('/{id}', ['uses' => 'SalesOrderController@update']);
            Route::post('/return-consignment/{id}', ['uses' => 'SalesOrderController@returnConsignment']);
            Route::delete('/{id}', ['uses' => 'SalesOrderController@delete']);
        });

        Route::group(['prefix' => 'sales-order-part-notes'], function () {
            Route::get('/{salesOrderId}', ['uses' => 'SalesOrderPartNoteController@index']);
            Route::post('/{salesOrderId}', ['uses' => 'SalesOrderPartNoteController@store']);
            Route::post('/sync-status/{salesOrderId}', ['uses' => 'SalesOrderPartNoteController@syncStatus']);
            Route::put('/update/{id}', ['uses' => 'SalesOrderPartNoteController@update']);
            Route::delete('/{id}', ['uses' => 'SalesOrderPartNoteController@destroy']);
        });

        Route::group(['prefix' => 'sales-order-facture'], function () {
            Route::get('/', ['uses' => 'SalesOrderFactureController@index']);
            Route::get('/items', ['uses' => 'SalesOrderFactureController@getItems']);
            Route::get('/{id}', ['uses' => 'SalesOrderFactureController@show']);
            Route::post('/', ['uses' => 'SalesOrderFactureController@store']);
            Route::post('/cancel/{id}', ['uses' => 'SalesOrderFactureController@cancel']);
            Route::post('/{id}', ['uses' => 'SalesOrderFactureController@update']);
            Route::delete('/{id}', ['uses' => 'SalesOrderFactureController@destroy']);
            Route::get('/check-cancel/{id}', ['uses' => 'SalesOrderFactureController@checkCancel']);
        });

        Route::group(['prefix' => 'delivery-schedule'], function () {
            Route::get('/', ['uses' => 'DeliveryScheduleController@index']);
            Route::get('/{id}', ['uses' => 'DeliveryScheduleController@show']);
            Route::post('/status/{id}', ['uses' => 'DeliveryScheduleController@updateStatus']);
            Route::post('/optimize-route', ['uses' => 'DeliveryScheduleController@optimizeRoute']);
        });

        Route::group(['prefix' => 'maps'], function () {
            Route::post('/extract-coordinate', ['uses' => 'MapsController@extractCoordinate']);
        });

        Route::get('/outcome/employee-loan-options', ['uses' => 'OutcomeController@employeeLoanOptions']);
        Route::resource('purpose-consumables', PurposeConsumableController::class);

        Route::resource('consumable', ConsumableController::class);
        Route::post('/consumable/change-status', ['uses' => 'ConsumableController@updateStatus']);

        Route::resource('consumable-items', ConsumableController::class);

        Route::resource('sales-order-facture-payment', SalesOrderFacturePaymentController::class);

        Route::get('cashflow', ['uses' => 'CashFlowController@index']);

        Route::resource('outcome', OutcomeController::class);
        Route::post('/outcome/change-status', ['uses' => 'OutcomeController@updateStatus']);
        Route::resource('purpose-outcomes', OutcomePurposeController::class);

        Route::group(['prefix' => 'outcome-facture'], function () {
            Route::get('/', ['uses' => 'OutcomeFactureController@index']);
            Route::get('/{id}', ['uses' => 'OutcomeFactureController@show']);
            Route::post('/', ['uses' => 'OutcomeFactureController@store']);
            Route::post('/cancel/{id}', ['uses' => 'OutcomeFactureController@cancel']);
            Route::post('/{id}', ['uses' => 'OutcomeFactureController@update']);
            Route::delete('/{id}', ['uses' => 'OutcomeFactureController@destroy']);
        });

        Route::group(['prefix' => 'outcome-facture-payment'], function () {
            Route::get('/', ['uses' => 'OutcomeFacturePaymentController@index']);
            Route::post('', ['uses' => 'OutcomeFacturePaymentController@store']);
            Route::delete('/{id}', ['uses' => 'OutcomeFacturePaymentController@delete']);
            Route::get('/{id}', ['uses' => 'OutcomeFacturePaymentController@show']);
        });

        Route::group(['prefix' => 'wallet-transaction'], function () {
            Route::get('/', ['uses' => 'WalletTransactionController@index']);
            Route::get('/{id}', ['uses' => 'WalletTransactionController@show']);
            Route::post('/', ['uses' => 'WalletTransactionController@store']);
            Route::put('/change-status', ['uses' => 'WalletTransactionController@updateStatus']);
            Route::put('/{id}', ['uses' => 'WalletTransactionController@update']);
            Route::delete('/{id}', ['uses' => 'WalletTransactionController@destroy']);
        });


        Route::group(['prefix' => 'customer-deposit'], function () {
            Route::get('/available', ['uses' => 'CustomerDepositController@availableDeposits']);
            Route::get('/part-info', ['uses' => 'CustomerDepositController@partInfo']);
            Route::get('/unused-order-parts', ['uses' => 'CustomerDepositController@unusedOrderParts']);
            Route::get('/', ['uses' => 'CustomerDepositController@index']);
            Route::get('/{id}', ['uses' => 'CustomerDepositController@show']);
            Route::post('/transfer', ['uses' => 'CustomerDepositController@transfer']);
            Route::post('/refund', ['uses' => 'CustomerDepositController@refundRequest']);
            Route::put('/refund/approve', ['uses' => 'CustomerDepositController@refundApproval']);
            Route::post('/', ['uses' => 'CustomerDepositController@store']);
            Route::put('/change-status', ['uses' => 'CustomerDepositController@updateStatus']);
            Route::put('/{id}', ['uses' => 'CustomerDepositController@update']);
            Route::delete('/{id}', ['uses' => 'CustomerDepositController@destroy']);
        });

        Route::group(['prefix' => 'notification'], function () {
            Route::get('/', ['uses' => 'NotificationController@index']);
            Route::post('/read/{id}', ['uses' => 'NotificationController@read']);
            Route::post('/read-all', ['uses' => 'NotificationController@readAll']);
        });

        Route::group(['prefix' => 'salary-component'], function () {
            Route::get('/', ['uses' => 'SalaryComponentController@index']);
            Route::get('/{id}', ['uses' => 'SalaryComponentController@show']);
            Route::post('/', ['uses' => 'SalaryComponentController@store']);
            Route::post('/{id}', ['uses' => 'SalaryComponentController@update']);
            Route::delete('/{id}', ['uses' => 'SalaryComponentController@delete']);
        });

        Route::group(['prefix' => 'attendance'], function () {
            Route::get('/', ['uses' => 'AttendanceController@index']);
            Route::get('/{id}', ['uses' => 'AttendanceController@show']);
            Route::post('/', ['uses' => 'AttendanceController@store']);
            Route::post('/import', ['uses' => 'AttendanceController@importExcel']);
            Route::put('/{id}', ['uses' => 'AttendanceController@update']);
            Route::delete('/{id}', ['uses' => 'AttendanceController@delete']);
        });

        Route::group(['prefix' => 'cleanliness'], function () {
            Route::get('/', ['uses' => 'CleanlinessController@index']);
            Route::get('/{id}', ['uses' => 'CleanlinessController@show']);
            Route::post('/', ['uses' => 'CleanlinessController@store']);
            Route::put('/{id}', ['uses' => 'CleanlinessController@update']);
            Route::delete('/{id}', ['uses' => 'CleanlinessController@delete']);
        });

        Route::group(['prefix' => 'sop-score'], function () {
            Route::get('/', ['uses' => 'SopScoreController@index']);
            Route::get('/{id}', ['uses' => 'SopScoreController@show']);
            Route::post('/', ['uses' => 'SopScoreController@store']);
            Route::put('/{id}', ['uses' => 'SopScoreController@update']);
            Route::delete('/{id}', ['uses' => 'SopScoreController@delete']);
        });

        Route::group(['prefix' => 'employee-grade'], function () {
            Route::get('/', ['uses' => 'EmployeeGradeController@index']);
            Route::get('/{id}', ['uses' => 'EmployeeGradeController@show']);
            Route::post('/', ['uses' => 'EmployeeGradeController@store']);
            Route::post('/{id}', ['uses' => 'EmployeeGradeController@update']);
            Route::delete('/{id}', ['uses' => 'EmployeeGradeController@delete']);
        });

        Route::group(['prefix' => 'employee-level'], function () {
            Route::post('/export', ['uses' => 'ExportController@exportEmployeeLevels']);
            Route::post('/update-by-excel', ['uses' => 'EmployeeLevelController@updateByExcel']);
            Route::get('/', ['uses' => 'EmployeeLevelController@index']);
            Route::get('/{id}', ['uses' => 'EmployeeLevelController@show']);
            Route::post('/', ['uses' => 'EmployeeLevelController@store']);
            Route::post('/{id}', ['uses' => 'EmployeeLevelController@update']);
            Route::delete('/{id}', ['uses' => 'EmployeeLevelController@delete']);
        });

        Route::group(['prefix' => 'payslip'], function () {
            Route::get('/', ['uses' => 'PayslipController@index']);
            Route::get('/{id}', ['uses' => 'PayslipController@show']);
            Route::post('/generate', ['uses' => 'PayslipController@generate']);
            Route::delete('/{id}', ['uses' => 'PayslipController@delete']);
        });

        Route::group(['prefix' => 'event'], function () {
            Route::get('/', ['uses' => 'EventController@index']);
            Route::get('/{id}', ['uses' => 'EventController@show']);
            Route::post('/', ['uses' => 'EventController@store']);
            Route::post('/{id}', ['uses' => 'EventController@update']);
            Route::delete('/{id}', ['uses' => 'EventController@delete']);
        });

        Route::group(['prefix' => 'personal-task'], function () {
            Route::get('/', ['uses' => 'PersonalTaskController@index']);
            Route::post('/', ['uses' => 'PersonalTaskController@store']);
            Route::post('/{id}', ['uses' => 'PersonalTaskController@update']);
            Route::delete('/{id}', ['uses' => 'PersonalTaskController@delete']);
        });

        Route::group(['prefix' => 'shift'], function () {
            Route::get('/', ['uses' => 'ShiftController@index']);
            Route::get('/{id}', ['uses' => 'ShiftController@show']);
            Route::post('/', ['uses' => 'ShiftController@store']);
            Route::post('/{id}', ['uses' => 'ShiftController@update']);
            Route::delete('/{id}', ['uses' => 'ShiftController@delete']);
        });

        Route::group(['prefix' => 'shift-schedule'], function () {
            Route::get('/', ['uses' => 'ShiftScheduleController@index']);
            Route::get('/{id}', ['uses' => 'ShiftScheduleController@show']);
            Route::post('/', ['uses' => 'ShiftScheduleController@store']);
            Route::post('/{id}', ['uses' => 'ShiftScheduleController@update']);
            Route::delete('/{id}', ['uses' => 'ShiftScheduleController@delete']);
        });

        Route::group(['prefix' => 'duty-permission'], function () {
            Route::get('/', ['uses' => 'DutyPermissionController@index']);
            Route::get('/{id}', ['uses' => 'DutyPermissionController@show']);
            Route::post('/', ['uses' => 'DutyPermissionController@store']);
            Route::post('/{id}', ['uses' => 'DutyPermissionController@update']);
            Route::post('/approve/{id}', ['uses' => 'DutyPermissionController@approve']);
            Route::post('/reject/{id}', ['uses' => 'DutyPermissionController@reject']);
            Route::delete('/{id}', ['uses' => 'DutyPermissionController@delete']);
        });

        Route::group(['prefix' => 'part-warranty-claim'], function () {
            Route::get('/', ['uses' => 'PartWarrantyClaimController@index']);
            Route::get('/{id}', ['uses' => 'PartWarrantyClaimController@show']);
            Route::get('/exchange-goods/{id}', ['uses' => 'PartWarrantyClaimController@getExchangeGoods']);
            Route::post('/cut-bills/{id}', ['uses' => 'PartWarrantyClaimController@saveCutBills']);
            Route::post('/exchange-goods/{id}', ['uses' => 'PartWarrantyClaimController@saveExchangeGoods']);
            Route::post('/generate/{id}', ['uses' => 'PartWarrantyClaimController@generateExchangeGoods']);
            Route::post('/send-to-wh/{id}', ['uses' => 'PartWarrantyClaimController@sendToWh']);
            Route::post('/', ['uses' => 'PartWarrantyClaimController@store']);
            Route::post('/{id}', ['uses' => 'PartWarrantyClaimController@update']);
            Route::delete('/{id}', ['uses' => 'PartWarrantyClaimController@delete']);
            Route::post('/approve/{id}', ['uses' => 'PartWarrantyClaimController@approve']);
            Route::post('/reject/{id}', ['uses' => 'PartWarrantyClaimController@reject']);
            Route::post('/cancel/{id}', ['uses' => 'PartWarrantyClaimController@cancel']);
        });

        Route::group(['prefix' => 'cut-bills'], function () {
            Route::get('/', ['uses' => 'CutBillController@index']);
        });

        Route::group(['prefix' => 'discount-service'], function () {
            Route::get('/by-services', ['uses' => 'DiscountController@getDiscountsByServices']);
            Route::post('/by-services', ['uses' => 'DiscountController@getDiscountsByServices']);
        });

        Route::get('/dashboard', ['uses' => 'UserController@dashboard']);
    });


    // print
    Route::get('/work-order/print/{id}', ['uses' => 'WorkOrderController@print']);
    Route::get('/work-order/print-image/{id}', ['uses' => 'WorkOrderController@printImage']);
    Route::get('/work-order-facture/print/{id}', ['uses' => 'WorkOrderFactureController@printFacture']);
    Route::get('/work-order-facture/print-image/{id}', ['uses' => 'WorkOrderFactureController@printFactureImage']);
    Route::get('/work-order/delivery-note/{id}', ['uses' => 'WorkOrderFactureController@printDeliveryNote']);
    Route::get('/work-order-facture/receipt/print/{id}', ['uses' => 'WorkOrderFacturePaymentController@printReceipt']);
    Route::get('/work-order-facture-recap/print/{id}', ['uses' => 'WorkOrderFactureRecapController@printRecap']);
    Route::get('/work-order-facture-recap/receipt/print/{id}', ['uses' => 'WorkOrderFactureRecapController@printReceipt']);

    Route::get('/purchase-order/print/{id}', ['uses' => 'PurchaseOrderController@print']);
    Route::get('/purchase-order-receive/print/{id}', ['uses' => 'PurchaseOrderReceiveController@print']);
    Route::get('/purchase-order-facture/print/{id}', ['uses' => 'PurchaseOrderFactureController@print']);
    Route::get('/purchase-order-facture-recap/print/{id}', ['uses' => 'PurchaseOrderFactureRecapController@printRecap']);

    Route::get('/sales-order/print/{id}', ['uses' => 'SalesOrderController@print']);
    Route::get('/sales-order-facture/print/{id}', ['uses' => 'SalesOrderFactureController@print']);
    Route::get('/sales-order-facture/receipt/print/{id}', ['uses' => 'SalesOrderFacturePaymentController@printReceipt']);
    Route::get('/sales-order-facture-recap/print/{id}', ['uses' => 'SalesOrderFactureRecapController@printRecap']);
    Route::get('/sales-order-facture-recap/receipt/print/{id}', ['uses' => 'SalesOrderFactureRecapController@printReceipt']);

    Route::get('/outcome/print/{id}', ['uses' => 'OutcomeController@print']);
    Route::get('/outcome-facture-recap/print/{id}', ['uses' => 'OutcomeFactureRecapController@printRecap']);

    Route::get('/coupon-service-recap/print/{id}', ['uses' => 'CouponServiceRecapController@printRecap']);
    Route::get('/coupon-service-recap/receipt/print/{id}', ['uses' => 'CouponServiceRecapController@printReceipt']);

    Route::get('/customer-deposit/print/{id}', ['uses' => 'CustomerDepositController@printReceipt']);

    Route::get('/payslip/print/{id}', ['uses' => 'PayslipController@printPayslip']);

    Route::post('/upload', ['uses' => 'FileController@upload']);
});
