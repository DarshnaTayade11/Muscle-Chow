<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;


use Illuminate\Support\Facades\DB;
use App\Helper\ImageHelper;
use File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;

use App\Models\BlogModel;
use App\Models\ReviewBlogModel;

class BlogControllers extends Controller
{

    public function ViewAddBlog(Request $request)
    {
        $blogdetails = BlogModel::All();
        return view('admin.Blog.addBlog', compact('blogdetails', 'blogdetails'));
    }


    public function addBlog(Request $request)
    {

        $rules = array(
            'heading' => 'required',
            'content' => 'required',
            'date' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|dimensions:min_width=1300,min_height=600,max_width=1400,max_height=650|max:1500',

        );
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator)->withInput();
        } else {
            $imageHelper = new ImageHelper(); // or inject it if bound to service container

            if ($request->hasFile('image')) {
                $file = $request->file('image');

                // Use the helper function
                $filename = $imageHelper->resizeAndSaveImage(
                    $file,
                    null,
                    'assets/images/blog/',
                    'blog',
                    1300,
                    600
                );
            }

            $model = new BlogModel;
            if (isset($filename)) {
                $model->image = $filename;
            }
            $model->slug = BlogModel::createSlug($request->input('heading'));
            $model->heading = $request->input('heading');
            $model->date = $request->input('date');
            $model->conclusion = $request->input('conclusion');

            $model->content1 = str_replace(['<p>', '</p>', '<div>', '</div>'], ['', '<br>'], $request->input('content'));
            //  $model->content1 = $request->input('content');

            $model->name = $request->input('name');



            $model->save();
            return redirect('admin/ViewAddBlog')->with('status', 'Data Added');
        }
    }


    public function updateBlog($id)
    {
        $data = BlogModel::find($id);
        return view('admin.Blog.updateBlog', compact('data'));
    }

    public function updatedBlog(Request $request, $id)
    {
        //dd($request);exit();
        $obj = BlogModel::find($id);


        if (null !== ($request->file('image'))) {
            $rules = array(

                'image' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|dimensions:min_width=1300,min_height=600,max_width=1400,max_height=650|max:1500',

            );
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return Redirect::back()->withErrors($validator)->withInput();
            } else {
                $image_name = $obj->image;

                $image_path = 'public/assets/images/blog/' . $image_name;

                if (file_exists($image_path)) {
                    unlink($image_path);
                }
                $file = $request->file('image');

                $imageHelper = new ImageHelper();
                $image_name = $obj->image;

                $filename = $imageHelper->resizeAndSaveImage(
                    $file,
                    $image_name,                    // pass old image name
                    'assets/images/blog/',
                    'blog',
                    1300,
                    600
                );
                $obj->image = $filename;
            }
        }
        $obj->slug = BlogModel::createSlug($request->input('heading'), $id);
        $obj->heading = $request->input('heading');
        $obj->conclusion = $request->input('conclusion');
        $obj->date = $request->input('date');

        $obj->content1 = str_replace(['<p>', '</p>', '<div>', '</div>'], ['', '<br>'], $request->input('content'));
        $obj->name = $request->input('name');



        $result = $obj->save();
        return redirect('admin/ViewAddBlog')->with('status', 'Updated Successfully.');
        //}

    }
    function removeFontStyles($html)
    {
        // 1. Remove all inline styles (like style="color:red;", style='font-size:12px')
        $html = preg_replace('/\s*style=("|\')(.*?)("|\')/i', '', $html);

        // 2. Remove tags used only for styling (like <font>, <span>)
        $html = preg_replace('/<\/?(font|span)[^>]*>/i', '', $html);



        // 4. Clean attributes from allowed tags (like <b>, <table>, <td>, etc.)
        $html = preg_replace_callback('/<(b|strong|br|ul|ol|li|table|thead|tbody|tr|th|td)\b[^>]*>/i', function ($matches) {
            return "<" . strtolower($matches[1]) . ">";
        }, $html);

        // 5. Remove all other disallowed tags (everything except below)
        $allowed = '<br><b><strong><ul><ol><li><table><thead><tbody><tr><th><td>';
        $html = strip_tags($html, $allowed);
        $html = str_replace('<table>', '<table border="1">', $html);
        // 6. Return trimmed output
        return trim($html);
    }

    public function deleteBlog($id)
    {
        $blogdetails = BlogModel::find($id);

        $image_name = $blogdetails->image;

        $image_path = public_path('images/blog/' . $image_name);
        //
        if (file_exists($image_path)) {
            unlink($image_path);
        }

        BlogModel::find($id)->delete();

        return redirect('admin/ViewAddBlog')->with('status', 'Deleted Successfully.');
    }
    public function BlogDetailsView($slug)
    {
        $blogData = BlogModel::where('slug', $slug)->first();
        if (!$blogData) {
            abort(404); // Return 404 if no blog is found
        }
        $id = $blogData->id;
        // $reviews = ReviewBlogModel::where('blog_id', $id)->get();
        $recentBlogs = BlogModel::recentblog($id);

        $title = $blogData->title;
        $keywords = $blogData->keyword;
        $description = $blogData->description;

        $data = [
            'blogData' => $blogData,
            //'review' => $reviews,
            'recentblog' => $recentBlogs,
            'title' => $title,
            'keywords' => $keywords,
            'description' => $description
        ];

        return view('blog-details', $data);
    }
    // public function BlogDetailsView($slug)
    // {
    //     $blogData = BlogModel::where('slug', $slug)->first();
    //     if (!$blogData) {
    //         abort(404); // Return 404 if no blog is found
    //     }
    //     $id = $blogData->id;
    //     $reviews = ReviewBlogModel::where('blog_id', $id)->get();
    //     $recentBlogs = BlogModel::recentblog($id);

    //     $title = $blogData->title;
    //     $keywords = $blogData->keyword;
    //     $description = $blogData->description;

    //     $data = [
    //         'blogData' => $blogData,
    //         'review' => $reviews,
    //         'recentblog' => $recentBlogs,
    //         'title' => $title,
    //         'keywords' => $keywords,
    //         'description' => $description
    //     ];

    //     return view('BlogDetails', $data);
    // }

    // public function addReview(Request $request)
    // {
    //     $model = new ReviewBlogModel;
    //     $bid = $request->input('blog_id');
    //     $model->blog_id = $bid;
    //     //    $blogdetails = BlogModel::where('id', $bid)->first();

    //     //     $model->blog_heading = $blogdetails->heading;


    //     $model->name = $request->input('name');
    //     $model->email = $request->input('email');
    //     $model->message = $request->input('message');


    //     $query = $model->save();


    //     if ($query) {
    //         // $data = BlogModel::where('id', $bid)->find();
    //         $review = ReviewBlogModel::where('blog_id', $bid)->get();
    //     }
    //     //return redirect('/BlogDetails')->with('status', 'Message sent successfully');
    //     return back();
    //     //return view('BlogDetails', compact('data', 'review'));
    // }


    // public function ViewBlogReview(Request $request)
    // {
    //     // $rdetails = ReviewBlogModel::All();
    //     // return view('admin.Blog.ReviewBlog', compact('rdetails', 'rdetails'));
    //     $rdetails = ReviewBlogModel::join('blog', 'blog_review.blog_id', '=', 'blog.id')
    //         ->select('blog_review.*', 'blog.*', 'blog_review.id as id');



    //     $rdetails = $rdetails->get();
    //     // dd($rdetails);exit;
    //     return view('admin.Blog.ReviewBlog', compact('rdetails', 'rdetails'));
    // }
    // public function updateBlogReview($id)
    // {
    //     $rdetails = ReviewBlogModel::find($id);
    //     return view('admin.Blog.updateReviewB', compact('rdetails'));
    // }

    // public function updatedBlogReview(Request $request, $id)
    // {
    //     //dd($request);exit();
    //     $obj = BlogModel::find($id);
    // }
    // public function deleteBlogReview($id)
    // {

    //     ReviewBlogModel::find($id)->delete();
    //     return redirect('admin/ViewBlogReview')->with('status', 'Deleted Successfully.');
    // }
}
