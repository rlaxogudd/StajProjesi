<?php


namespace App\Http\Controllers;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;


class BlogController extends Controller
{


    public function submitView()
    {
        return view('submitted');
    }

    public function profileView()
    {
        return view('profile');
    }

    public function adminView()
    {
        return view('welcome');
    }

    public function blogekleView()
    {
        return view('admin.blogislemleri.blogekle');
    }


    public function blogsayfasiView()
    {
        return view('frontend.frontendlayout.frontendblogsayfasi');
    }


    public function store(Request $request)
    {

        $request->validate([
            'titlee' => 'required|string|max:255',
            'contentt' => 'required|string',
            'coverpic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $yeni_blog = new Blog();
        $yeni_blog->title = $request->titlee;
        $yeni_blog->content = $request->contentt;

        if ($request->hasFile('coverpic')) {
            $imageName = time() . '_' . $request->coverpic->getClientOriginalName();
            $request->coverpic->move(public_path('uploads/blogs'), $imageName);
            $yeni_blog->coverpic = 'uploads/blogs/' . $imageName;
        }

        $yeni_blog->save();

        return redirect()->route('bloglisteView')->with('success', 'Blog başarıyla kaydedildi');
    }


    public function bloglisteView()
    {
        $data['blogs'] = Blog::orderBy('id', 'DESC')->get();

        return view('admin.blogislemleri.blogliste', $data);
    }

    public function blogStore(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Blog::create($data);

        return redirect()->route('bloglisteView')->with('success', 'Blog kaydedildi.');
    }


    public function destroy(Blog $blog)
    {
        $blog->delete(); // Blogu veritabanından siliyo

        return response()->json(['success' => 'Blog başarıyla silindi.']);
    }


    public function blogeditleme(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'coverpic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $blog = Blog::findOrFail($id);
        if ($request->hasFile('coverpic')) {
            if ($blog->coverpic && File::exists(public_path($blog->coverpic))) {
                File::delete(public_path($blog->coverpic));
            }

            $imageName = time() . '_' . $request->coverpic->getClientOriginalName();
            $request->coverpic->move(public_path('uploads/blogs'), $imageName);
            $blog->coverpic = 'uploads/blogs/' . $imageName;
        }


        $blog->title = $request->title;
        $blog->content = $request->content;
        $blog->save();

        return response()->json(['success' => 'Blog başarıyla güncellendi.']);
    }
}
