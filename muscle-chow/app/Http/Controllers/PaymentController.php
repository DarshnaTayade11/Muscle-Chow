<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PhonePeService;
use App\Models\PaymentAttempt;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use App\Models\Coupon;
use App\Models\Customer;
use Illuminate\Support\Str;
 use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Services\DeliveryService;
use App\Models\Product;
use App\Models\Sizes;
use App\Models\ProductSizeVariant;
use Illuminate\Support\Facades\Mail;
class PaymentController extends Controller
{

//     public function checkout(Request $request, PhonePeService $phonePeService)
//     {
//         $amount = 100; // Normally get this from cart
//         $orderId = 'cust-' . uniqid('ORD');
//         $user_id = Auth::guard('customer')->id() ?? null;
        
//         if ($request->input('buy_now') == 1) {
//             $sku     = $request->input('sku');
//             $size_id = $request->input('size_id');
//             $qty = (int) $request->input('qty', 1);
        
            
//             $product = Product::where('sku', $sku)->firstOrFail();

//                 // ✅ Then fetch variant by product_id + size_id
//                 $variant = ProductSizeVariant::where('product_id', $product->id)
//                     ->where('size_id', $size_id)
//                     ->firstOrFail();
        
//             $cartItemsData = [[
//                 'sku'      => $sku,
//                 'size'     => $size_id,   // keep consistent
//                 'price'    => $variant->price,        
//                 'quantity' => $qty,
//                 'subtotal' => $qty * $variant->price,
//             ]];
        
//             $cart_token = "buy-" . uniqid();
//         }else {
//         $cart_token = $request->cookie('cart_token') ?? null;
//         // Calculate subtotal
//         $cartItems = Cart::where(function ($q) use ($user_id, $cart_token) {
//             if ($user_id) $q->where('user_id', $user_id);
//             else $q->where('cart_token', $cart_token);
//         })->get();

//         $cartItemsData = $cartItems->map(function ($item) {
//             return [
//                 'sku' => $item->sku,
//                 'size' => $item->size,
//                 'price'      => $item->price,
//                 'quantity'   => $item->quantity,
//                 'subtotal'   => $item->price * $item->quantity,
//             ];
//         })->toArray();
// }
//         // $subtotal = $cartItems->sum(fn($item) => $item->price * $item->quantity);
//     //   dd($cartItemsData);exit();
//         // Coupon handling
//         $couponCode = $request->input('couponcode');

//         $subtotal       = (float) str_replace(',', '', $request->input('subtotal'));
//         $discountAmount = (float) str_replace(',', '', $request->input('discountamt'));
//         $totalAmount    = (float) str_replace(',', '', $request->input('totalamount'));






//         // Create payment attempt with billing & shipping info
//         $attempt = PaymentAttempt::create([
//             'user_id'  => auth('customer')->check() ? auth('customer')->id() : null,
//             'cart_token' => $cart_token,
//             'order_id' => $orderId,
//             'totalamount'   => $totalAmount,
//             'status'   => 'initiated',

//             // Billing
//             'billing_first_name'    => $request->input('bname'),
//             'billing_last_name'     => $request->input('blastname'),
//             'billing_email'         => $request->input('bemail'),
//             'billing_phone'         => $request->input('billing_phone'),
//             'billing_country'       => $request->input('billing_country'),
//             'billing_region'        => $request->input('billing_region'),
//             'billing_city'          => $request->input('billing_city'),
//             'billing_address_line1' => $request->input('billing_address_line1'),
//             'billing_address_line2' => $request->input('billing_address_line2'),
//             'billing_postal_code'   => $request->input('billing_postal_code'),
//             'coupon_code'           => $couponCode,

//             // Shipping
//             'shipping_first_name'    => $request->input('sname'),
//             'shipping_last_name'     => $request->input('slastname'),
//             'shipping_phone'         => $request->input('shipping_phone'),
//             'shipping_country'       => $request->input('shipping_country'),
//             'shipping_region'        => $request->input('shipping_region'),
//             'shipping_city'          => $request->input('shipping_city'),
//             'shipping_address_line1' => $request->input('shipping_address_line1'),
//             'shipping_address_line2' => $request->input('shipping_address_line2'),
//             'shipping_postal_code'   => $request->input('shipping_postal_code'),

//             'subtotal'          => $subtotal,
//             'discount_amount'   => $discountAmount,
//             'cart_snapshot'   => json_encode($cartItemsData),
//              'buy_now'       => $request->input('buy_now') == 1 ? 1 : 0,


//         ]);
//         // exit();
//         $paymentResponse = $phonePeService->initiatePayment($orderId, $totalAmount);

//         if ($paymentResponse['success']) {
//             if ($request->ajax()) {
//                 return response()->json([
//                     'success' => true,
//                     'redirectUrl' => $paymentResponse['redirectUrl']
//                 ]);
//             }
//             return redirect()->away($paymentResponse['redirectUrl']);
//         }

//         if ($request->ajax()) {
//             return response()->json([
//                 'success' => false,
//                 'message' => $paymentResponse['message'] ?? 'Payment initiation failed'
//             ], 500);
//         }

//         return back()->with('error', $paymentResponse['message'] ?? 'Payment initiation failed');
//     }

public function checkout(Request $request, PhonePeService $phonePeService)
{
    $orderId = 'cust-' . uniqid('ORD');
    $user_id = Auth::guard('customer')->id() ?? null;
    $cartItemsData = [];
    $subtotal = 0;

    // ✅ BUY NOW FLOW
    if ($request->input('buy_now') == 1) {
        $sku     = $request->input('sku');
        $size_id = $request->input('size_id');
        $qty     = (int) $request->input('qty', 1);

        $product = Product::where('sku', $sku)->firstOrFail();

        $variant = ProductSizeVariant::where('product_id', $product->id)
            ->where('size_id', $size_id)
            ->firstOrFail();

        $effectivePrice = $variant->discount_price ?? $variant->price;

        $lineSubtotal = $effectivePrice * $qty;

        $cartItemsData[] = [
            'sku'      => $sku,
            'size'     => $size_id,
            'price'    => $effectivePrice,
            'quantity' => $qty,
            'subtotal' => $lineSubtotal,
        ];

        $subtotal = $lineSubtotal;
        $cart_token = "buy-" . uniqid();

    } else {
        // ✅ CART FLOW
        $cart_token = $request->cookie('cart_token') ?? null;

        $cartItems = Cart::where(function ($q) use ($user_id, $cart_token) {
            if ($user_id) {
                $q->where('user_id', $user_id);
            } else {
                $q->where('cart_token', $cart_token);
            }
        })->get();

        foreach ($cartItems as $item) {
            $lineSubtotal = $item->price * $item->quantity;
            $subtotal += $lineSubtotal;

            $cartItemsData[] = [
                'sku'      => $item->sku,
                'size'     => $item->size,
                'price'    => $item->price,
                'quantity' => $item->quantity,
                'subtotal' => $lineSubtotal,
            ];
        }
    }

    // ✅ Coupon Handling (works for BOTH flows)
    $couponCode     = $request->input('couponcode');
    $discountAmount = 0;
    if ($couponCode) {
        $discountAmount = $this->applyCoupon($couponCode, $subtotal);
    }

    $totalAmount = max($subtotal - $discountAmount, 0);

    // ✅ Store payment attempt
    $attempt = PaymentAttempt::create([
        'user_id'  => $user_id,
        'cart_token' => $cart_token,
        'order_id' => $orderId,
        'subtotal' => $subtotal,
        'discount_amount' => $discountAmount,
        'totalamount' => $totalAmount,
        'status'   => 'initiated',

        // Billing info
        'billing_first_name'    => $request->input('bname'),
        'billing_last_name'     => $request->input('blastname'),
        'billing_email'         => $request->input('bemail'),
        'billing_phone'         => $request->input('billing_phone'),
        'billing_country'       => $request->input('billing_country'),
        'billing_region'        => $request->input('billing_region'),
        'billing_city'          => $request->input('billing_city'),
        'billing_address_line1' => $request->input('billing_address_line1'),
        'billing_address_line2' => $request->input('billing_address_line2'),
        'billing_postal_code'   => $request->input('billing_postal_code'),
        'coupon_code'           => $couponCode,

        // Shipping info
        'shipping_first_name'    => $request->input('sname'),
        'shipping_last_name'     => $request->input('slastname'),
        'shipping_phone'         => $request->input('shipping_phone'),
        'shipping_country'       => $request->input('shipping_country'),
        'shipping_region'        => $request->input('shipping_region'),
        'shipping_city'          => $request->input('shipping_city'),
        'shipping_address_line1' => $request->input('shipping_address_line1'),
        'shipping_address_line2' => $request->input('shipping_address_line2'),
        'shipping_postal_code'   => $request->input('shipping_postal_code'),

        // Snapshot of cart/buy-now
        'cart_snapshot'   => json_encode($cartItemsData),
        'buy_now'         => $request->input('buy_now') == 1 ? 1 : 0,
    ]);

    // ✅ Initiate PhonePe Payment
    $paymentResponse = $phonePeService->initiatePayment($orderId, $totalAmount);

    if ($paymentResponse['success']) {
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'redirectUrl' => $paymentResponse['redirectUrl']
            ]);
        }
        return redirect()->away($paymentResponse['redirectUrl']);
    }

    if ($request->ajax()) {
        return response()->json([
            'success' => false,
            'message' => $paymentResponse['message'] ?? 'Payment initiation failed'
        ], 500);
    }

    return back()->with('error', $paymentResponse['message'] ?? 'Payment initiation failed');
}

