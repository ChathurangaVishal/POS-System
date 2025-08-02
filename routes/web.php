<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
//use App\Http\Controllers\manage\AdminController;
use App\Http\Controllers\manage\CashierController;
use App\Http\Controllers\manage\CustomerController;
use App\Http\Controllers\manage\ItemController;
use App\Http\Controllers\manage\SuperadminController;
use App\Http\Controllers\manage\SupplierController;
use App\Http\Controllers\manage\WebController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

/*   #t02 - Remove this Default Route, because I create new Route
Route::get('/', function () {
    return view('welcome');
});
*/

#t02 - This is new Route for Login Page
Route::get('login', [AuthController::class, 'login'])->name('login');

Route::get('/', [AuthController::class, 'landing'])->name('landing');

#t03 - This is route for login data verify function(with database)
Route::post('/login_post', [AuthController::class, 'login_post'])->name('login_post');

#t03 - This is route for SuperAdmin
Route::group(['middleware' => 'superadmin'], function () {
    Route::get('superadmin/dashboard', [DashboardController::class, 'dashboard'])->name('superadmin.dashboard');

    #t04 - cashier manage
    Route::get('superadmin/add/cashier', [SuperadminController::class, 'add_cashier'])->name('sa.add.cashier');
    Route::post('insert_cashier', [SuperadminController::class, 'insert_cashier'])->name('insert_cashier');
    Route::get('superadmin/view/cashier', [SuperadminController::class, 'view_cashier'])->name('sa.view.cashier');
    Route::get('superadmin/update/{cashierId}/cashier', [SuperadminController::class, 'update_cashier'])->name('sa.update.cashier');
    Route::post('update/{cashierId}/', [SuperadminController::class, 'update_cashier_details'])->name('sa.update.cashier.details');
    Route::get('superadmin/delete/{cashierId}', [SuperadminController::class, 'remove_cashier'])->name('sa.delete.cashier');


    #t04 - customer manage
    //Route::get('superadmin/add/customer', [SuperadminController::class, 'add_customer'])->name('sa.add.customer');
    //Route::get('superadmin/view/customer', [SuperadminController::class, 'view_customer'])->name('sa.view.customer');
    Route::get('superadmin/update/customer', [SuperadminController::class, 'update_customer'])->name('sa.update.customer');
    Route::get('superadmin/delete/customer/{customerId}', [SuperadminController::class, 'remove_customer'])->name('sa.delete.customer');

    #t04 - supplier manage
    Route::get('superadmin/add/supplier', [SuperadminController::class, 'add_supplier'])->name('sa.add.supplier');
    Route::post('insert_supplier', [SuperadminController::class, 'insert_supplier'])->name('insert.supplier');
    Route::get('superadmin/view/supplier', [SuperadminController::class, 'view_supplier'])->name('sa.view.supplier');
    Route::get('superadmin/update/supplier/{supplierId}', [SuperadminController::class, 'update_supplier'])->name('sa.update.supplier');
    Route::post('update/supplier/{supplierId}/', [SuperadminController::class, 'update_supplier_details'])->name('sa.update.supplier.details');
    Route::get('superadmin/delete/supplier/{supplierId}', [SuperadminController::class, 'remove_supplier'])->name('sa.delete.supplier');

    #t04 - item manage
    Route::get('superadmin/add/item', [SuperadminController::class, 'add_item'])->name('sa.add.item');
    Route::post('insert_item', [SuperadminController::class, 'insert_item'])->name('insert.item');
    //Route::get('superadmin/view/item', [SuperadminController::class, 'view_item'])->name('sa.view.item');
    Route::get('superadmin/update/item/{itemId}', [SuperadminController::class, 'update_item'])->name('sa.update.item');
    Route::put('update/item/{itemId}/', [SuperadminController::class, 'update_item_details'])->name('sa.update.item.details');
    Route::get('superadmin/delete/item/{itemId}', [SuperadminController::class, 'delete_item'])->name('sa.delete.item');
    // Route::get('superadmin/less-quentity', [SuperadminController::class, 'less_quentity'])->name('sa.less.quentity');
    Route::get('superadmin/bar-code', [ItemController::class, 'bar_code'])->name('sa.bar.code');
    Route::post('create-barcode/', [ItemController::class, 'create_barcode'])->name('create.barcode');

    #t04 - ordering process
    Route::get('superadmin/prepare', [SuperadminController::class, 'prepare_order'])->name('sa.prepare.order');
    Route::get('superadmin/order-history', [SuperadminController::class, 'order_history'])->name('sa.order.history');
    Route::get('superadmin/update-order', [SuperadminController::class , 'update_order'])->name('sa.update.order');

    // #t04 - selling
    // Route::get('superadmin/pos', [SuperadminController::class, 'pos'])->name('sa.pos');
    // Route::get('superadmin/pos-history', [SuperadminController::class, 'pos_history'])->name('sa.pos.history');

    #t04 - help
    //Route::get('superadmin/help', [SuperadminController::class, 'help'])->name('sa.help');


});

