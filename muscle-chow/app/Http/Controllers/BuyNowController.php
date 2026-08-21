<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use App\Models\Product;

class BuyNowController extends Controller
{

    // public function checkout($sku, $sizeId = null, $qty = 1)
    // {
    //     $product = Product::with('variants')->where('sku', $sku)->firstOrFail();
    //     $variants = $product->variants;
    //     $selectedSize = null;

    //     if ($sizeId && $variants->where('size_id', $sizeId)->isNotEmpty()) {
    //         $selectedSize = $variants->where('size_id', $sizeId)->first();
    //     }

    //     if (!$selectedSize && $variants->isNotEmpty()) {
    //         $selectedSize = $variants->first();
    //     }

    //     // Get size name (if you have a relationship in ProductSizeVariant to Sizes model)
    //     $sizeName = $selectedSize && $selectedSize->size ? $selectedSize->size->name : 'Default';

    //     $price = $selectedSize->discount_price ?? $selectedSize->price ?? $product->discount_price ?? $product->price;
    //     $cartTotal = $price * $qty;

    //     return view('checkout', compact('product', 'qty', 'sizeName', 'price', 'cartTotal'));
    // }
    public function checkout($sku, $sizeId = null, $qty = 1)
{
    $product = Product::with('variants')->where('sku', $sku)->firstOrFail();
    $variants = $product->variants;
    $selectedSize = null;

    if ($sizeId && $variants->where('size_id', $sizeId)->isNotEmpty()) {
        $selectedSize = $variants->where('size_id', $sizeId)->first();
    }

    if (!$selectedSize && $variants->isNotEmpty()) {
        $selectedSize = $variants->first();
    }

    $sizeName = $selectedSize && $selectedSize->size ? $selectedSize->size->name : 'Default';

    $price = $selectedSize->discount_price 
        ?? $selectedSize->price 
        ?? $product->discount_price 
        ?? $product->price;

    $cartTotal = $price * $qty;
 $user = auth('customer')->user(); 
    return view('checkout', [
        'product'   => $product,
        'qty'       => $qty,
        'sizeName'  => $sizeName,
        'price'     => $price,
        'cartTotal' => $cartTotal,
        'buyNowSku' => $sku,  
        'buyNowSize'=> $selectedSize ? $selectedSize->size_id : null, 
        'customer'      => $user,
    ]);
}

}