private function applyCoupon(?string $code, float $subtotal): float
{
    if (!$code || $subtotal <= 0) {
        return 0.0;
    }

    $coupon = \App\Models\Coupon::where('code', $code)
        ->where('status', true)
        ->where(function ($q) {
            $q->whereNull('expiry_date')->orWhere('expiry_date', '>=', now());
        })
        ->first();

    if (!$coupon) {
        return 0.0;
    }

    // normalize type
    $type  = strtolower(trim($coupon->type));   // should be "percentage" or "fixed"
    $value = (float) $coupon->discount_value;

    $discount = 0.0;

    if ($type === 'percentage') {
        // if value is 50, treat as 50%
        $percent = $value > 1 ? $value / 100.0 : $value;
        $discount = round($subtotal * $percent, 2);
    } elseif ($type === 'fixed') {
        $discount = $value;
    }

    // never allow discount > subtotal
    return min($discount, $subtotal);
}


 
    public function callback(Request $request, PhonePeService $phonePeService)
    {
        // 1. Verify callback
        $response = $phonePeService->verifyCallback($request->all());

        if (empty($response['order_id'])) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'Invalid callback: missing order_id'
            ], 400);
        }

        // 2. Find payment attempt
        $attempt = PaymentAttempt::where('order_id', $response['order_id'])->first();

        if (! $attempt) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'Payment attempt not found'
            ], 404);
        }

        // 3. Update attempt
        $attempt->update([
            'status'   => $response['status'],
            'response' => json_encode($request->all()),
            'totalamount'  => ($response['amount'] ?? 0) / 100,
        ]);

        // 4. If success → handle order + user
        if ($response['status'] === 'success') {
            $customer_id = $attempt->user_id;

            // Case A: Logged-in user
            if ($customer_id && Auth::guard('customer')->check()) {
                $customer = Auth::guard('customer')->user();
            }
            // Case B: Guest checkout → check email from billing
            else {
                $customer = Customer::where('email', $attempt->billing_email)->first();

                if (! $customer) {
                     $plainPassword = Str::random(10);
                    //  dd($plainPassword);exit();
                    // Auto-register new user
                    $customer = Customer::create([
                        'firstname' => $attempt->billing_first_name ?? 'Guest',
                        'lastname'  => $attempt->billing_last_name ?? '',
                        'email'     => $attempt->billing_email ?? 'guest' . time() . '@example.com',
                        'password'  =>  Hash::make($plainPassword),
                    ]);
                     $this->sendGuestCredentialsEmail($customer, $plainPassword);
                } 
                
                
                // Auto-login
                Auth::guard('customer')->login($customer);
                $customer_id = $customer->id;
            }

            // Create order
            $order = \App\Models\Order::create([
                'customer_id'   => $customer_id,
                'order_number'  => $attempt->order_id,
                'billing_data'  => [
                    'first_name' => $attempt->billing_first_name,
                    'last_name'  => $attempt->billing_last_name,
                    'email'      => $attempt->billing_email,
                    'phone'      => $attempt->billing_phone,
                    'country'    => $attempt->billing_country,
                    'region'     => $attempt->billing_region,
                    'city'       => $attempt->billing_city,
                    'address1'   => $attempt->billing_address_line1,
                    'address2'   => $attempt->billing_address_line2,
                    'postal'     => $attempt->billing_postal_code,
                ],
                'shipping_data' => [
                    'first_name' => $attempt->shipping_first_name,
                    'last_name'  => $attempt->shipping_last_name,
                    'phone'      => $attempt->shipping_phone,
                    'country'    => $attempt->shipping_country,
                    'city'       => $attempt->shipping_city,
                    'address1'   => $attempt->shipping_address_line1,
                    'address2'   => $attempt->shipping_address_line2,
                    'postal'     => $attempt->shipping_postal_code,
                ],
                'subtotal'      => $attempt->subtotal,
                'discount'      => $attempt->discount_amount,
                'total'         => $attempt->totalamount,
                'status'        => 'confirmed',
                'payment_method' => 'phonepe',
                'payment_id'    => $attempt->id,
            ]);

            // Add items
            $cartItems = json_decode($attempt->cart_snapshot, true) ?? [];
            foreach ($cartItems as $item) {
                $order->items()->create([
                    'sku'      => $item['sku'],
                    'size'     => $item['size'],
                    'quantity' => $item['quantity'],
                    'price'    => $item['price'],
                    'total'    => $item['subtotal'],
                ]);
            }
            if (! $attempt->buy_now) {
                            // Clear cart
                            if ($customer_id) {
                                Cart::where('user_id', $customer_id)->delete();
                            } else {
                                $cart_token = $attempt->cart_token ?? $request->cookie('cart_token');
                                if ($cart_token) {
                                    Cart::where('cart_token', $cart_token)->delete();
                                    $cookie = cookie()->forget('cart_token');
                                }
                            }
            }
           $deliveryService = app(DeliveryService::class);
           $deliveryResponse = $deliveryService->sendOrder($order);
           $this->sendOrderConfirmationEmail($order, $customer);
            // return response()->json([
            //     'status'   => 'ok',
            //     'message'  => 'Payment success, order created',
            //     'order_id' => $order->id,
            //     'delivery' => $deliveryResponse
            // ]);
            session()->flash('payment_response', [
                    'status'   => 'ok',
                    'message'  => 'Payment success, order created',
                    'order_id' => $order->id,
                    'delivery' => $deliveryResponse
                ]);
            
                // Redirect to thank-you page
                return redirect()->route('thankyou', ['order_id' => $order->id]);
        } else {

            // // 5. Failed
            // return response()->json([
            //     'status'  => 'failed',
            //     'message' => 'Payment failed'
            // ]);
                         session()->flash('payment_response', [
                    'status'  => 'failed',
                    'message' => 'Payment failed'
                ]);
            
                // Redirect to checkout (or an error page)
                return redirect()->route('checkout')->with('error', 'Payment failed, please try again.');
        }
    }
 