#t03 - This is route for Cashier
Route::group(['middleware' => 'cashier'], function () {
    Route::get('cashier/dashboard', [DashboardController::class, 'dashboard'])->name('cashier.dashboard');

    #t04 - customer manage
    //Route::get('cashier/add/customer', [CashierController::class, 'add_customer'])->name('cashier.add.customer');
    //Route::get('cashier/view/customer', [CashierController::class, 'view_customer'])->name('cashier.view.customer');

    #t04 - item manage
    Route::get('cashier/view/item', [CashierController::class, 'view_item'])->name('cashier.view.item');
    Route::get('cashier/less-quentity', [CashierController::class, 'less_quentity'])->name('cashier.less.quentity');

    #t04 - selling
    //Route::get('cashier/pos', [CashierController::class, 'pos'])->name('cashier.pos');
    Route::get('cashier/pos-history', [CashierController::class, 'pos_history'])->name('cashier.pos.history');

    #t04 - help
    //Route::get('cashier/help', [CashierController::class, 'help'])->name('cashier.help');


});


#t03 - This is route for customer
Route::group(['middleware' => 'customer'], function () {
    Route::get('customer/dashboard', [DashboardController::class, 'dashboard'])->name('customer.dashboard');

    #t04 - wallet
    Route::get('customer/wallet', [CustomerController::class, 'wallet'])->name('customer.wallet');
    Route::get('customer/deposit', [CustomerController::class, 'deposit'])->name('customer.deposit');
    Route::get('customer/bill-payment', [CustomerController::class, 'bill_payment'])->name('customer.bill.payment');
    Route::get('customer/history', [CustomerController::class, 'history'])->name('customer.history');

    #t04 - help
    Route::get('customer/help', [CustomerController::class, 'help'])->name('customer.help');
});


#t03 - This is route for supplier
Route::group(['middleware' => 'supplier'], function () {
    Route::get('supplier/dashboard', [DashboardController::class, 'dashboard'])->name('supplier.dashboard');

    #t04 - supplier item manage
    Route::get('supplier/add/item', [SupplierController::class, 'item_add'])->name('supplier.add.item');
    Route::get('supplier/view/item', [SupplierController::class, 'item_view'])->name('supplier.view.item');
    Route::get('supplier/update/item', [SupplierController::class, 'item_update'])->name('supplier.update.item');

    // Route::get('supplier/less-quentity', [SupplierController::class, 'less_quentity'])->name('supplier.less.quentity');
    Route::get('/supplier/low-stock', [SupplierController::class, 'less_quentity'])
    ->middleware('auth:supplier')
    ->name('supplier.less.quantity');


    #t04 - order process
    Route::get('supplier/manage-order', [SupplierController::class, 'manage_order'])->name('supplier.manage.order');
    Route::get('supplier/order-history', [SupplierController::class, 'order_history'])->name('supplier.order.history');

    #t04 - help
    Route::get('supplier/help', [SupplierController::class, 'help'])->name('supplier.help');
});

#t03 - This is route for logout
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

#t06
//Route::get('/dashboard', [DashboardController::class, 'dashboard'])->middleware('auth');

#t07
Route::middleware(['auth:web'])->group(function () {
    Route::get('/help', [WebController::class, 'help'])->name('help');

    #t07 - selling
    Route::get('/pos', [WebController::class, 'pos'])->name('pos');
    Route::get('/pos-history', [WebController::class, 'pos_history'])->name('pos.history');

    #t07 - item manage
    Route::get('/view/item', [WebController::class, 'view_item'])->name('view.item');
    Route::get('/less-quentity', [WebController::class, 'less_quentity'])->name('less.quentity');
    Route::get('/api/supplier/lookup', [WebController::class, 'lookupSupplier'])->name('supplier.lookup');

    #t07 - customer manage
    Route::get('/add/customer', [WebController::class, 'add_customer_page'])->name('add.customer.page');
    Route::post('/add/custoer-details', [WebController::class, 'add_customer'])->name('insert.customer');
    Route::get('/view/customer', [WebController::class, 'view_customer'])->name('view.customer');
    Route::get('/update/{customer_id}/customer', [WebController::class, 'update_customer'])->name('update.customer.page');
    Route::post('/update/customer-details/{customerId}', [WebController::class, 'update_customer_details'])->name('update.customer.details');


    Route::post('/pos/store', [WebController::class, 'store'])->name('pos.store');
    Route::get('/pos/receipt/{order_id}', [WebController::class, 'showReceipt'])->name('pos.receipt');
    Route::get('/api/customer/lookup', [WebController::class, 'lookupCustomer'])->name('api.customer.lookup');
    Route::get('/api/barcode/lookup', [WebController::class, 'lookupBarcode'])->name('api.barcode.lookup');
});

