<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;
use App\Models\BannerModel;
use App\Models\Bellowbanner;
use App\Models\ShopByCat;


use Illuminate\Support\Str;
use App\Helper\ImageHelper;


class BannerController extends Controller
{
    public function view()
    {
        $bannerdetails = BannerModel::all();
        return view('admin.Banners.banners', compact('bannerdetails'));
    }


    public function updateBanner(Request $request, $id)
    {
        $banner = BannerModel::find($id);

        if (!$banner) {
            return redirect()->back()->with('error', 'Banner not found!');
        }

        // Validate input
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // max = 2MB
        ]);

        $banner->title = $request->title;
        $banner->subtitle = $request->subtitle;

        $imageHelper = new ImageHelper(); // or inject it if bound to service container

        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');

            // Use the helper function
            $filename = $imageHelper->resizeAndSaveImage(
                $file,
                $banner->banner ?? null,
                'assets/images/slider/',
                'banner',
                1890,
                1580
            );

            $banner->banner = $filename;
        }

        $banner->save();

        return redirect('admin/banners')->with('status', 'Banner image updated successfully for ' . $banner->title);
    }

    public function edit($id)
    {
        // $bannerdetails = BannerModel::find($id);
        $bannerdetails = BannerModel::where('bannerId', $id)->firstOrFail();

        if (!$bannerdetails) {
            return redirect()->route('banners')->with('error', 'Banner not found!');
        }

        return view('admin.Banners.updatebanner', compact('bannerdetails'));
    }
    //----------------Bellow Banner Section----------------------------------------------------------------
    public function Bellow()
    {
        $bannerdetails = Bellowbanner::all();

        return view('admin.Banners.bellowbanners', compact('bannerdetails'));
    }

    public function editBellow($id)
    {
        $bannerdetails = Bellowbanner::findOrFail($id);

        return view('admin.Banners.updatebellowbanner', compact('bannerdetails'));
    }

    public function update(Request $request, $id)
    {
        $bellowbdata = Bellowbanner::findOrFail($id);

        // Validate
        $validated = $request->validate([
            'title1' => 'required|string|max:255',
            'title2' => 'required|string|max:255',
            'title3' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'image1' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'image2' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'image3' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'

        ]);

        // Update fields
        $bellowbdata->title1 = $validated['title1'];
        $bellowbdata->title2 = $validated['title2'];
        $bellowbdata->title3 = $validated['title3'];
        $bellowbdata->subtitle = $validated['subtitle'];
        $imageHelper = new ImageHelper();
        for ($i = 1; $i <= 3; $i++) {
            $field = 'image' . $i;

            if ($request->hasFile($field)) {
                $file = $request->file($field);

                // Set width and height conditionally
                if ($field === 'image1') {
                    $width = 1058;
                    $height = 1194;
                } else {
                    $width = 1056;
                    $height = 575;
                }

                // Call the helper
                $filename = $imageHelper->resizeAndSaveImage(
                    $file,
                    $bellowbdata->$field ?? null,
                    'assets/images/collections/',
                    'bellowbdata_' . $i,
                    $width,
                    $height
                );

                // Save filename to the DB
                $bellowbdata->$field = $filename;
            }
        }


        $bellowbdata->save();

        return redirect()->route('admin.bellowbanner')->with('status', 'Data updated successfully.');
    }
    //---------------------------------Shop by Category-----------------------------------------------------------
    public function shopbycat()
    {
        $details = ShopByCat::all();
        return view('admin.Banners.shopbycat', compact('details'));
    }


    public function updateshopbycat(Request $request, $id)
    {
        $banner = ShopByCat::find($id);

        if (!$banner) {
            return redirect()->back()->with('error', 'Image not found!');
        }

        // Validate input
        $request->validate([
          
            'shop_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // max = 2MB
        ]);

     
        $imageHelper = new ImageHelper(); // or inject it if bound to service container

        if ($request->hasFile('shop_image')) {
            $file = $request->file('shop_image');

            // Use the helper function
            $filename = $imageHelper->resizeAndSaveImage(
                $file,
                $banner->image ?? null,
                'assets/images/collections/',
                'banner',
                400,
                400
            );

            $banner->image = $filename;
        }

        $banner->save();

        return redirect('admin/shopbycat')->with('status', 'Banner image updated successfully for ' . $banner->title);
    }

    public function editshopbycat($id)
    {
        // $bannerdetails = ShopByCat::find($id);
        $details = ShopByCat::where('title', $id)->firstOrFail();

        if (!$details) {
            return redirect()->route('shopbycat')->with('error', 'Image not found!');
        }

        return view('admin.Banners.updateshopbycat', compact('details'));
    }
}
