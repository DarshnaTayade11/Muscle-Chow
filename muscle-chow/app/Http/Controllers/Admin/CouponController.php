<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
class CouponController extends Controller
{
    public function index()
{
    $coupons = Coupon::all();
    return view('admin.coupons.index', compact('coupons'));
}

public function create()
{
    return view('admin.coupons.form');
}

public function store(Request $request)
{
    $request->validate([
        'code' => 'required|unique:coupons,code',
        'type' => 'required',
        'discount_value' => 'required|numeric',
        'min_order_value' => 'required|numeric',
        'expiry_date' => 'required|date',
        'status' => 'required|boolean',
    ]);

    Coupon::create($request->all());
    return redirect()->route('coupons.index')->with('status', 'Coupon created successfully!');
}

public function edit(Coupon $coupon)
{
    return view('admin.coupons.form', compact('coupon'));
}

public function update(Request $request, Coupon $coupon)
{
    $request->validate([
        'code' => 'required|unique:coupons,code,' . $coupon->id,
        'type' => 'required',
        'discount_value' => 'required|numeric',
        'min_order_value' => 'required|numeric',
        'expiry_date' => 'required|date',
        'status' => 'required|boolean',
    ]);

    $coupon->update($request->all());
    return redirect()->route('coupons.index')->with('status', 'Coupon updated successfully!');
}

}
