<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Slide;
// import the Intervention Image Manager Class
use Illuminate\Http\Request;
use Intervention\Image\ImageManagerStatic as Image;

class SlidesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // return Slide::latest()->paginate(10);
        return Slide::all();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validation_rules = [
            'type' => 'required',
            'image' => '',
            'video' => '',
        ];
        if ($request->type == 'Image Slide') {
            $validation_rules['image'] = 'required';
        }
        if ($request->type == 'Video Slide') {
            $validation_rules['video'] = 'required';
        }

        $this->validate($request, $validation_rules);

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
            Image::make($image)->resize(300, 205, function ($constraint) {$constraint->aspectRatio();})->save(public_path('storage/' . $fileNameToStore));
        } else {
            $fileNameToStore = '';
        }

        return Slide::create([
            'type' => $request->type,
            'image' => $fileNameToStore,
            'video' => $request->video,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return $slide = Slide::findOrFail($id);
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
        $validation_rules = [
            'type' => 'required',
            'image' => '',
            'video' => '',
        ];
        if ($request->type == 'Image Slide') {
            $validation_rules['image'] = 'required';
        }
        if ($request->type == 'Video Slide') {
            $validation_rules['video'] = 'required';
        }

        $this->validate($request, $validation_rules);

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
            Image::make($image)->resize(300, 205, function ($constraint) {$constraint->aspectRatio();})->save(public_path('storage/' . $fileNameToStore));
        } else {
            // If user did not attach image file, set value from v-model so that not to lose existing image
            $fileNameToStore = $request->image;
        }

        $slide = Slide::findOrFail($id);
        $slide->type = $request->type;
        $slide->image = $fileNameToStore;
        $slide->video = $request->video;
        $slide->save();

        return ['messages' => 'Your slide has been updated!'];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $slide = Slide::findOrFail($id);
        // image can only be deleted with full path
        $image = public_path() . '/storage/' . $slide->image;
        if (file_exists($image)) {
            @unlink($image);
        }
        $slide->delete();
        return 'Slide has been deleted';
    }
}
