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
    /*
    |--------------------------------------------------------------------------
    | Add to Cart
    |--------------------------------------------------------------------------
    */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'sku'      => 'required|string',
    //         'size'     => 'required|integer',
    //         'quantity' => 'required|integer|min:1',
    //     ]);

    //     $user_id    = Auth::guard('customer')->id();
    //     $cart_token = $request->cookie('cart_token') ?? Str::uuid();

    //     // Step 1: Get product by SKU
    //     $product = Product::where('sku', $request->sku)->firstOrFail();

    //     // Step 2: Get variant by product_id + size
    //     $variant = ProductSizeVariant::where('product_id', $product->id)
    //         ->where('size_id', $request->size)
    //         ->firstOrFail();

    //     // Step 3: Check if same SKU + size already in cart
    //     $cartItem = Cart::where(function ($q) use ($user_id, $cart_token) {
    //             if ($user_id) {
    //                 $q->where('user_id', $user_id);
    //             } else {
    //                 $q->where('cart_token', $cart_token);
    //             }
    //         })
    //         ->where('sku', $product->sku)
    //         ->where('size', $variant->size_id)
    //         ->first();

    //     if ($cartItem) {
    //         $cartItem->increment('quantity', $request->quantity);
    //     } else {
    //         Cart::create([
    //             'user_id'    => $user_id,
    //             'cart_token' => $cart_token,
    //             'sku'        => $product->sku,
    //             'size'       => $variant->size_id,
    //             'quantity'   => $request->quantity,
    //             'price'      => $variant->discount_price,
    //         ]);
    //     }

    //     return response()->json(['message' => 'Added to cart']);
    // }
public function store(Request $request)
{
    $request->validate([
        'sku'      => 'required|string',   // product.sku
        'size'     => 'required|integer',  // size_id
        'quantity' => 'required|integer|min:1',
    ]);

    $user_id = Auth::guard('customer')->id();
    $cart_token = $request->cookie('cart_token') ?? (string) Str::uuid();

    // Step 1: Get product by sku
    $product = Product::where('sku', $request->sku)->firstOrFail();

    // Step 2: Get variant by product_id + size
    $variant = ProductSizeVariant::where('product_id', $product->id)
        ->where('size_id', $request->size)
        ->firstOrFail();

    // Step 3: Check if already exists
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
            'price'      => $variant->discount_price,
        ]);
    }

    // ✅ Always return cookie for guest users
    return response()->json(['message' => 'Added to cart'])
        ->cookie('cart_token', $cart_token, 60 * 24 * 30, '/'); // 30 days
}

    /*
    |--------------------------------------------------------------------------
    | Get Cart Count
    |--------------------------------------------------------------------------
    */
    public function cartItemCount(Request $request)
    {
        if (Auth::guard('customer')->check()) {
            $count = Cart::where('user_id', Auth::guard('customer')->id())
                ->sum('quantity');
        } else {
            $cart_token = $request->cookie('cart_token');
            $count = $cart_token
                ? Cart::where('cart_token', $cart_token)->sum('quantity')
                : 0;
        }

        return response()->json(['count' => $count]);
    }

    /*
    |--------------------------------------------------------------------------
    | Get Cart Data (for modal or sidebar)
    |--------------------------------------------------------------------------
    */
    public function cartData(Request $request)
    {
        $cartItems = collect();
        $userId = Auth::guard('customer')->id();

        if ($userId) {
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
        $subtotal = $cartItems->sum(fn($item) => $item->price * $item->quantity);

        return response()->json([
            'html' => $html,
            'subtotal' => number_format($subtotal, 2),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Quantity
    |--------------------------------------------------------------------------
    */
    public function updateQuantity(Request $request)
    {
        $userId = Auth::guard('customer')->id();
        $cart_token = $request->cookie('cart_token');

        DB::table('cart')
            ->where('id', $request->cart_id)
            ->when($userId, fn($q) => $q->where('cart.user_id', $userId))
            ->when(!$userId && $cart_token, fn($q) => $q->where('cart.cart_token', $cart_token))
            ->update(['quantity' => $request->quantity]);

        $cartItems = DB::table('cart')
            ->when($userId, fn($q) => $q->where('cart.user_id', $userId))
            ->when(!$userId && $cart_token, fn($q) => $q->where('cart.cart_token', $cart_token))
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

    /*
    |--------------------------------------------------------------------------
    | Remove Cart Item
    |--------------------------------------------------------------------------
    */
    public function remove(Request $request)
    {
        $userId = Auth::guard('customer')->id();
        $cart_token = $request->cookie('cart_token');

        DB::table('cart')
            ->where('id', $request->cart_id)
            ->when($userId, fn($q) => $q->where('cart.user_id', $userId))
            ->when(!$userId && $cart_token, fn($q) => $q->where('cart.cart_token', $cart_token))
            ->delete();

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
            ->when($userId, fn($q) => $q->where('cart.user_id', $userId))
            ->when(!$userId && $cart_token, fn($q) => $q->where('cart.cart_token', $cart_token))
            ->get();

        $subtotal = $cartItems->sum(fn($item) => $item->price * $item->quantity);
        $html = view('partials.cart-items', compact('cartItems'))->render();

        return response()->json([
            'html' => $html,
            'subtotal' => number_format($subtotal, 2),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | View Cart Page
    |--------------------------------------------------------------------------
    */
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

    /*
    |--------------------------------------------------------------------------
    | Checkout Page
    |--------------------------------------------------------------------------
    */
    public function checkout(Request $request)
    {
        $userId = Auth::guard('customer')->id();
        $cart_token = $request->cookie('cart_token');

        $cartItems = DB::table('cart')
            ->join('products', 'cart.sku', '=', 'products.sku')
            ->leftJoin('size_master', 'cart.size', '=', 'size_master.id')
            ->select(
                'cart.id as cart_id',
                'products.name',
                'products.image1',
                'cart.price as price',
                'cart.quantity',
                'cart.size',
                'size_master.name as size_name'
            )
            ->when($userId, fn($q) => $q->where('cart.user_id', $userId))
            ->when(!$userId && $cart_token, fn($q) => $q->where('cart.cart_token', $cart_token))
            ->get();

        $customer = auth('customer')->user();
        return view('checkout-cart', compact('cartItems', 'customer'));
    }

    /*
    |--------------------------------------------------------------------------
    | Login From Checkout
    |--------------------------------------------------------------------------
    */
    public function loginFromCheckout(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('customer')->attempt($request->only('email', 'password'))) {
            $customerId = Auth::guard('customer')->id();

            // Case 1: Buy Now Checkout
            if ($request->filled(['sku', 'size', 'qty'])) {
                return redirect()->route('buy.now', [
                    'sku'  => $request->sku,
                    'size' => $request->size,
                    'qty'  => $request->qty
                ]);
            }

            // Case 2: Normal Cart Checkout
            $guestToken = $request->cookie('cart_token');

            if ($guestToken) {
                $guestItems = Cart::where('cart_token', $guestToken)->get();

                foreach ($guestItems as $item) {
                    $existing = Cart::where('user_id', $customerId)
                        ->where('sku', $item->sku)
                        ->where('size', $item->size)
                        ->first();

                    if ($existing) {
                        $existing->update([
                            'quantity' => $existing->quantity + $item->quantity
                        ]);
                        $item->delete();
                    } else {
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

                // Forget cookie (path must match)
                cookie()->queue(cookie()->forget(
                    'cart_token',
                    '/sirsonite/astara-updated',
                    null
                ));
            }

            return redirect()->route('checkout')
                ->with('success', 'Your cart has been merged and loaded.');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }
}
