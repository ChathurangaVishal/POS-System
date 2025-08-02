<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


use App\Models\User;
//use Auth;
//use Hash;

class AuthController extends Controller
{
    #t02 - This is login page route function
    public function login(){
        return view('auth.login');
    }

    public function landing(){
        return view('pages.landing.landing_page');
    }

    #t03 - This is login data verify function(with database)
    public function login_post(Request $request){

        $credentials = $request->only('email', 'password');

        #t06 - check user table
        if(Auth::guard('web')->attempt($credentials)){
            $user = Auth::guard('web')->user();

            if($user->is_role == '0')
            {
                return redirect('superadmin/dashboard')->with('success', 'Loggin Sussessfully');
            }
            elseif($user->is_role == '1')
            {
               return redirect('cashier/dashboard')->with('success', 'Loggin Sussessfully');
            }

             return redirect()->back()->with('error', 'Unauthorized role');

        }

        #t06 - check customers table
         $customer = Customer::where('email', $request->email)->first();
        if ($customer && Hash::check($request->password, $customer->password)) {
             Auth::guard('customer')->login($customer);
             return redirect()->intended('customer/dashboard')->with('success', 'Loggin Sussessfully');
         }

        #t06 - Check in suppliers table
        $supplier = Supplier::where('email', $request->email)->first();
        if ($supplier && Hash::check($request->password, $supplier->password)) {
            Auth::guard('supplier')->login($supplier);
            return redirect()->intended('supplier/dashboard')->with('success', ' Loggin Sussessfully');
        }

    return redirect()->back()->with('error', 'Invalid credentials');
    //return redirect()->back()->with('error', 'Account not found in any user type');
    }

    public function logout(Request $request){

        foreach (['web', 'customer', 'supplier'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                break;
            }
        }

        // Auth::guard('web')->logout();
        // Auth::guard('customer')->logout();
        // Auth::guard('supplier')->logout();

        return redirect('/');

    }

}
