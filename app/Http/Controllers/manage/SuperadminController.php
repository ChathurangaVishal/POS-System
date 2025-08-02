<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\User;
//use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;

#t04 - This is SuperAdmin Controller
class SuperadminController extends Controller
{

    // #t04 - admin manage ---------
    // public function add_admin(){
    //     //return "HI";
    //     return view('pages.manage.admin.add');
    // }

    // public function view_admin(){
    //     //return "HI";
    //     return view('pages.manage.admin.view-all');
    // }

    // public function update_admin(){
    //     //return "HI";
    //     return view('pages.manage.admin.update');
    // }

    #t04 - cashier manage------------
    public function add_cashier()
    {
        return view('pages.manage.cashier.add');
    }

    public function insert_cashier(Request $request)
    {

        // $request->validate([
        //     'name' => 'required|max:120',
        //     'email' => 'required|email',
        //     'mobile' => 'required|numeric',
        //     'password' => 'required',
        //     'gender' => 'required',
        //     'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        //     'address_line_1' => 'required',
        //     'address_line_2' => 'nullable',
        //     'address_line_3' => 'nullable',
        //     'city' => 'required',
        //     'postal_code' => 'required',

        // ]);

        $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:50|unique:users,email',
            'mobile' => 'required|numeric|unique:users,mobile_number|digits_between:7,15',
            'password' => 'required|string|min:6|max:50',
            'gender' => 'required|in:Male,Female,Other',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'address_line_1' => 'required|string|max:50',
            'address_line_2' => 'nullable|string|max:50',
            'address_line_3' => 'nullable|string|max:50',
            'city' => 'required|string|max:50',
            'postal_code' => 'required|string|max:20',
        ]);


        $image_name = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images/cashier'), $image_name);

        $cashier = new User();

        $cashier->name = $request->name;
        $cashier->email = $request->email;
        $cashier->mobile_number = $request->mobile;
        $cashier->password = bcrypt($request->password);
        $cashier->is_role = '1';
        $cashier->created_by = Auth::id();
        $cashier->gender = $request->gender;
        $cashier->image = $image_name;
        $cashier->address_line_1 = $request->address_line_1;
        $cashier->address_line_2 = $request->address_line_2;
        $cashier->address_line_3 = $request->address_line_3;
        $cashier->city = $request->city;
        $cashier->postal_code = $request->postal_code;
        $cashier->save();


        if (!$cashier) {
            return redirect()->back()->with('fail', 'Something went wrong');
        }

        return redirect()->route('sa.view.cashier')->with('success', 'Cashier Added Successfully');
    }

    public function view_cashier()
    {
        $cashier = User::where('is_role', 1)->get();
        return view('pages.manage.cashier.view-all', compact('cashier'));
    }

    public function update_cashier($cashierId)
    {
        $cashier = User::findOrFail($cashierId);
        return view('pages.manage.cashier.update', compact('cashier'));
    }

    public function update_cashier_details(Request $request, $cashierId)
    {
        $cashier = User::findOrFail($cashierId);

        $request->validate([
            'name' => 'nullable|string|max:120',
            'email' => 'nullable|email|max:50|unique:users,email,' . $cashierId . ',user_id',
            'mobile' => 'nullable|numeric|digits_between:7,15|unique:users,mobile_number,' . $cashierId . ',user_id',
            'password' => 'nullable|string|min:6|max:50',
            'gender' => 'required|in:Male,Female,Other',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'address_line_1' => 'nullable|string|max:50',
            'address_line_2' => 'nullable|string|max:50',
            'address_line_3' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:50',
            'postal_code' => 'nullable|string|max:20',
        ]);

        try {
            // Validate inputs (optional)
            // $request->validate([...]);

            $cashier = User::findOrFail($cashierId);
            $cashier->name = $request->name;
            $cashier->email = $request->email;
            $cashier->mobile_number = $request->mobile;
            $cashier->address_line_1 = $request->address_line_1;
            $cashier->postal_code = $request->postal_code;
            $cashier->city = $request->city;
            $cashier->save();

            return redirect()->route('sa.view.cashier')->with('success', 'Cashier updated successfully!');
        } catch (QueryException $e) {
            Log::error($e); // Optional: Log for debugging

            return back()->withInput()->with('fail', 'Update failed: ' . $e->getMessage());
        }


        if ($request->hasFile('image')) {
            $image_name = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/cashier'), $image_name);
            $cashier->image = $image_name;
        }

        $cashier->name = $request->name;
        $cashier->email = $request->email;
        $cashier->mobile_number = $request->mobile;

        if ($request->filled('password')) {
            $cashier->password = bcrypt($request->password);
        }

        $cashier->gender = $request->gender;
        $cashier->address_line_1 = $request->address_line_1;
        $cashier->address_line_2 = $request->address_line_2;
        $cashier->address_line_3 = $request->address_line_3;
        $cashier->city = $request->city;
        $cashier->postal_code = $request->postal_code;
        $cashier->update_by = Auth::id();
        $cashier->save();

        return redirect()->route('sa.view.cashier')->with('success', 'Cashier details updated successfully.');

        if (!$cashier) {
            return redirect()->back()->with('fail', 'Something went wrong');
        }
    }

    public function remove_cashier($cashierId)
    {
        $cashier = User::FindOrFail($cashierId);
        $cashier->delete();

        return redirect()->route('sa.view.cashier')->with('success', 'Cashier deleted successfully');
    }


    #t04 - customer manage-------------

    #add customer->web

    #view customer->web

    #update customer->web

    # t07 - customer delete
    public function remove_customer($customerId)
    {
        $customer = Customer::with('address')->findOrFail($customerId);

        // Optional: delete related address if it exists
        if ($customer->address) {
            $customer->address->delete();
        }

        $customer->delete();

        return redirect()->route('view.customer')->with('success', 'Customer Deleted Successfully');
    }


    #t04 - supplier manage-------------

    public function add_supplier()
    {
        return view('pages.manage.supplier.add');
    }

    public function insert_supplier(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:120',
            'company' => 'required|string|max:120',
            'email' => 'required|email|max:50|unique:users,email',
            'mobile' => 'required|numeric|unique:users,mobile_number|digits_between:7,15',
            'password' => 'required|string|min:6|max:50',
            'gender' => 'required|in:Male,Female,Other',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'address_line_1' => 'required|string|max:50',
            'address_line_2' => 'nullable|string|max:50',
            'address_line_3' => 'nullable|string|max:50',
            'city' => 'required|string|max:50',
            'postal_code' => 'required|string|max:20',
        ]);


        $image_name = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images/supplier'), $image_name);

        $supplier = new Supplier();

        $supplier->name = $request->name;
        $supplier->company = $request->company;
        $supplier->email = $request->email;
        $supplier->mobile_number = $request->mobile;
        $supplier->password = bcrypt($request->password);
        $supplier->created_by = Auth::id();
        $supplier->gender = $request->gender;
        $supplier->image = $image_name;
        $supplier->address_line_1 = $request->address_line_1;
        $supplier->address_line_2 = $request->address_line_2;
        $supplier->address_line_3 = $request->address_line_3;
        $supplier->city = $request->city;
        $supplier->postal_code = $request->postal_code;
        $supplier->save();


        if (!$supplier) {
            return redirect()->back()->with('fail', 'Something went wrong');
        }

        return redirect()->route('sa.view.supplier')->with('success', 'Supplier Added Successfully');
    }

    //use Illuminate\Support\Facades\Log;

    public function lookupSupplier(Request $request)
    {
        $request->validate(['company' => 'required|string']);
        Log::info('Supplier Lookup:', ['company' => $request->company]);
        $supplier = Supplier::where('company', $request->company)->first();
        if ($supplier) {
            return response()->json([
                'success' => true,
                'supplier' => [
                    'supplier_id' => $supplier->supplier_id,
                    'name' => $supplier->name,
                    'mobile_number' => $supplier->mobile_number
                ]
            ]);
        }
        Log::warning('Supplier Not Found:', ['company' => $request->company]);
        return response()->json(['success' => false, 'message' => 'Supplier not found']);
    }

    public function view_supplier()
    {
        $supplier = Supplier::all();
        return view('pages.manage.supplier.view-all', compact('supplier'));
    }

    public function update_supplier($supplierId)
    {
        $supplier = Supplier::findOrFail($supplierId);
        return view('pages.manage.supplier.update', compact('supplier'));
    }

    public function update_supplier_details(Request $request, $supplierId)
    {

        $supplier = Supplier::findOrFail($supplierId);

        $request->validate([
            'name' => 'required|string|max:120',
            'company' => 'required|string|max:120',
            'email' => 'required|email|max:50|unique:suppliers,email,' . $supplier->supplier_id . ',supplier_id',
            'mobile' => 'required|numeric|digits_between:7,15|unique:suppliers,mobile_number,' . $supplier->supplier_id . ',supplier_id',
            'password' => 'nullable|string|min:6|max:50',
            'gender' => 'required|in:Male,Female,Other',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'address_line_1' => 'required|string|max:50',
            'address_line_2' => 'nullable|string|max:50',
            'address_line_3' => 'nullable|string|max:50',
            'city' => 'required|string|max:50',
            'postal_code' => 'required|string|max:20',
        ]);


        if ($request->hasFile('image')) {
            $image_name = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/supplier'), $image_name);
            $supplier->image = $image_name;
        }


        $supplier->name = $request->name;
        $supplier->company = $request->company;
        $supplier->email = $request->email;
        $supplier->mobile_number = $request->mobile;

        if ($request->password) {
            $supplier->password = bcrypt($request->password);
        }


        $supplier->update_by = Auth::id();
        $supplier->gender = $request->gender;
        $supplier->address_line_1 = $request->address_line_1;
        $supplier->address_line_2 = $request->address_line_2;
        $supplier->address_line_3 = $request->address_line_3;
        $supplier->city = $request->city;
        $supplier->postal_code = $request->postal_code;
        $supplier->save();


        if (!$supplier) {
            return redirect()->back()->with('fail', 'Something went wrong');
        }

        return redirect()->route('sa.view.supplier')->with('success', 'Supplier Updated Successfully');
    }

    public function remove_supplier($supplierId)
    {
        $supplier = Supplier::findOrFail($supplierId);
        $supplier->delete();
        return redirect()->route('sa.view.supplier')->with('success', 'Supplier Deleted Successfully');
    }

    #t04 - item manage-------------
    public function add_item()
    {
        $suppliers = Supplier::all();
        $categories = Category::all();
        return view('pages.manage.item.add', compact('suppliers', 'categories'));
    }

    public function insert_item(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image',
            'description' => 'nullable|string',
            'minimum_quantity' => 'nullable|integer|min:0',
            'quantity' => 'required|integer|min:0',
            'brand' => 'required|string|max:255',
            'sales_price' => [
                'required',
                'numeric',
                'regex:/^\d{1,8}(\.\d{1,2})?$/'
            ],
            'buy_price' => [
                'required',
                'numeric',
                'regex:/^\d{1,8}(\.\d{1,2})?$/'
            ],
            'discount' => 'nullable|numeric|min:0|max:100',
            'status' => 'required|integer|in:0,1',
            'supplier_id' => 'required|exists:suppliers,supplier_id',
            'category_id' => 'required|exists:categories,category_id',
        ]);

        $image_name = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images/item'), $image_name);

        $item = new Item();
        $item->name = $request->name;
        $item->image = $image_name;
        $item->stock_no = time();
        $item->description = $request->description;
        $item->minimum_quantity = $request->minimum_quantity ?? 50; // Default to 50 if not provided
        $item->quantity = $request->quantity;
        $item->brand = $request->brand;
        $item->sales_price = $request->sales_price;
        $item->buy_price = $request->buy_price;
        $item->discount = $request->discount ?? 0;
        $item->status = $request->status;
        $item->created_by = Auth::id();
        $item->supplier_id = $request->supplier_id;
        $item->category_id = $request->category_id;
        $item->save();

        if ($item) {
            return redirect()->route('view.item')->with('success', 'Item Added Successfully');
        } else {
            return redirect()->back()->with('fail', 'Something went wrong');
        }
    }

    #view item

    public function view_item()
    {
        $items = Item::all();
        return view('pages.manage.item.view-all', compact('items'));
    }

    # update item
    public function update_item($itemId)
    {
        $item = Item::findOrFail($itemId);
        $suppliers = Supplier::all();
        $categories = Category::all();
        return view('pages.manage.item.update', compact('item', 'suppliers', 'categories'));
    }

    public function update_item_details(Request $request, $itemId)
    {
        $item = Item::findOrFail($itemId);

        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer',
            'sales_price' => 'required|numeric',
            'buy_price' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'status' => 'required|in:0,1',
            'brand' => 'required|string',
            'description' => 'nullable|string',
            'minimum_quantity' => 'nullable|integer|min:0',
            'category_id' => 'required|exists:categories,category_id',
            'supplier_id' => 'required|exists:suppliers,supplier_id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // If image is uploaded, replace it
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/item'), $imageName);
            $item->image = $imageName;
        }

        // Update other fields
        // $item->update($request->only([
        //     'name', 'stock_no', 'quantity', 'sales_price', 'buy_price', 'discount',
        //     'status', 'brand', 'description', 'category_id', 'supplier_id'
        // ]));

        $item->name = $request->name;
        $item->quantity = $request->quantity;
        $item->sales_price = $request->sales_price;
        $item->buy_price = $request->buy_price;
        $item->discount = $request->discount;
        $item->status = $request->status;
        $item->brand = $request->brand;
        $item->minimum_quantity = $request->minimum_quantity ?? 50; // Default to 50 if not provided
        $item->update_by = Auth::id();
        $item->description = $request->description;
        $item->category_id = $request->category_id;
        $item->supplier_id = $request->supplier_id;
        $item->save();

        return redirect()->route('view.item')->with('success', 'Item updated successfully.');

        if (!$item) {
            return redirect()->back()->with('fail', 'Something went wrong');
        }
    }

    public function delete_item($itemId)
    {
        $item = Item::findOrFail($itemId);
        $item->delete();
        return redirect()->route('view.item')->with('success', 'Item Deleted Successfully');
    }

    #less quantity



    #t04 - ordering process-------------
    public function prepare_order()
    {
        //return "HI";
        return view('pages.manage.ordering.prepare-order');
    }

    public function order_history()
    {
        //return "HI";
        return view('pages.manage.ordering.order-history-admin');
    }

    public function update_order()
    {
        return view('pages.manage.ordering.update-order-admin');
    }

    #t04 - selling-------------

    #t04 - help-------------

}