// protected function sendGuestCredentialsEmail($customer, $plainPassword)
// {
//     try {
//         Mail::send([], [], function ($mail) use ($customer, $plainPassword) {
//             $mail->to($customer->email)
//                  ->from('no-reply@workdesk-sirsonite.com', 'Astara')
//                  ->subject('Your Astara Account Credentials')
//                  ->html("
//                     <p>Hello {$customer->firstname},</p>
//                     <p>We’ve created an account for you at <strong>Astara</strong>.</p>
//                     <p><strong>Email:</strong> {$customer->email}<br>
//                     <strong>Password:</strong> {$plainPassword}</p>
//                     <p>You can log in and track your orders anytime.</p>
//                     <p><a href='" . url('/customer/login') . "'>Click here to login</a></p>
//                  ");
//         });

//         \Log::info("Guest credentials email sent to {$customer->email}");
//     } catch (\Exception $e) {
//         \Log::error("Failed to send guest credentials email: " . $e->getMessage());
//     }
// }
protected function sendGuestCredentialsEmail($customer, $plainPassword)
{
    try {
        $subject = "Your Astara Account Credentials";

        $message = "<div style='margin:20px;padding:10px;border:2px #888 solid;border-radius:5px;font-size:16px;width:75%;font-family:Arial,sans-serif;'>";
        $message .= "<div style='background:#E0DCC8;padding:20px;'>
                        <center><img src='" . asset('public/assets/images/logo/logo.png') . "' width='200px'></center>
                     </div>";
        $message .= "<div style='padding:20px;'>";
        $message .= "<p>Dear {$customer->firstname},</p>";
        $message .= "<p>We’ve created an account for you at <strong>Astara</strong>.</p>";
        $message .= "<p><strong>Email:</strong> {$customer->email}<br>
                     <strong>Password:</strong> {$plainPassword}</p>";
        $message .= "<p>You can log in and track your orders anytime using the link below:</p>";
        $message .= "<p><a href='" . url('/customer/login') . "' style='display:inline-block;background:#333;color:#fff;padding:10px 20px;border-radius:5px;text-decoration:none;'>Click here to login</a></p>";
        $message .= "<p style='margin-top:20px;'>Thanks,<br><strong>Team Astara</strong></p>";
        $message .= "</div></div>";

        Mail::send([], [], function ($mail) use ($customer, $subject, $message) {
            $mail->to($customer->email)
                 ->from('no-reply@workdesk-sirsonite.com', 'Astara')
                 ->subject($subject)
                 ->html($message);
        });

        \Log::info("Guest credentials email sent to {$customer->email}");
    } catch (\Exception $e) {
        \Log::error("Failed to send guest credentials email: " . $e->getMessage());
    }
}


