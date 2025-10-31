<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\PropertiesToBuy as Property;
// import the Intervention Image Manager Class
use Illuminate\Http\Request;
use Intervention\Image\ImageManagerStatic as Image;

class PropertiesToBuy extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // return Property::latest()->paginate(10);
        return Property::all();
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
            'type' => 'required',
            'image' => 'required',
            'description' => 'required',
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
            Image::make($image)->resize(500, null, function ($constraint) {$constraint->aspectRatio();})->save(public_path('storage/' . $fileNameToStore));
        } else {
            $fileNameToStore = 'noimage.jpg';
        }

        return Property::create([
            'type' => $request->type,
            'image' => $fileNameToStore,
            'description' => $request->description,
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
        return $property = Property::findOrFail($id);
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
            'type' => 'required',
            'image' => 'required',
            'description' => 'required',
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
            Image::make($image)->resize(500, null, function ($constraint) {$constraint->aspectRatio();})->save(public_path('storage/' . $fileNameToStore));
        } else {
            // If user did not attach image file, set value from v-model so that not to lose existing image
            $fileNameToStore = $request->image;
        }

        $property = Property::findOrFail($id);
        $property->type = $request->type;
        $property->image = $fileNameToStore;
        $property->description = $request->description;
        $property->save();

        return ['messages' => 'Your property has been updated!'];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $property = Property::findOrFail($id);
        // image can only be deleted with full path
        $image = public_path() . '/storage/' . $property->image;
        if (file_exists($image)) {
            @unlink($image);
        }
        $property->delete();
        return 'Property has been deleted';
    }
}
