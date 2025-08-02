<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Models\Item;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    #t04 - supplier item manage-------------
    public function item_add()
    {
        return view('pages.manage.supplier.item-add');
    }

    public function item_view()
    {
        $supplier = Auth::guard('supplier')->user();

        $items = Item::where('supplier_id', $supplier->supplier_id)->get();

        return view('pages.manage.supplier.item-view', compact('items'));
    }

    public function item_update()
    {
        return view('pages.manage.supplier.item-update');
    }

    public function less_quentity()
    {
        if (Auth::guard('supplier')->check()) {
            $supplier = Auth::guard('supplier')->user();

            $items = Item::where('supplier_id', $supplier->supplier_id)
                ->whereColumn('quantity', '<', 'minimum_quantity')
                ->orderBy('updated_at', 'desc')
                ->get();

            return view('pages.manage.supplier.less-quentity', compact('items'));
        }

        abort(403, 'Unauthorized access');
    }

    #t04 - order process ---------
    public function manage_order()
    {
        return view('pages.manage.ordering.prepare-order');
    }

    public function order_history()
    {
        return view('pages.manage.ordering.order-history-supplier');
    }


    #t04 - help-------------
    public function help()
    {
        //return "HI";
        return view('pages.manage.help.help');
    }
}
