<?php

namespace App\Http\Controllers;

use App\Favourite;
use App\Post;
use Auth;
use Illuminate\Http\Request;

class PropertiesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function sold($locale, Request $request, $id)
    {
        // return [$locale, $id, $request];
        $post = Post::findOrFail($id);

        if (Auth::user()->name == $post->post_owner) {
            $post->soldout_post = 1;
            $post->save();
            return redirect("$locale/user/sell/page")->with('success', 'The property has been updated!');
        } else {
            abort(403, 'Unauthorized action.');
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        $post = Post::findOrFail($id);

        if (Auth::user()->name == $post->post_owner || Auth::user()->is_admin == 1) {
            Favourite::where('post_id', $post->id)->delete();
            $post->delete();
        } else {
            abort(403, 'Unauthorized action.');
        }

        return redirect("$locale/user/sell/page")->with('success', 'The property has deleted!');
    }
}