protected function sendOrderConfirmationEmail($order, $customer)
{
    $toEmail = $customer->email;
    $subject = "Order Confirmation - " . $order->order_number;

    $cartItems = $order->items;

    $message = "<div style='margin:20px;padding:10px;border:2px #888 solid;border-radius:5px;font-size:18px;width:75%;'>";
    $message .= "<div style='background:#E0DCC8;padding:20px;'><center><img src='" . asset('public/assets/images/logo/logo.png') . "' width='200px'></center></div>";
    $message .= "<div style='padding:10px 20px;'>";
    $message .= "<p>Dear {$customer->firstname} {$customer->lastname},</p>";
    $message .= "<p>Thank you for your purchase! Here are the details of your order:</p>";
    $message .= "<p><strong>Order ID:</strong> {$order->order_number}</p>";

    foreach ($cartItems as $item) {
        $product = $item->product; // assuming relation exists
        $message .= "<div style='margin-bottom:20px;'>";
        $message .= "<img src='" . asset("public/assets/images/products/{$product->image1}") . "' alt='{$product->name}' style='width:100px;height:100px;'>";
        $message .= "<p><strong>Product:</strong> {$product->name}</p>";
        $message .= "<p><strong>Quantity:</strong> {$item->quantity}</p>";
        if (!empty($item->size)) {
            $message .= "<p><strong>Size:</strong> {$item->size}</p>";
        }
        $message .= "</div>";
    }

    $shipping = $order->shipping_data;
    $billing = $order->billing_data;

    $message .= "<h3>Billing Address:</h3>";
    $message .= "<p>{$billing['address1']} {$billing['address2']}, {$billing['city']}, {$billing['country']} - {$billing['postal']}</p>";
    $message .= "<h3>Shipping Address:</h3>";
    $message .= "<p>{$shipping['address1']} {$shipping['address2']}, {$shipping['city']}, {$shipping['country']} - {$shipping['postal']}</p>";
    $message .= "<p><strong>Total Amount:</strong> ₹{$order->total}</p>";
    $message .= "</div></div>";

    try {
        Mail::send([], [], function ($mail) use ($toEmail, $subject, $message) {
            $mail->to($toEmail)
                 ->cc('shital.chauhan@sirsonite.com')
                 ->from('no-reply@workdesk-sirsonite.com', 'Astara')
                 ->subject($subject)
                 ->html($message); // ✅ replaced setBody() with html()
        });

        \Log::info("Order confirmation email sent to $toEmail");
    } catch (\Exception $e) {
        \Log::error("Failed to send order confirmation email: " . $e->getMessage());
    }
}


