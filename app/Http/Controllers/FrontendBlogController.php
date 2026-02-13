<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use App\Models\Experience;

class FrontendBlogController extends Controller
{
    public function frontendWelcome()
    {
    //   $blogs = Blog::latest()->get();
    //   $experience = Experience::where('is_active', 1)->get();

    //   return view('frontend.frontendlayout.frontendwelcome', compact('blogs', 'experience'));


        $data['blogs'] = Blog::latest()->get();
        $data['experience'] = Experience::where('is_active', 1)->get();

        return view('frontend.frontendlayout.frontendwelcome', $data);
  }

    public function frontendBlogDetail($id)
    {
        $blogdata['blog']  = Blog::findOrFail($id);
        return view('frontend.frontendlayout.frontendblogsayfasi', $blogdata);
    }

}
