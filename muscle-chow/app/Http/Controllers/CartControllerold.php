<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie;
use App\Models\ProductSizeVariant;
use App\Models\Product;
use App\Models\Sizes;
class CartController extends Controller
{


public function store(Request $request)
{
    $request->validate([
        'sku'      => 'required|string',   // product.sku
        'size'     => 'required|integer',  // size_id
        'quantity' => 'required|integer|min:1',
    ]);

    $user_id    = auth()->id();
    $cart_token = $request->cookie('cart_token') ?? Str::uuid();

    // Step 1: Get product by sku
    $product = Product::where('sku', $request->sku)->firstOrFail();

    // Step 2: Get variant by product_id + size
    $variant = ProductSizeVariant::where('product_id', $product->id)
                ->where('size_id', $request->size)
                ->firstOrFail();

    // Step 3: Check if same sku+size already in cart
    $cartItem = Cart::where(function ($q) use ($user_id, $cart_token) {
            if ($user_id) {
                $q->where('user_id', $user_id);
            } else {
                $q->where('cart_token', $cart_token);
            }
        })
        ->where('sku', $product->sku)
        ->where('size', $variant->size_id)
        ->first();

    if ($cartItem) {
        $cartItem->increment('quantity', $request->quantity);
    } else {
        Cart::create([
            'user_id'    => $user_id,
            'cart_token' => $cart_token,
            'sku'        => $product->sku,
            'size'       => $variant->size_id,
            'quantity'   => $request->quantity,
            'price'      => $variant->discount_price, // ✅ take from DB, not frontend
        ]);
    }

    return response()->json(['message' => 'Added to cart']);
}






    // public function store(Request $request)
    // {
    //     if (Auth::guard('customer')->check()) {
    //         $user_id = Auth::guard('customer')->id();
    //         $cart_token = null;
    //         $cookie = null;
    //     } else {
    //         $user_id = null;

    //         // Generate or reuse cart token
    //         $cart_token = $request->cookie('cart_token') ?? Str::uuid()->toString();

    //         // ✅ Fix variable and attach cookie
    //         $cookie = cookie('cart_token', $cart_token, 60 * 24 * 30, '/sirsonite/astara-new', null, false, false);

    //         // Log::info('Queued cart_token cookie', ['cart_token' => $cart_token]);
    //     }

    //     // Find existing cart item
    //     $cartItem = Cart::where(function ($query) use ($user_id, $cart_token) {
    //         if ($user_id) {
    //             $query->where('user_id', $user_id);
    //         } else {
    //             $query->where('cart_token', $cart_token);
    //         }
    //     })
    //         ->where('sku', $request->sku)
    //         ->where('size', $request->size)
    //         ->first();

    //     if ($cartItem) {
    //         $cartItem->increment('quantity', $request->quantity);
    //     } else {
    //         Cart::create([
    //             'user_id' => $user_id,
    //             'cart_token' => $cart_token,
    //             'sku' => $request->sku,
    //             'size' => $request->size,
    //             'quantity' => $request->quantity,
    //             'price' => $request->price,
    //         ]);
    //     }

    //     // ✅ Return cookie with response if needed
    //     if ($cookie) {
    //         return response()->json(['message' => 'Product added to cart'])->withCookie($cookie);
    //     }

    //     return response()->json(['message' => 'Product added to cart']);
    // }



    public function cartItemCount(Request $request)
    {
        if (Auth::guard('customer')->check()) {
            // Logged-in customer
            $count = \App\Models\Cart::where('user_id', Auth::guard('customer')->id())
                ->sum('quantity');
        } else {
            // Guest user - check cart_token in cookie
            $cart_token = $request->cookie('cart_token');

            if ($cart_token) {
                $count = \App\Models\Cart::where('cart_token', $cart_token)
                    ->sum('quantity');
            } else {
                $count = 0;
            }
        }

        return response()->json(['count' => $count]);
    }

