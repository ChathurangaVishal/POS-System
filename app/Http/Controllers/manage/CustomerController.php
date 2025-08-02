<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerController extends Controller
{

    #t04 - wallet-------------
    public function wallet(){
        //return "HI";
        return view('pages.manage.customer.wallet');
    }

    public function deposit(){
        return view('pages.manage.customer.deposit-fund');
    }

    public function bill_payment(){
        return view('pages.manage.customer.bill-payment');
    }

    public function history(){
        return view('pages.manage.customer.history');
    }

    #t04 - help-------------
    public function help(){
        //return "HI";
        return view('pages.manage.help.help');
    }
}
