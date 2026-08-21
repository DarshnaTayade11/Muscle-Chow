<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Customer;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = \App\Models\Order::with('customer')
        ->latest()
        ->get(); 

        return view('admin.orders.index', compact('orders'));
    }

    // public function show($id)
    // {
    //     // $order = \App\Models\Order::with(['customer', 'items'])->findOrFail($id);

    // $order = DB::table('order_items')
    // ->leftJoin('size_master', 'order_items.size', '=', 'size_master.id')
    // ->select('order_items.*', 'size_master.name as size_name')
    // ->where('order_items.order_id', $id) // ✅ dynamic order id
    // ->get();



    //     // dd($order);exit();
    //     return view('admin.orders.show', compact('order'));
    // }
    // public function show($id)
    // {
    //     $order = \App\Models\Order::with('customer')->findOrFail($id);

    //     $items = DB::table('order_items')
    //         ->leftJoin('size_master', 'order_items.size', '=', 'size_master.id')
    //         ->select('order_items.*', 'size_master.name as size_name')
    //         ->where('order_items.order_id', $id)
    //         ->get();

    //     return view('admin.orders.show', compact('order', 'items'));
    // }
public function show($id)
{
    $order = \App\Models\Order::with('customer')->findOrFail($id);

    $items = \DB::table('order_items')
        ->leftJoin('size_master', 'order_items.size', '=', 'size_master.id')
        ->leftJoin('products', 'order_items.sku', '=', 'products.sku')
        ->select(
            'order_items.*',
            'size_master.name as size_name',
            'products.name as product_name',
            'products.image1 as product_image'
        )
        ->where('order_items.order_id', $id)
        ->get();

    return view('admin.orders.show', compact('order', 'items'));
}




    public function customers(){
        $customers = Customer::all(); 
    return view('admin.customer', compact('customers'));
    }
   public function payments()
{
    $orders = \App\Models\Order::with('customer')
        ->where('status', 'confirmed')
        ->get();

     // Calculate total sum of all confirmed payments
    $totalPayments = $orders->sum('total');

    return view('admin.orders.payments', compact('orders', 'totalPayments'));
}
public function showfront($order_number)
{
    $order = Order::with(['items.product', 'customer'])->where('order_number', $order_number)->firstOrFail();


    return view('order-details', compact('order'));
}



}
