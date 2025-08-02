<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Models\Barcode;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function bar_code(){
        $item = Item::all();
        // $barcode = Barcode::all();
        $barcode = Barcode::with('item')->get();
        return view('pages.manage.item.bar-code', compact('item', 'barcode'));
    }

    public function create_barcode(Request $request){

         $request->validate([
            'item_id' => 'required|exists:items,item_id',
            'price' => [
                'required',
                'numeric',
                'regex:/^\d{1,8}(\.\d{1,2})?$/'
            ],
            'description' => 'nullable|string',

        ]);

        // $items = Item::where('item_id', $request->item_id)->get();
        $item = Item::where('item_id', $request->item_id)->firstOrFail();


        // $number = uniqid(mt_rand(1111111111, 9999999999));
        // $number = uniqid(); // or Str::uuid() if you're using UUID

        $number = time() . mt_rand(100, 999); // e.g. 1718190213103


        $barcode = new Barcode();

        $barcode->item_id = $item->item_id;
        // $barcode->brand = $item->brand;

        $barcode->price = $request->price;
        $barcode->description = $request->description;
        $barcode->code = $number;

        $barcode->save();

        if($barcode){
            return redirect()->route('sa.bar.code')->with('success', 'Barcode created successfully');
        }else{
            return redirect()->back()->with('fail', 'Something went wrong');
        }


    }
}
