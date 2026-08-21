<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
'cart_token',
        'totalamount',
        'status',

        'response',

        // Billing details
        'billing_first_name',
        'billing_last_name',
        'billing_email',
        'billing_phone',
        'billing_country',
        'billing_region',
        'billing_city',
        'billing_address_line1',
        'billing_address_line2',
        'billing_postal_code',

        // Shipping details
        'shipping_first_name',
        'shipping_last_name',
        'shipping_phone',
        'shipping_country',
        'shipping_city',
        'shipping_address_line1',
        'shipping_address_line2',
        'shipping_postal_code',

        // Coupon & discount
        'coupon_code',
        'discount_amount',
        'subtotal',
        'cart_snapshot',
        'buy_now'
    ];
}
