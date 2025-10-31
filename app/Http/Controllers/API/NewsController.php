<?php

namespace App\Http\Controllers\API;

use App\Categories;
use App\Http\Controllers\Controller;
use App\News;
use DB;
use Illuminate\Http\Request;
use Image;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return News::all();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|unique:news|max:255',
            'category' => 'required',
            'image' => 'required',
            'body' => 'required',
        ]);

        // Handle File Upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            // Get filename with the extension
            $filenameWithExt = $request->file('image')->getClientOriginalName();
            // Get just filename
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            // Get just ext
            $extension = $request->file('image')->getClientOriginalExtension();
            // Filename to store
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;
            // Upload Image
            // $path = $request->file('image')->storeAs('public/storage', $fileNameToStore);
            Image::make($image)->resize(800, null, function ($constraint) {$constraint->aspectRatio();})->save(public_path('storage/' . $fileNameToStore));
        } else {
            $fileNameToStore = 'noimage.jpg';
        }

        return News::create([
            'title' => $request->title,
            'category' => $request->category,
            'image' => $fileNameToStore,
            'body' => $request->body,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // for admin view
    public function show($locale, $id)
    {
        // return $news = News::findOrFail($id);
        $news = News::findOrFail($id);
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);

        return view('news.single')->with(['locale' => $locale, 'news' => $news, 'requests' => $requests]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title' => 'required|max:255',
            'category' => 'required',
            'body' => 'required',
        ]);

        $news = News::findOrFail($id);

        // Handle File Upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            // Get filename with the extension
            $filenameWithExt = $request->file('image')->getClientOriginalName();
            // Get just filename
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            // Get just ext
            $extension = $request->file('image')->getClientOriginalExtension();
            // Filename to store
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;
            // Upload Image
            // $path = $request->file('image')->storeAs('public/storage', $fileNameToStore);
            Image::make($image)->resize(800, null, function ($constraint) {$constraint->aspectRatio();})->save(public_path('storage/' . $fileNameToStore));
        } else {
            $fileNameToStore = $news->image;
        }

        $news->title = $request->title;
        $news->category = $request->category;
        $news->image = $fileNameToStore;
        $news->body = $request->body;
        $news->save();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $news = News::findOrFail($id);

        // image can only be deleted with full path
        $image = public_path() . '/storage/' . $news->image;
        if (file_exists($image)) {
            @unlink($image);
        }

        $news->delete();
        return 'News has been deleted';
    }

    public function showNewsCategory($locale, $id)
    {
        $news = News::where('category', $id)->get();
        $category = Categories::where('id', $id)->first();
        // dd($category);
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);

        return view('news.archive')->with(['locale' => $locale, 'news' => $news, 'requests' => $requests, 'category' => $category]);
    }

}