public function createDelhiveryOrder($order)
{
    try {
        $client = new \GuzzleHttp\Client();

        // Build items
        $items = [];
        foreach ($order->items as $item) {
            $product = $item->product; // assuming relation exists
            $variant = $item->variant ?? null;

            $items[] = [
                "name"          => $product->name,
                "sku"           => $product->sku,
                "units"         => $item->quantity,
                "selling_price" => $variant ? $variant->price : $product->price,
            ];
        }

        // Extract shipping data
        $shipping = $order->shipping_data ?? [];
        $billing  = $order->billing_data ?? [];
        $customerName = trim(($shipping['first_name'] ?? '') . ' ' . ($shipping['last_name'] ?? ''));
        // Build payload
        $payload = [
            "pickup_location" => [
                "name"     => "MOHAN APPARELS PRIVATE LIMITED",
                "add"      => "HIG-157, 5TH ROAD, KPHB PHASE-1, KUKATPALLY, HYDERABAD, 500085",
                "city"     => "Hyderabad",
                "pin_code" => "500085",
                "country"  => "IN",
                "phone"    => "7386892999",
            ],
           "shipments" => [
        [
            "name"           => $customerName,
            "add"            => ($shipping['address1'] ?? '') . ', ' . ($shipping['address2'] ?? ''),
            "city"           => $shipping['city'] ?? '',
            "pin"            => $shipping['postal'] ?? '',
            "country"        => $shipping['country'] ?? 'IN',
            "phone"          => $shipping['phone'] ?? ($billing['phone'] ?? ''),
            "order"          => $order->order_number,
            "payment_mode"   => $order->payment_method === 'cod' ? "COD" : "Prepaid",
            "cod_amount"     => $order->payment_method === 'cod' ? $order->total : 0,
            "total_amount"   => $order->total,
            "products_desc"  => $order->items->pluck('product_name')->implode(', '),
            "quantity"       => $order->items->sum('quantity'),
            "order_date"     => $order->created_at->format('Y-m-d'),
            "shipping_mode"  => "Surface",

            // Shipment dimensions (fallback if not in product table)
            "shipment_length" => 10.0,
            "shipment_width"  => 10.0,
            "shipment_height" => 5.0,
            "weight"          => $order->items->sum(function ($item) {
                return (float) preg_replace('/[^0-9.]/', '', $item->product->weight ?? 0);
            }),
        ]
    ]
        ];

        // Send request as form-data with json payload
        $response = $client->post("https://track.delhivery.com/api/cmu/create.json", [
            "headers" => [
                  'Content-Type' => 'application/x-www-form-urlencoded',
                "Authorization" => "Token 1ebdc31a2df84671f2e2fc852e11b3d80d342a88",
            ],
            "form_params" => [
                "format" => "json",
                "data"   => json_encode($payload),
            ],
        ]);

        $result = json_decode($response->getBody()->getContents(), true);

        \Log::info("Delhivery Order Response", (array)$result);

        return $result;

    } catch (\Exception $e) {
        \Log::error("Delhivery Order API Error: " . $e->getMessage());
        return ["error" => $e->getMessage()];
    }
}



}
