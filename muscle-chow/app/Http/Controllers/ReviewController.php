<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        // dd($product->id);exit();
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:1000',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
        ]);
        // var_dump($product);exit();
        // $product->reviews()->create($validated);
        //above line is eqivalent to
        // $validated['product_id'] = $product->id;
        // Review::create($validated);

        Review::create([
            'product_id' => $product->id,
            'rating' => $request->rating,
            'review' => $request->review,
            'name' => $request->name,
            'email' => $request->email,
        ]);


        return back()->with('success', 'Thank you for your review!');
    }
}