    public function cartData(Request $request)
    {
        // Initialize cartItems
        $cartItems = collect(); // in case cart_token or user_id is missing

        if (Auth::guard('customer')->check()) {
            $userId = Auth::guard('customer')->id();

            $cartItems = DB::table('cart')
                ->join('products', 'cart.sku', '=', 'products.sku')
                ->select(
                    'cart.id as cart_id',
                    'products.name',
                    'cart.price as price',
                    'products.image1',
                    'cart.quantity',
                    'products.slug'
                )
                ->where('cart.user_id', $userId)
                ->get();
        } else {
            $cart_token = $request->cookie('cart_token');

            if ($cart_token) {
                $cartItems = DB::table('cart')
                    ->join('products', 'cart.sku', '=', 'products.sku')
                    ->select(
                        'cart.id as cart_id',
                        'products.name',
                        'cart.price as price',
                        'products.image1',
                        'cart.quantity',
                         'products.slug'
                    )
                    ->where('cart.cart_token', $cart_token)
                    ->get();
            }
        }

        $html = view('partials.cart-items', compact('cartItems'))->render();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        return response()->json([
            'html' => $html,
            'subtotal' => number_format($subtotal, 2)
        ]);
    }


    public function updateQuantity(Request $request)
    {
        $userId = Auth::guard('customer')->id();
        $cart_token = $request->cookie('cart_token');

        // Update quantity
        DB::table('cart')
            ->where('id', $request->cart_id)
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId && $cart_token, fn($q) => $q->where('cart_token', $cart_token))
            ->update(['quantity' => $request->quantity]);

        // Get updated cart items
        $cartItems = DB::table('cart')
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId && $cart_token, fn($q) => $q->where('cart_token', $cart_token))
            ->get();

        $subtotal = $cartItems->sum(fn($item) => $item->price * $item->quantity);

        $updatedItem = $cartItems->firstWhere('id', $request->cart_id);
        $lineTotal = $updatedItem ? $updatedItem->price * $updatedItem->quantity : 0;

        return response()->json([
            'success' => true,
            'cart_id' => $request->cart_id,
            'subtotal' => number_format($subtotal, 2),
            'line_total' => number_format($lineTotal, 2),
            'quantity' => $request->quantity,
        ]);
    }


    public function remove(Request $request)
    {
        $userId = Auth::guard('customer')->id();
        $cart_token = $request->cookie('cart_token');

        // Remove item
        DB::table('cart')
            ->where('id', $request->cart_id)
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId && $cart_token, fn($q) => $q->where('cart_token', $cart_token))
            ->delete();

        // Get updated cart
        $cartItems = DB::table('cart')
            ->join('products', 'cart.sku', '=', 'products.sku')
            ->select(
                'cart.id as cart_id',
                'products.name',
                'products.discount_price as price',
                'products.image1',
                'cart.quantity',
                'products.slug'
            )
            ->when($userId, fn($q) => $q->where('cart.user_id', $userId))
            ->when(!$userId && $cart_token, fn($q) => $q->where('cart.cart_token', $cart_token))
            ->get();

        $subtotal = $cartItems->sum(fn($item) => $item->price * $item->quantity);
        $html = view('partials.cart-items', compact('cartItems'))->render();

        return response()->json([
            'html' => $html,
            'subtotal' => number_format($subtotal, 2)
        ]);
    }

    public function viewcart(Request $request)
    {
        $userId = Auth::guard('customer')->id();
        $cart_token = $request->cookie('cart_token');

        $cartItems = DB::table('cart')
            ->join('products', 'cart.sku', '=', 'products.sku')
            ->select(
                'cart.id as cart_id',
                'products.name',
                'cart.price as price',
                'products.image1',
                'cart.quantity',
                'cart.size',
                'products.slug'
            )
            ->when($userId, fn($q) => $q->where('cart.user_id', $userId))
            ->when(!$userId && $cart_token, fn($q) => $q->where('cart.cart_token', $cart_token))
            ->get();

        return view('cart', compact('cartItems'));
    }
    public function checkout(Request $request)
    {
        $userId = Auth::guard('customer')->id();
        $cart_token = $request->cookie('cart_token');

        $cartItems = DB::table('cart')
            ->join('products', 'cart.sku', '=', 'products.sku')
            ->leftJoin('size_master', 'cart.size', '=', 'size_master.id') // JOIN to get size name
            ->select(
                'cart.id as cart_id',
                'products.name',
                'products.image1',
                'cart.price as price',
                'cart.quantity',
                'cart.size',
                'size_master.name as size_name' // This is what you need
            )
            ->when($userId, fn($q) => $q->where('cart.user_id', $userId))
            ->when(!$userId && $cart_token, fn($q) => $q->where('cart.cart_token', $cart_token))
            ->get();

         $customer = auth('customer')->user(); 
        return view('checkout-cart', compact('cartItems','customer'));
    }
