<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

use App\Models\ShopByCat;
use App\Models\Subcategory;
use App\Models\BannerModel;
use App\Models\BlogModel;
use App\Models\Product;
use App\Models\Color;
use App\Models\Wishlist;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        return view('index');
    }
    public function aboutus(Request $request)
    {
        return view('about-us');
    }
    public function contactus(Request $request)
    {
        return view('contact-us');
    }
    public function faq(Request $request)
    {
        return view('faq');
    }
    public function howitwork(Request $request)
    {
        return view('how-it-work');
    }
    public function buildmeal(Request $request)
    {
        return view('build-meal');
    }
    public function customizemeal(Request $request)
    {
        return view('customize-meal-details');
    }
    public function edenterrace(Request $request)
    {
        return view('eden-terrace');
    }
    public function empty(Request $request)
    {
        return view('empty');
    }
    public function menu(Request $request)
    {
        return view('menu-detail');
    }
    public function ourmenu(Request $request)
    {
        return view('our-menu');

    }

    //  public function wishlist(Request $request)
    // {
    //     return view('wishlist');

    // }
public function weeklyMealPlan(Request $request)
{
    return view('weekly-meal-plan');
}


public function proteinsize(Request $request)
{
    return view('protein-size');
}
    

public function detailpage(Request $request)
{
    return view('detail-page');
}
public function veg(Request $request)
{
    return view('veg');
}

public function vegdetail(Request $request)
{
    return view('veg-detail');
}
public function fruit(Request $request)
{
    return view('fruit');
}
public function fruitdetail(Request $request)
{
    return view('fruit-detail');
}
public function nonvegprotien(Request $request)
{
    return view('non-veg-protien');
}

public function nonvegprotiendetails(Request $request)
{
    return view('non-veg-protien-details');
}

public function signup(Request $request)
{
    return view('sign-up');
}

public function select12mealplan(Request $request)
{
    return view('select-12-meal-plan');
}
public function review12mealplan(Request $request)
{
    return view('review-12-meal-plan');
}
public function edit12mealplan(Request $request)
{
    return view('edit-12-meal-plan');
}

public function payment(Request $request)
{
    return view('payment');
}
  public function proteinpacks(Request $request)
{
    return view('protein-packs');
}
public function proteinpacksdetail(Request $request)
{
    return view('protein-packs-detail');
}
public function vegandcarbpacksdetail(Request $request)
{
    return view('veg-and-carb-packs-detail');
}
public function vegandcarbpacks(Request $request)
{
    return view('veg-and-carb-packs');
}
     // ====================dashboard-pages=====================//
    
    public function dashboard(Request $request)
    {
        return view('dashboard');
    }

    public function accountdetails(Request $request)
    {
        return view('account-details');
    }

     public function addresses(Request $request)
    {
        return view('addresses');
    }

    public function order(Request $request)
    {
        return view('order');
    }
    
    public function orderdetail(Request $request)
    {
        return view('order-detail');
    }

     public function addcart(Request $request)
    {
        return view('add-cart');
    }
	 // public function login(Request $request)
  //   {
  //       return view('login');
  //   }

     public function createaccount(Request $request)
    {
        return view('create account');
    }
	 public function downloads(Request $request)
    {
        return view('downloads');
    }
	 public function subscription(Request $request)
    {
        return view('subscription');
    }
	public function termsconditions(Request $request)
    {
        return view('terms-conditions');

    }
   public function returnrefund(Request $request)
{
    return view('return-refund');
}

   public function privacypolicy(Request $request)
{
    return view('privacy-policy');
}
     public function checkout(Request $request)
    {
        return view('checkout');

    }
	 public function productdetail(Request $request)
    {
        return view('product-detail');
    }
	 public function signin(Request $request)
    {
        return view('signin');
    }
	
    
// old fun
	// public function index(Request $request)
 //    {

 //        $banners = BannerModel::all();
 //        $bellowbanners = Bellowbanner::all();
 //        $shopdetails = ShopByCat::all();
 //        $products = Product::latest()->take(10)->get();
 //        $narrival = Product::whereHas('newCollectionRel', function ($q) {
 //                $q->where('name', 'New Arrivals');
 //            })->get();
        
    

 //        return view('index', compact('banners', 'bellowbanners', 'shopdetails', 'products','narrival'));
 //    }
 // public function ourstory(Request $request)
 //    {
 //        return view('our-story');
 //    }
 //    public function blog(Request $request)
 //    {
 //        $details = BlogModel::latest()->get();
 //        return view('blog', compact('details'));
 //    }

 //    public function blogDetails($slug)
 //    {
 //        $blog = BlogModel::where('slug', $slug)->firstOrFail();
 //        $id = $blog->id;

 //        $recentBlogs = BlogModel::recentblog($id);

 //        $data = [
 //            'blog' => $blog,
 //            //'review' => $reviews,
 //            'recentblog' => $recentBlogs

 //        ];
 //        return view('blog-detail', $data);
 //    }
 //    public function contact(Request $request)
 //    {
 //        return view('contact-us');
 //    }
 //    public function gifting(Request $request)
 //    {
 //        $product = Product::where('category_id', '12')->get();
 //        return view('gifting', compact('product'));
 //    }
 //    public function thankyou($order_id)
 //    {
 //        $order = \App\Models\Order::findOrFail($order_id);
 //        $paymentResponse = session('payment_response'); // retrieve flashed data

 //        return view('thank-you', compact('order', 'paymentResponse'));
 //    }

 //    public function orderdetails(Request $request)
 //    {
 //        return view('order-details');
 //    }

 //    public function hotellinen(Request $request)
 //    {
 //        $product = Product::where('category_id', '12')->get();
 //        $product1 = Product::where('category_id', '13')->get();
 //        return view('hotel-linen', compact('product', 'product1'));
 //    }
 //    public function termscondition(Request $request)
 //    {
 //        return view('terms-and-condition');
 //    }
 //    public function privacypolicy(Request $request)
 //    {
 //        return view('privacy-policy');
 //    }
 //    public function return(Request $request)
 //    {
 //        return view('return');
 //    }
 //    public function exchange(Request $request)
 //    {
 //        return view('exchange');
 //    }
 //    public function shippingpolicy(Request $request)
 //    {
 //        return view('shipping-policy');
 //    }
 //    public function faq(Request $request)
 //    {
 //        return view('faq');
 //    }


	// end old fun


	
}



