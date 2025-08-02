<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Models\Barcode;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WebController extends Controller
{
    public function help()
    {
        return view('pages.manage.help.help');
    }

    public function pos()
    {
        $users = User::all();
        $customers = Customer::all();
        $items = Item::with('barcodes')->get();
        $barcodes = Barcode::all();
        return view('pages.manage.selling.pos', compact('users', 'customers', 'items', 'barcodes'));
    }

    public function pos_history()
    {
        $orders = Order::with(['customer', 'items.item', 'payments'])->orderBy('order_date', 'desc')->get();
        //return view('pages.manage.selling.pos-history', compact('orders'));
        return view('pages.manage.selling.billing-history', compact('orders'));
    }

    public function view_item()
    {
        $items = Item::all();
        return view('pages.manage.item.view-all', compact('items'));
    }

    public function less_quentity()
    {
        $items = Item::whereColumn('quantity', '<', 'minimum_quantity')->get();
        return view('pages.manage.item.less-quentity', compact('items'));
    }

    public function add_customer_page()
    {
        return view('pages.manage.customer.add');
    }

    public function add_customer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:50|unique:customers,email',
            'mobile' => 'required|numeric|unique:customers,mobile_number|digits_between:7,15',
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
        $request->image->move(public_path('images/customer'), $image_name);

        $customer = new Customer();
        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->mobile_number = $request->mobile;
        $customer->password = bcrypt($request->password);
        $customer->created_by = Auth::id();
        $customer->gender = $request->gender;
        $customer->image = $image_name;
        $customer->save();

        $customer_address = new CustomerAddress();
        $customer_address->customer_id = $customer->customer_id;
        $customer_address->address_line_1 = $request->address_line_1;
        $customer_address->address_line_2 = $request->address_line_2;
        $customer_address->address_line_3 = $request->address_line_3;
        $customer_address->city = $request->city;
        $customer_address->postal_code = $request->postal_code;
        $customer_address->save();

        if (!$customer || !$customer_address) {
            return redirect()->back()->with('fail', 'Something went wrong');
        }

        return redirect()->route('view.customer')->with('success', 'Customer Added Successfully');
    }

    public function view_customer()
    {
        $customer = Customer::with('address')->get();
        return view('pages.manage.customer.view-all', compact('customer'));
    }

    public function update_customer($customer_id)
    {
        $customer = Customer::with('address')->findOrFail($customer_id);
        return view('pages.manage.customer.update', compact('customer'));
    }

    public function update_customer_details(Request $request, $customer_id)
    {
        $customer = Customer::with('address')->findOrFail($customer_id);

        $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:50|unique:customers,email,' . $customer->customer_id . ',customer_id',
            'mobile' => 'required|numeric|digits_between:7,15|unique:customers,mobile_number,' . $customer->customer_id . ',customer_id',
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
            $request->image->move(public_path('images/customer'), $image_name);
            $customer->image = $image_name;
        }

        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->mobile_number = $request->mobile;
        if ($request->password) {
            $customer->password = bcrypt($request->password);
        }
        $customer->update_by = Auth::id();
        $customer->gender = $request->gender;
        $customer->save();

        $customer_address = $customer->address ?? new CustomerAddress();
        $customer_address->customer_id = $customer->customer_id;
        $customer_address->address_line_1 = $request->address_line_1;
        $customer_address->address_line_2 = $request->address_line_2;
        $customer_address->address_line_3 = $request->address_line_3;
        $customer_address->city = $request->city;
        $customer_address->postal_code = $request->postal_code;
        $customer_address->save();

        return redirect()->route('view.customer')->with('success', 'Customer Updated Successfully');
    }

    public function lookupCustomer(Request $request)
    {
        $request->validate(['mobile' => 'required|numeric|digits_between:7,15']);
        $customer = Customer::where('mobile_number', $request->mobile)->first();
        if ($customer) {
            return response()->json(['success' => true, 'customer' => [
                'customer_id' => $customer->customer_id,
                'name' => $customer->name,
                'point' => $customer->point
            ]]);
        }
        return response()->json(['success' => false, 'message' => 'Customer not found']);
    }

    public function lookupBarcode(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $barcode = Barcode::with('item')->where('code', $request->code)->first();
        if ($barcode && $barcode->item) {
            return response()->json(['success' => true, 'item' => [
                'item_id' => $barcode->item->item_id,
                'name' => $barcode->item->name,
                'sales_price' => $barcode->item->sales_price,
                'discount' => $barcode->item->discount,
                'quantity' => $barcode->item->quantity
            ]]);
        }
        return response()->json(['success' => false, 'message' => 'Barcode not found']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,customer_id',
            'product_id.*' => 'required|exists:items,item_id',
            'quantity.*' => 'required|integer|min:1',
            'price.*' => 'required|numeric|min:0',
            'discount.*' => 'nullable|numeric|min:0|max:100',
            'total_amount.*' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,mixed',
            'payment_method_2' => 'nullable|in:cash,card',
            'paid_amount' => 'required|numeric|min:0',
            'paid_amount_2' => 'nullable|numeric|min:0',
        ], [
            'payment_method_2.different' => 'Second payment method must be different from the first.',
        ]);

        // Custom validation for mixed payment
        if ($request->payment_method === 'mixed' && $request->filled('payment_method_2') && $request->payment_method === $request->payment_method_2) {
            return response()->json(['success' => false, 'message' => 'Second payment method must be different from the first.'], 422);
        }

        // $total = array_sum($request->total_amount);#######
        // $paid = $request->paid_amount + ($request->paid_amount_2 ?? 0);
        // if ($paid < $total) {
        //     return response()->json(['success' => false, 'message' => 'Insufficient payment amount']);
        // }

        // $order = new Order();
        // $order->customer_id = $request->customer_id ?: null;
        // $order->user_id = Auth::id();
        // $order->order_date = now();
        // $order->total_amount = $total;
        // $order->save();#########

        // foreach ($request->product_id as $index => $item_id) {
        //     $item = Item::findOrFail($item_id);
        //     if ($item->quantity < $request->quantity[$index]) {
        //         return response()->json(['success' => false, 'message' => "Insufficient stock for item: {$item->name}"], 422);
        //     }
        //     $orderItem = new OrderItem();
        //     $orderItem->order_id = $order->order_id;
        //     $orderItem->item_id = $item_id;
        //     $orderItem->quantity = $request->quantity[$index];
        //     $orderItem->unit_price = $request->price[$index];
        //     $orderItem->total_price = $request->total_amount[$index];
        //     $orderItem->discount = $request->discount[$index] ?? 0;
        //     $orderItem->save();

        //     $item->quantity -= $request->quantity[$index];
        //     $item->save();
        // }

        // $payment = new Payment(); #######
        // $payment->order_id = $order->order_id;
        // $payment->amount_paid = $request->paid_amount;
        // $payment->amount_paid_2 = $request->paid_amount_2 ?? 0;
        // $payment->payment_method_1 = $request->payment_method;
        // $payment->payment_method_2 = $request->payment_method === 'mixed' && $request->filled('payment_method_2') ? $request->payment_method_2 : null;
        // $payment->remaining_amount = $paid - $total;
        // $payment->payment_date = now();
        // $payment->user_id = Auth::id();
        // $payment->save();

        // if ($request->customer_id) {
        //     $customer = Customer::findOrFail($request->customer_id);
        //     $newPoints = floor($order->total_amount / 500);
        //     $currentPoints = (int) $customer->point;
        //     $customer->point = (int) ($currentPoints + $newPoints);
        //     $customer->save();
        // }

        // return redirect()->route('pos')->with('success', 'Order placed successfully');######

        DB::beginTransaction();
        try {
            $total = array_sum($request->total_amount);
            $paid = $request->paid_amount + ($request->paid_amount_2 ?? 0);
            if ($paid < $total) {
                return response()->json(['success' => false, 'message' => 'Insufficient payment amount']);
            }

            $order = new Order();
            $order->customer_id = $request->customer_id ?: null;
            $order->user_id = Auth::id();
            $order->order_date = now();
            $order->total_amount = $total;
            $order->save();

            // foreach ($request->product_id as $index => $item_id) {
            //     $item = Item::findOrFail($item_id);
            //     if ($item->quantity < $request->quantity[$index]) {
            //         throw new \Exception("Insufficient stock for item: {$item->name}");
            //     }
            //     $orderItem = new OrderItem();
            //     $orderItem->order_id = $order->order_id;
            //     $orderItem->item_id = $item_id;
            //     $orderItem->quantity = $request->quantity[$index];
            //     $orderItem->unit_price = $request->price[$index];
            //     $orderItem->total_price = $request->total_amount[$index];
            //     $orderItem->discount = $request->discount[$index] ?? 0;
            //     $orderItem->save();

            //     $item->quantity -= $request->quantity[$index];
            //     $item->save();
            // }

            $payment = new Payment();
            $payment->order_id = $order->order_id;
            $payment->amount_paid = $request->paid_amount;
            $payment->amount_paid_2 = $request->paid_amount_2 ?? 0;
            $payment->payment_method_1 = $request->payment_method;
            $payment->payment_method_2 = $request->payment_method === 'mixed' && $request->filled('payment_method_2') ? $request->payment_method_2 : null;
            $payment->remaining_amount = $paid - $total;
            $payment->payment_date = now();
            $payment->user_id = Auth::id();
            $payment->save();

            if ($request->customer_id) {
                $customer = Customer::findOrFail($request->customer_id);
                $newPoints = floor($order->total_amount / 500);
                $currentPoints = (int) $customer->point;
                $customer->point = (int) ($currentPoints + $newPoints);
                $customer->save();
            }

            DB::commit();
           // return response()->json(['success' => true, 'order_id' => $order->order_id]);
            // return response()->json(['success' => true, 'message' => 'Order placed successfully', 'order_id' => $order->order_id]);
             return redirect()->route('pos')->with('success', 'Order placed successfully');
        } catch (\Exception $e) {
            // DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            //return redirect()->route('pages.manage.selling.pos')->with('success', 'Order placed successfully');
        }
    }

    public function showReceipt($order_id)
    {
        $order = Order::with(['customer', 'items.item', 'payments'])->findOrFail($order_id);
        return view('pages.manage.selling.receipt', compact('order'));
    }

    
}
