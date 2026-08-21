<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;
use Illuminate\Support\Carbon;

class CouponController extends Controller
{
    
    public function getCoupons()
    {
        $today = Carbon::today();

        $coupons = Coupon::where('status', true)
            ->where(function ($query) use ($today) {
                $query->whereNull('expiry_date')
                      ->orWhere('expiry_date', '>=', $today);
            })
            ->get();

        return response()->json($coupons);
    }

    // 👉 Apply coupon
    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
            'subtotal' => 'required|numeric',
            'email' => 'required|email',
        ]);

        $coupon = Coupon::where('code', $request->coupon_code)
            ->where('status', true)
            ->where(function ($query) {
                $query->whereNull('expiry_date')
                      ->orWhere('expiry_date', '>=', now());
            })
            ->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired coupon code.',
                'csrfHash' => csrf_token(),
            ]);
        }

        if ($request->subtotal < $coupon->min_order_value) {
            return response()->json([
                'success' => false,
                'message' => 'Minimum order value is ₹' . $coupon->min_order_value,
                'csrfHash' => csrf_token(),
            ]);
        }

        $discountAmount = $coupon->type === 'percentage'
            ? round(($coupon->discount_value / 100) * $request->subtotal, 2)
            : min($coupon->discount_value, $request->subtotal); // in case fixed is more than subtotal

        return response()->json([
            'success' => true,
            'discount_amount' => $discountAmount,
            'csrfHash' => csrf_token(),
        ]);
    }
}