// public function loginFromCheckout(Request $request)
// {
//     $request->validate([
//         'email'    => 'required|email',
//         'password' => 'required'
//     ]);

//     if (Auth::guard('customer')->attempt($request->only('email', 'password'))) {
//         $customerId = Auth::guard('customer')->id();
//         $guestToken = $request->cookie('cart_token'); // ✅ Use cookie instead of session

//         if ($guestToken) {
//             $guestItems = Cart::where('cart_token', $guestToken)->get();

//             foreach ($guestItems as $item) {
//                 $existing = Cart::where('user_id', $customerId)
//                     ->where('sku', $item->sku)
//                     ->where('size', $item->size)
//                     ->first();

//                 if ($existing) {
//                     $existing->update([
//                         'quantity' => $existing->quantity + $item->quantity
//                     ]);
//                 } else {
//                     Cart::create([
//                         'user_id'    => $customerId,
//                         'sku'        => $item->sku,
//                         'size'       => $item->size,
//                         'quantity'   => $item->quantity,
//                         'price'      => $item->price
//                     ]);
//                 }
//             }

//             // Remove guest items & cookie
//             Cart::where('cart_token', $guestToken)->delete();
//             cookie()->queue(cookie()->forget('cart_token'));
//         }

//         return redirect()->route('checkout')
//             ->with('success', 'Your cart has been merged and loaded.');
//     }

//     return back()->withErrors(['email' => 'Invalid credentials']);
// }
// public function loginFromCheckout(Request $request)
// {
//     $request->validate([
//         'email'    => 'required|email',
//         'password' => 'required'
//     ]);

//     if (Auth::guard('customer')->attempt($request->only('email', 'password'))) {
//         $customerId = Auth::guard('customer')->id();

//         // CASE 1: Buy Now checkout
//         if ($request->filled(['sku', 'size', 'qty'])) {
//             Cart::updateOrCreate(
//                 [
//                     'user_id' => $customerId,
//                     'sku'     => $request->sku,
//                     'size'    => $request->size
//                 ],
//                 [
//                     'quantity' => DB::raw('quantity + ' . (int)$request->qty),
//                     'price'    => $request->price ?? 0
//                 ]
//             );

//             return redirect()->route('buy.now', [
//                 'sku'  => $request->sku,
//                 'size' => $request->size,
//                 'qty'  => $request->qty
//             ]);
//         }

//         // CASE 2: Normal cart checkout
//         $guestToken = session()->get('cart_token');
//         if ($guestToken) {
//             $guestItems = Cart::where('cart_token', $guestToken)->get();
//             foreach ($guestItems as $item) {
//                 $existing = Cart::where('user_id', $customerId)
//                     ->where('sku', $item->sku)
//                     ->where('size', $item->size)
//                     ->first();

//                 if ($existing) {
//                     $existing->update([
//                         'quantity' => $existing->quantity + $item->quantity
//                     ]);
//                 } else {
//                     $item->update(['user_id' => $customerId, 'cart_token' => null]);
//                 }
//             }
//             Cart::where('cart_token', $guestToken)->delete();
//             session()->forget('cart_token');
//         }

//         return redirect()->route('checkout')
//             ->with('success', 'Your cart has been merged and loaded.');
//     }

//     return back()->withErrors(['email' => 'Invalid credentials']);
// }
// public function loginFromCheckout(Request $request)
// {
//     $request->validate([
//         'email'    => 'required|email',
//         'password' => 'required'
//     ]);

