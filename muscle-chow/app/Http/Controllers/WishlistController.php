<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class WishlistController extends Controller
{
    public function toggleWishlist(Request $request)
    {
        $sku = $request->sku;

        if (Auth::guard('customer')->check()) {
            $user_id = Auth::guard('customer')->id();
            $wishlist = Wishlist::where('user_id', $user_id)->where('sku', $sku)->first();

            if ($wishlist) {
                $wishlist->delete();
                return response()->json(['status' => 'removed']);
            } else {
                Wishlist::create(['user_id' => $user_id, 'sku' => $sku]);
                return response()->json(['status' => 'added']);
            }
        } else {
            $wishlist_token = $request->cookie('wishlist_token');

            if (!$wishlist_token) {
                $wishlist_token = Str::uuid()->toString();
                Cookie::queue('wishlist_token', $wishlist_token, 60 * 24 * 30); // 30 days
            }

            $wishlist = Wishlist::where('wishlist_token', $wishlist_token)->where('sku', $sku)->first();

            if ($wishlist) {
                $wishlist->delete();
                return response()->json(['status' => 'removed']);
            } else {
                Wishlist::create(['wishlist_token' => $wishlist_token, 'sku' => $sku]);
                return response()->json(['status' => 'added']);
            }
        }
    }

    public function viewWishlist(Request $request)
    {
        $wishlistItems = collect();

        if (Auth::guard('customer')->check()) {
            $wishlistItems = Wishlist::where('user_id', Auth::guard('customer')->id())->pluck('sku');
        } else {
            $token = $request->cookie('wishlist_token');
            if ($token) {
                $wishlistItems = Wishlist::where('wishlist_token', $token)->pluck('sku');
            }
        }

        $products = \App\Models\Product::whereIn('sku', $wishlistItems)->get();

        return view('wishlist', compact('products'));
    }
    public function wishlistCount(Request $request)
    {
        if (Auth::guard('customer')->check()) {
            $count = Wishlist::where('user_id', Auth::guard('customer')->id())->count();
        } else {
            $token = $request->cookie('wishlist_token');
            $count = $token ? Wishlist::where('wishlist_token', $token)->count() : 0;
        }

        return response()->json(['count' => $count]);
    }
}
