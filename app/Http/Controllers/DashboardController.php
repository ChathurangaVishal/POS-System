<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
//use Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        if (Auth::guard('web')->check()) {

            $user = Auth::guard('web')->user();

            // Count items with low stock
            // Assuming 'quantity' is the current stock and 'minimum_quantity' is the threshold for
            $lowStockCount = Item::whereColumn('quantity', '<', 'minimum_quantity')->count();

            // Common: Daily and Monthly Profit
            $today = Carbon::today();
            $startOfMonth = Carbon::now()->startOfMonth();
            $endOfMonth = Carbon::now()->endOfMonth();

            // Daily Profit
            $dailyProfit = DB::table('order_items')
                ->join('items', 'order_items.item_id', '=', 'items.item_id')
                ->join('orders', 'order_items.order_id', '=', 'orders.order_id')
                ->whereDate('orders.order_date', $today)
                ->select(DB::raw('SUM((order_items.unit_price - items.buy_price - ((order_items.unit_price * order_items.discount) / 100)) * order_items.quantity) AS total_profit'))
                ->value('total_profit');

            // Monthly Profit
            $monthlyProfit = DB::table('order_items')
                ->join('items', 'order_items.item_id', '=', 'items.item_id')
                ->join('orders', 'order_items.order_id', '=', 'orders.order_id')
                ->whereBetween('orders.order_date', [$startOfMonth, $endOfMonth])
                ->select(DB::raw('SUM((order_items.unit_price - items.buy_price - ((order_items.unit_price * order_items.discount) / 100)) * order_items.quantity) AS total_profit'))
                ->value('total_profit');

            // Ensure numeric defaults
            $dailyProfit = $dailyProfit ?? 0;
            $monthlyProfit = $monthlyProfit ?? 0;

            // Fetch items with low stock
            // This is already done above with $lowStockCount, but if you need the items
            $items = Item::whereColumn('quantity', '<', 'minimum_quantity')->get();

            if ($user->is_role == 0) {
                $totalCustomer = \App\Models\Customer::count();

                return view('dashboard.superadmin', compact('lowStockCount', 'totalCustomer', 'dailyProfit', 'monthlyProfit', 'items'));
            } elseif ($user->is_role == 1) {
                $totalCustomer = \App\Models\Customer::count();

                return view('dashboard.cashier', compact('lowStockCount', 'dailyProfit', 'monthlyProfit', 'totalCustomer', 'items'));
            }
        } elseif (Auth::guard('customer')->check()) {

             $items = Item::all();
            return view('dashboard.customer',compact('items'));

        } elseif (Auth::guard('supplier')->check()) {
            $supplier = Auth::guard('supplier')->user();

            $lowStockCount = Item::where('supplier_id', $supplier->supplier_id)
                ->whereColumn('quantity', '<', 'minimum_quantity')
                ->count();


            $items_supplier = Item::where('supplier_id', $supplier->supplier_id)
                ->whereColumn('quantity', '<', 'minimum_quantity')
                ->orderBy('updated_at', 'desc')
                ->get();

            $totalSuppliedItems = Item::where('supplier_id', $supplier->supplier_id)->count();

            $data = Auth::guard('supplier')->user();


            return view('dashboard.supplier', compact('items_supplier', 'lowStockCount', 'totalSuppliedItems' , 'data'));         }


        return redirect('/')->with('error', 'Unauthorized access');
    }
}