//     if (Auth::guard('customer')->attempt($request->only('email', 'password'))) {
//         $customerId = Auth::guard('customer')->id();

//         /*
//         |--------------------------------------------------------------------------
//         | CASE 1: Buy Now checkout
//         |--------------------------------------------------------------------------
//         */
//         if ($request->filled(['sku', 'size', 'qty'])) {
//             Cart::updateOrCreate(
//                 [
//                     'user_id' => $customerId,
//                     'sku'     => $request->sku,
//                     'size'    => $request->size
//                 ],
//                 [
//                     'quantity' => DB::raw('quantity + ' . (int)$request->qty),
//                     'price'    => $request->price ?? 0
//                 ]
//             );

//             return redirect()->route('buy.now', [
//                 'sku'  => $request->sku,
//                 'size' => $request->size,
//                 'qty'  => $request->qty
//             ]);
//         }

//         /*
//         |--------------------------------------------------------------------------
//         | CASE 2: Normal cart checkout (Merge guest cart)
//         |--------------------------------------------------------------------------
//         */

//         // Get cart_token from cookie (NOT session)
//         $guestToken = $request->cookie('cart_token');

//         if ($guestToken) {
//             $guestItems = Cart::where('cart_token', $guestToken)->get();

//             foreach ($guestItems as $item) {
//                 $existing = Cart::where('user_id', $customerId)
//                     ->where('sku', $item->sku)
//                     ->where('size', $item->size)
//                     ->first();

//                 if ($existing) {
//                     // Merge quantities
//                     $existing->update([
//                         'quantity' => $existing->quantity + $item->quantity
//                     ]);
//                     $item->delete(); // remove guest row
//                 } else {
//                     // Move guest item to logged-in user
//                     Cart::create([
//                         'user_id'   => $customerId,
//                         'sku'       => $item->sku,
//                         'size'      => $item->size,
//                         'quantity'  => $item->quantity,
//                         'price'     => $item->price,
//                     ]);
//                     $item->delete(); // remove guest row
//                 }
//             }

//             // Forget cookie after merging
//             cookie()->queue(cookie()->forget('cart_token'));
//         }

//         return redirect()->route('checkout')
//             ->with('success', 'Your cart has been merged and loaded.');
//     }

//     return back()->withErrors(['email' => 'Invalid credentials']);
// }
public function loginFromCheckout(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::guard('customer')->attempt($request->only('email', 'password'))) {
        $customerId = Auth::guard('customer')->id();

        /*
        |--------------------------------------------------------------------------
        | CASE 1: Buy Now checkout - just redirect (no cart insert)
        |--------------------------------------------------------------------------
        */
        if ($request->filled(['sku', 'size', 'qty'])) {
            return redirect()->route('buy.now', [
                'sku'  => $request->sku,
                'size' => $request->size,
                'qty'  => $request->qty
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | CASE 2: Normal cart checkout - merge guest cart into user cart
        |--------------------------------------------------------------------------
        */
        $guestToken = $request->cookie('cart_token');

        if ($guestToken) {
            $guestItems = Cart::where('cart_token', $guestToken)->get();

            foreach ($guestItems as $item) {
                $existing = Cart::where('user_id', $customerId)
                    ->where('sku', $item->sku)
                    ->where('size', $item->size)
                    ->first();

                if ($existing) {
                    // Merge quantities
                    $existing->update([
                        'quantity' => $existing->quantity + $item->quantity
                    ]);
                    $item->delete();
                } else {
                    // Move guest item to logged-in user
                    Cart::create([
                        'user_id'   => $customerId,
                        'sku'       => $item->sku,
                        'size'      => $item->size,
                        'quantity'  => $item->quantity,
                        'price'     => $item->price,
                    ]);
                    $item->delete();
                }
            }

            // Forget the guest cart cookie with the SAME PATH as when it was set
            cookie()->queue(cookie()->forget(
                'cart_token', 
                '/sirsonite/astara-updated', // must match set path
                null
            ));
        }

        return redirect()->route('checkout')
            ->with('success', 'Your cart has been merged and loaded.');
    }

    return back()->withErrors(['email' => 'Invalid credentials']);
}



}
