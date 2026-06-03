<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use LDAP\Result;

class OrderController extends Controller
{
    public function order(){
        $orders = Order::with('orderItems')->get();
        // return $orders;
       return view('admin.order.oder',compact('orders'));
    }
}
