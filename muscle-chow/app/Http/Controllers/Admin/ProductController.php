<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    /**
     * Display Listing
     */
    public function index()
    {
        $products = Product::with('category', 'subcategory')
            ->latest()
            ->get();

        return view('admin.product.index', compact('products'));
    }

    /**
     * Show Create Form
     */
    public function create()
    {
        $categories = Category::where('status', 1)->get();
        $subcategories = SubCategory::where('status', 1)->get();

        return view('admin.product.create', compact('categories', 'subcategories'));
    }
   

    /**
     * Store Product
     */
    public function store(Request $request)
    {
        $product = new Product();

        $product->category_id      = $request->category_id;
        $product->sub_category_id  = $request->sub_category_id;
        $product->meal_name     = $request->meal_name;
        $product->slug             = $request->slug;
        $product->short_description = $request->short_description;
        $product->description      = $request->description;
        $product->price            = $request->price;
        $product->sale_price       = $request->sale_price;
        $product->calories         = $request->calories;
        $product->protein          = $request->protein;
        $product->carbs            = $request->carbs;
        $product->fat              = $request->fat;
        $product->status           = $request->status;

        if ($request->hasFile('thumbnail')) {
            $image = $request->file('thumbnail');

            $filename = time() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('assets/images/products'), $filename);

            $product->thumbnail = $filename;
        }

        $product->save();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Added Successfully');
    }

    /**
     * Show Product
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('admin.product.show', compact('product'));
    }

    /**
     * Edit Form
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        $categories = Category::where('status', 1)->get();

        $subcategories = Subcategory::where('category_id', $product->category_id)->get();

        return view(
            'admin.product.edit',
            compact('product', 'categories', 'subcategories')
        );
    }

    /**
     * Update Product
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->category_id      = $request->category_id;
        $product->sub_category_id  = $request->sub_category_id;
        $product->meal_name     = $request->meal_name;
        $product->slug             = $request->slug;
        $product->short_description = $request->short_description;
        $product->description      = $request->description;
        $product->price            = $request->price;
        $product->sale_price       = $request->sale_price;
        $product->calories         = $request->calories;
        $product->protein          = $request->protein;
        $product->carbs            = $request->carbs;
        $product->fat              = $request->fat;
        // $product->status           = $request->status;

        if ($request->hasFile('thumbnail')) {
            if (
                $product->thumbnail &&
                File::exists(public_path('assets/images/products/' . $product->thumbnail))
            ) {
                File::delete(public_path('assets/images/products/' . $product->thumbnail));
            }

            $image = $request->file('thumbnail');

            $filename = time() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('uploads/products'), $filename);

            $product->thumbnail = $filename;
        }

        $product->save();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Updated Successfully');
    }

    /**
     * Delete Product
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if (
            $product->thumbnail &&
            File::exists(public_path('assets/images/products/' . $product->thumbnail))
        ) {
            File::delete(public_path('assets/images/products/' . $product->thumbnail));
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Deleted Successfully');
    }
     public function getSubCategories($id)
    {
        $subcategories = Subcategory::where('category_id', $id)
            ->where('status', 1)
            ->get();
dd($subcategories);exit();
        return response()->json($subcategories);
    }
}
