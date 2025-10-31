<?php

namespace App\Http\Controllers;

use App\Credit;
use App\Favourite;
use App\Http\Requests\creditRequest;
use App\Http\Requests\editPostRequest;
use App\Http\Requests\postUploadRequest;
use App\Http\Requests\userLoginRequest;
use App\Http\Requests\userRegisterRequest;
use App\Post;
use App\User;
use DB;
use Exception;
use Illuminate\Http\Request;

class myanmarController extends Controller
{
    public function MyanmarIndex()
    {
        $post = Post::all();
        $count = 0;
        $specialPost = Post::where(['specialPost' => 'Yes', 'soldout_post' => 0, 'contract_type' => 'Sell'])->orderByRaw('RAND()')->limit(9)->get();

        $specialRent = Post::where(['specialPost' => 'Yes', 'soldout_post' => 0, 'contract_type' => 'Rent'])->orderByRaw('RAND()')->limit(9)->get();

        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);

        $agents = User::where(['is_admin' => 0])->orderByRaw('RAND()')->limit(20)->get();

        return view('myanmar/MyanmarWelcome')->with(['posts' => $post, 'count' => $count, 'specialPost' => $specialPost, 'specialRent' => $specialRent, 'requests' => $requests, 'agents' => $agents]);
    }

    public function MyanmarShowSellPage()
    {
        $post = Post::where(['specialPost' => 'No', 'contract_type' => 'Sell', 'soldout_post' => 0])->orderByRaw('RAND()')->paginate(10);
        $specialPost = Post::where(['specialPost' => 'Yes', 'contract_type' => 'Sell', 'soldout_post' => 0])->orderByRaw('RAND()')->paginate(100);
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('myanmar/MyanmarSellPage')->with(['posts' => $post, 'specialPost' => $specialPost, 'requests' => $requests]);
    }

    public function MyanmarSellPage(Request $request)
    {
        $realRegion = $request->region;
        $realTownship = $request->township;
        $price = $request->price;
        $type = $request->type;
        $post = Post::where('contract_type', 'Sell')->get();
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);

        if ($price == '100-300') {
            $data = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [100, 300])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [100, 300])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/sell/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္ သိန္း ၁၀၀ မှ ၃၀၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '300-600') {
            $data = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [300, 600])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [300, 600])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/sell/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္ သိန္း ၃၀၀ မှ ၆၀၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '600-1000') {
            $data = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [600, 1000])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [600, 1000])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/sell/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္ သိန္း ၆၀၀ မှ ၁၀၀၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '1000-2000') {
            $data = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [1000, 2000])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [1000, 2000])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/sell/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္ သိန္း ၁၀၀၀ မှ ၂၀၀၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '2000-3000') {
            $data = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [2000, 3000])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [2000, 3000])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/sell/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္ သိန္း ၂၀၀၀ မှ ၃၀၀၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '3000-6000') {
            $data = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [3000, 6000])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [3000, 6000])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/sell/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္သိန္း ၃၀၀၀ မွ ၆၀၀၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '6000-10000') {
            $data = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [6000, 10000])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [6000, 10000])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/sell/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္သိန္း ၆၀၀၀ မွ ၁၀,၀၀၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '10000-15000') {
            $data = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [10000, 15000])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [10000, 15000])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/sell/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္သိန္း ၁၀,၀၀၀ မွ ၁၅,၀၀၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '15000-20000') {
            $data = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [15000, 20000])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [15000, 20000])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/sell/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္သိန္း ၁၅,၀၀၀ မွ ၂၀,၀၀၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '20000-25000') {
            $data = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [20000, 25000])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [20000, 25000])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/sell/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္သိန္း ၂၀,၀၀၀ မွ ၂၅,၀၀၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '25000-30000') {
            $data = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [25000, 30000])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [25000, 30000])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/sell/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္သိန္း ၂၅,၀၀၀ မွ ၃၀,၀၀၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '30000') {
            $data = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [30000, 999999999])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Sell', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [30000, 999999999])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/sell/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္သိန္း ၃၀,၀၀၀ အထက္', 'requests' => $requests]);

        }
    }

    public function MyanmarPostDetail($id, Request $request)
    {
        $count = 0;
        $post = Post::find($id);
        $post->views += 1;
        $postDetails = DB::select("SELECT * FROM posts WHERE id=?", [$id]);

        foreach ($postDetails as $postDetail) {
            $agentNameForRelatedPosts = $postDetail->post_owner;
            $agentTownshipForRelatedPosts = $postDetail->township;
            $agentRegionForRelatedPosts = $post->region;
        }

        $relatedPosts = Post::where(['post_owner' => $agentNameForRelatedPosts, 'township' => $agentTownshipForRelatedPosts, 'region' => $agentRegionForRelatedPosts, 'contract_type' => 'Sell'])->orderByRaw('RAND()')->get();
        $relatedRentPosts = Post::where(['post_owner' => $agentNameForRelatedPosts, 'township' => $agentTownshipForRelatedPosts, 'region' => $agentRegionForRelatedPosts, 'contract_type' => 'Rent'])->orderByRaw('RAND()')->get();
        $nameOfRelatedRentPosts = Post::where(['post_owner' => $agentNameForRelatedPosts, 'township' => $agentTownshipForRelatedPosts, 'region' => $agentRegionForRelatedPosts, 'contract_type' => 'Rent'])->orderByRaw('RAND()')->limit(1)->get();

        //This successfully took agent's name
        $agentDetailForRelatedPosts = DB::select("SELECT id, name FROM users WHERE name=?", [$agentNameForRelatedPosts]);

        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $post->save();

        $sell = $request->sell;
        $rent = $request->rent;

        echo $sell;

        if (session('username') !== null) {
            $name = session('username');
            $userDetails = User::where('name', $name)->first();
            $favourites = DB::select("SELECT * FROM favourites WHERE user_id=? AND post_id=?", [$userDetails->id, $id]);

            return view('myanmar/MyanmarPostDetail')->with(['postDetails' => $postDetails, 'count' => $count, 'requests' => $requests, 'favourites' => $favourites, 'relatedPosts' => $relatedPosts, 'agentNameForRelatedPosts' => $agentNameForRelatedPosts, 'agentDetailForRelatedPosts' => $agentDetailForRelatedPosts, 'relatedPosts' => $relatedPosts, 'relatedRentPosts' => $relatedRentPosts, 'nameOfRelatedRentPosts' => $nameOfRelatedRentPosts]);
        }

        return view('myanmar/MyanmarPostDetail')->with(['postDetails' => $postDetails, 'count' => $count, 'requests' => $requests, 'relatedPosts' => $relatedPosts, 'agentNameForRelatedPosts' => $agentNameForRelatedPosts, 'agentDetailForRelatedPosts' => $agentDetailForRelatedPosts, 'relatedPosts' => $relatedPosts, 'relatedRentPosts' => $relatedRentPosts, 'nameOfRelatedRentPosts' => $nameOfRelatedRentPosts]);
    }

    public function MyanmarPostOut($id, Request $request)
    {
        $count = 0;
        $sell = $request->sell;
        $rent = $request->rent;
        $post = Post::find($id);
        $postDetails = DB::select("SELECT * FROM posts WHERE id=?", [$id]);
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $posts = Post::all();
        $specialPost = Post::where(['specialPost' => 'Yes'])->orderByRaw('RAND()')->get();

        if ($sell) {
            $post->soldout_post = $sell; // 1
            $post->save();
            return redirect('/myanmar')->with(['requests' => $requests, 'posts' => $posts, 'specialPost' => $specialPost, 'count' => $count]);
        }

        if ($rent) {
            $post->soldout_post = $rent; // 2
            $post->save();
            return redirect('/myanmar')->with(['requests' => $requests, 'posts' => $posts, 'specialPost' => $specialPost, 'count' => $count]);
        }

        return view('myanmar/MyanmarPostDetail')->with(['postDetails' => $postDetails, 'count' => $count, 'requests' => $requests]);
    }

    public function MyanmarShowEditPage($id)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $specificData = Post::where(['id' => $id])->get();
        return view('myanmar/MyanmarEditPost')->with(['requests' => $requests, 'specificData' => $specificData]);
    }

    public function MyanmarEditPost(editPostRequest $request, $id)
    {
        $adName = $request->title;
        $contractType = $request->contractType;
        $type = $request->type;
        $price = $request->price;
        $bedroom = $request->bedroom;
        $bathroom = $request->bathroom;
        $region = $request->region;
        $township = $request->township;
        $phone = $request->phone;
        $specialPost = $request->specialPost;
        $description = $request->description;
        $name = session('username');
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $postDetails = DB::select("SELECT * FROM posts WHERE id=?", [$id]);
        $specificData = Post::where(['id' => $id])->get();
        $sPosts = Post::where(['id' => $id])->get();
        $sUsers = User::where(['name' => $name])->get();

        $files = $request->file('file');
        $fileAry = array();
        if (!is_null($files)) {
            foreach ($files as $file) {
                $fileName = uniqid() . "_" . $file->getClientOriginalName();
                array_push($fileAry, $fileName);
                $file->move(public_path() . "/storage/", $fileName);
            }
        } else {
            $fileAry = null;
        }

        if ($files == null && $region == null && $township == null) {
            if ($specialPost == "Yes") {
                foreach ($sPosts as $sp) {
                    if ($sp->specialPost == "Yes") {
                        $post = Post::find($id);
                        $post->title = $adName;
                        $post->contract_type = $contractType;
                        $post->type = $type;
                        $post->price = $price;
                        $post->bedroom = $bedroom;
                        $post->bathroom = $bathroom;
                        $post->phone = $phone;
                        $post->specialPost = "Yes";
                        $post->description = $description;

                        $post->save();
                        return redirect('/myanmar/user/post/detail/page/' . $id)->with(['postDetails' => $postDetails, 'requests' => $requests, 'specificData' => $specificData]);

                    } else {
                        foreach ($sUsers as $su) {
                            if ($su->credit_points < 15000) {
                                return redirect('user/post/edit/page/' . $id)->with(['noSpecialPost' => 'Not enough Credit Points for Special Post. Buy More Credit Points.', 'requests' => $requests]);
                            } else {
                                $post = Post::find($id);
                                $post->title = $adName;
                                $post->contract_type = $contractType;
                                $post->type = $type;
                                $post->price = $price;
                                $post->bedroom = $bedroom;
                                $post->bathroom = $bathroom;
                                $post->phone = $phone;
                                $post->specialPost = "Yes";
                                $post->description = $description;

                                $post->save();

                                User::where('name', $name)->update(array('credit_points' => DB::raw('credit_points-15000')));

                                return redirect('/myanmar/user/post/detail/page/' . $id)->with(['postDetails' => $postDetails, 'requests' => $requests, 'specificData' => $specificData]);
                            }
                        }

                    }
                }

            } else if ($specialPost == "No") {
                $post = Post::find($id);
                $post->title = $adName;
                $post->contract_type = $contractType;
                $post->type = $type;
                $post->price = $price;
                $post->bedroom = $bedroom;
                $post->bathroom = $bathroom;
                $post->phone = $phone;
                $post->specialPost = "No";
                $post->description = $description;

                $post->save();

                return redirect('/myanmar/user/post/detail/page/' . $id)->with(['postDetails' => $postDetails, 'requests' => $requests, 'specificData' => $specificData]);
            }

        } else if ($files == null) {
            if ($specialPost == "Yes") {
                foreach ($sPosts as $sp) {
                    if ($sp->specialPost == "Yes") {
                        $post = Post::find($id);
                        $post->title = $adName;
                        $post->contract_type = $contractType;
                        $post->type = $type;
                        $post->price = $price;
                        $post->bedroom = $bedroom;
                        $post->bathroom = $bathroom;
                        $post->region = $region;
                        $post->township = $township;
                        $post->phone = $phone;
                        $post->specialPost = "Yes";
                        $post->description = $description;

                        $post->save();
                        return redirect('/myanmar/user/post/detail/page/' . $id)->with(['postDetails' => $postDetails, 'requests' => $requests, 'specificData' => $specificData]);

                    } else {
                        foreach ($sUsers as $su) {
                            if ($su->credit_points < 15000) {
                                return redirect('/myanmar/user/post/edit/page/' . $id)->with(['noSpecialPost' => 'Not enough Credit Points for Special Post. Buy More Credit Points.', 'requests' => $requests]);
                            } else {
                                $post = Post::find($id);
                                $post->title = $adName;
                                $post->contract_type = $contractType;
                                $post->type = $type;
                                $post->price = $price;
                                $post->bedroom = $bedroom;
                                $post->bathroom = $bathroom;
                                $post->region = $region;
                                $post->township = $township;
                                $post->phone = $phone;
                                $post->specialPost = "Yes";
                                $post->description = $description;

                                $post->save();

                                User::where('name', $name)->update(array('credit_points' => DB::raw('credit_points-15000')));

                                return redirect('/myanmar/user/post/detail/page/' . $id)->with(['postDetails' => $postDetails, 'requests' => $requests, 'specificData' => $specificData]);
                            }
                        }

                    }
                }

            } else if ($specialPost == "No") {
                $post = Post::find($id);
                $post->title = $adName;
                $post->contract_type = $contractType;
                $post->type = $type;
                $post->price = $price;
                $post->bedroom = $bedroom;
                $post->bathroom = $bathroom;
                $post->region = $region;
                $post->township = $township;
                $post->phone = $phone;
                $post->specialPost = "No";
                $post->description = $description;

                $post->save();

                return redirect('/myanmar/user/post/detail/page/' . $id)->with(['postDetails' => $postDetails, 'requests' => $requests, 'specificData' => $specificData]);
            }

        } else if ($region == null && $township == null) {

            if ($specialPost == "Yes") {
                foreach ($sPosts as $sp) {
                    if ($sp->specialPost == "Yes") {
                        $post = Post::find($id);
                        $post->title = $adName;
                        $post->contract_type = $contractType;
                        $post->type = $type;
                        $post->price = $price;
                        $post->bedroom = $bedroom;
                        $post->bathroom = $bathroom;
                        $post->imgs = serialize($fileAry);
                        $post->phone = $phone;
                        $post->specialPost = "Yes";
                        $post->description = $description;

                        $post->save();
                        return redirect('/myanmar/user/post/detail/page/' . $id)->with(['postDetails' => $postDetails, 'requests' => $requests, 'specificData' => $specificData]);

                    } else {
                        foreach ($sUsers as $su) {
                            if ($su->credit_points < 15000) {
                                return redirect('/myanmar/user/post/edit/page/' . $id)->with(['noSpecialPost' => 'Not enough Credit Points for Special Post. Buy More Credit Points.', 'requests' => $requests]);
                            } else {
                                $post = Post::find($id);
                                $post->title = $adName;
                                $post->contract_type = $contractType;
                                $post->type = $type;
                                $post->price = $price;
                                $post->bedroom = $bedroom;
                                $post->bathroom = $bathroom;
                                $post->imgs = serialize($fileAry);
                                $post->phone = $phone;
                                $post->specialPost = "Yes";
                                $post->description = $description;

                                $post->save();

                                User::where('name', $name)->update(array('credit_points' => DB::raw('credit_points-15000')));

                                return redirect('/myanmar/user/post/detail/page/' . $id)->with(['postDetails' => $postDetails, 'requests' => $requests, 'specificData' => $specificData]);
                            }
                        }

                    }
                }

            } else if ($specialPost == "No") {
                $post = Post::find($id);
                $post->title = $adName;
                $post->contract_type = $contractType;
                $post->type = $type;
                $post->price = $price;
                $post->bedroom = $bedroom;
                $post->bathroom = $bathroom;
                $post->imgs = serialize($fileAry);
                $post->phone = $phone;
                $post->specialPost = "No";
                $post->description = $description;

                $post->save();

                return redirect('/myanmar/user/post/detail/page/' . $id)->with(['postDetails' => $postDetails, 'requests' => $requests, 'specificData' => $specificData]);
            }

        } else {
            if ($specialPost == "Yes") {
                foreach ($sPosts as $sp) {
                    if ($sp->specialPost == "Yes") {
                        $post = Post::find($id);
                        $post->title = $adName;
                        $post->contract_type = $contractType;
                        $post->type = $type;
                        $post->price = $price;
                        $post->bedroom = $bedroom;
                        $post->bathroom = $bathroom;
                        $post->region = $region;
                        $post->township = $township;
                        $post->imgs = serialize($fileAry);
                        $post->phone = $phone;
                        $post->specialPost = "Yes";
                        $post->description = $description;

                        $post->save();
                        return redirect('/myanmar/user/post/detail/page/' . $id)->with(['postDetails' => $postDetails, 'requests' => $requests, 'specificData' => $specificData]);

                    } else {
                        foreach ($sUsers as $su) {
                            if ($su->credit_points < 15000) {
                                return redirect('/myanmar/user/post/edit/page/' . $id)->with(['noSpecialPost' => 'Not enough Credit Points for Special Post. Buy More Credit Points.', 'requests' => $requests]);
                            } else {
                                $post = Post::find($id);
                                $post->title = $adName;
                                $post->contract_type = $contractType;
                                $post->type = $type;
                                $post->price = $price;
                                $post->bedroom = $bedroom;
                                $post->bathroom = $bathroom;
                                $post->region = $region;
                                $post->township = $township;
                                $post->imgs = serialize($fileAry);
                                $post->phone = $phone;
                                $post->specialPost = "Yes";
                                $post->description = $description;

                                $post->save();

                                User::where('name', $name)->update(array('credit_points' => DB::raw('credit_points-15000')));

                                return redirect('/myanmar/user/post/detail/page/' . $id)->with(['postDetails' => $postDetails, 'requests' => $requests, 'specificData' => $specificData]);
                            }
                        }

                    }
                }

            } else if ($specialPost == "No") {
                $post = Post::find($id);
                $post->title = $adName;
                $post->contract_type = $contractType;
                $post->type = $type;
                $post->price = $price;
                $post->bedroom = $bedroom;
                $post->bathroom = $bathroom;
                $post->region = $region;
                $post->township = $township;
                $post->imgs = serialize($fileAry);
                $post->phone = $phone;
                $post->specialPost = "No";
                $post->description = $description;

                $post->save();

                return redirect('/myanmar/user/post/detail/page/' . $id)->with(['postDetails' => $postDetails, 'requests' => $requests, 'specificData' => $specificData]);
            }

        }

        return redirect('/myanmar/user/post/detail/page/' . $id)->with(['postDetails' => $postDetails, 'requests' => $requests, 'specificData' => $specificData]);
    }

    public function MyanmarShowRentPage()
    {
        $post = Post::where(['specialPost' => 'No', 'contract_type' => 'Rent', 'soldout_post' => 0])->orderByRaw('RAND()')->paginate(10);
        $specialPost = Post::where(['specialPost' => 'Yes', 'contract_type' => 'Rent', 'soldout_post' => 0])->orderByRaw('RAND()')->paginate(100);
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('myanmar/MyanmarRentPage')->with(['posts' => $post, 'specialPost' => $specialPost, 'requests' => $requests]);
    }

    public function MyanmarRentPage(Request $request)
    {
        $realRegion = $request->region;
        $realTownship = $request->township;
        $price = $request->price;
        $type = $request->type;
        $post = Post::where('contract_type', 'Rent')->get();
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);

        if ($price == '1-3') {
            $data = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [1, 3])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [1, 3])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/rent/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္ ၁ သိန္း မှ ၃ သိန္းအတြင္း', 'requests' => $requests]);

        } else if ($price == '3-6') {
            $data = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [3, 6])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [3, 6])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/rent/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္ ၃ သိန္း မှ ၆ သိန္းအတြင္း', 'requests' => $requests]);

        } else if ($price == '6-10') {
            $data = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [6, 10])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [6, 10])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/rent/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္ ၆ သိန္း မှ ၁၀ သိန္းအတြင္း', 'requests' => $requests]);

        } else if ($price == '10-20') {
            $data = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [10, 20])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [10, 20])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/rent/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္ ၁၀ သိန္း မှ ၂၀ သိန္းအတြင္း', 'requests' => $requests]);

        } else if ($price == '20-30') {
            $data = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [20, 30])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [20, 30])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/rent/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္ ၂၀ သိန္း မှ ၃၀ သိန္းအတြင္း', 'requests' => $requests]);

        } else if ($price == '30-60') {
            $data = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [30, 60])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [30, 60])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/rent/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္သိန္း ၃၀ မွ ၆၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '60-100') {
            $data = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [60, 100])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [60, 100])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/rent/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္သိန္း ၆၀ မွ ၁၀၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '100-150') {
            $data = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [100, 150])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [100, 150])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/rent/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္သိန္း ၁၀၀ မွ ၁၅၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '150-200') {
            $data = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [150, 200])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [150, 200])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/rent/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္သိန္း ၁၅၀ မွ ၂၀၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '200-250') {
            $data = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [200, 250])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [200, 250])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/rent/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္သိန္း ၂၀၀ မွ ၂၅၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '250-300') {
            $data = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [250, 300])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [250, 300])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/rent/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္သိန္း ၂၅၀ မွ ၃၀၀ အတြင္း', 'requests' => $requests]);

        } else if ($price == '300') {
            $data = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'Yes', 'type' => $type])->whereBetween('price', [300, 999999999])->orderByRaw('RAND()')->paginate(100);

            $data2 = Post::where(['contract_type' => 'Rent', 'region' => $realRegion, 'township' => $realTownship, 'specialPost' => 'No', 'type' => $type])->whereBetween('price', [300, 999999999])->orderByRaw('RAND()')->paginate(10);

            return redirect('/myanmar/user/rent/page')->with(['posts' => $post, 'normal' => $data, 'normal2' => $data2, 'pp' => 'က်ပ္သိန္း ၃၀၀ အထက္', 'requests' => $requests]);

        }
    }

    public function MyanmarShowAgentPage(Request $request)
    {
        $users = User::where('is_admin', 0)->orderByRaw('RAND()')->paginate(44);
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $agents = User::where('name', 'LIKE', '%' . $request->agent . '%')->get();

        return view('myanmar/MyanmarAgentPage')->with(['users' => $users, 'requests' => $requests, 'agents' => $agents]);
    }

    public function MyanmarSearchAgent(Request $request)
    {
        $users = User::where('is_admin', 0)->orderByRaw('RAND()')->paginate(44);
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $agents = User::where('name', 'LIKE', '%' . $request->agent . '%')->get();

        return redirect('myanmar/user/agent/page')->with(['users' => $users, 'requests' => $requests, 'agents' => $agents]);
    }

    public function MyanmarShowAgentDetailPage($id)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $agentDetail = User::where(['is_admin' => 0, 'id' => $id])->get();

        foreach ($agentDetail as $as) {
            $salePosts = Post::where(['post_owner' => $as->name, 'contract_type' => 'Sell'])->get();

            $rentPosts = Post::where(['post_owner' => $as->name, 'contract_type' => 'Rent'])->get();

            $allPosts = Post::where(['post_owner' => $as->name])->get();

            $post = Post::where(['post_owner' => $as->name, 'specialPost' => 'No'])->orderByRaw('RAND()')->paginate(5);

            $specialPost = Post::where(['post_owner' => $as->name, 'specialPost' => 'Yes'])->orderByRaw('RAND()')->paginate(50);

            $agentPost = Post::where(['post_owner' => $as->name])->get();

            $sale = Post::where(['post_owner' => $as->name, 'contract_type' => 'Sell'])->get();
            $rent = Post::where(['post_owner' => $as->name, 'contract_type' => 'Rent'])->get();

            $soldout = Post::where(['post_owner' => $as->name, 'soldout_post' => '1'])->get();

            $rentout = Post::where(['post_owner' => $as->name, 'soldout_post' => '2'])->get();
        }

        return view('myanmar/MyanmarAgentDetailPage')->with(['agentDetail' => $agentDetail, 'requests' => $requests, 'salePosts' => $salePosts, 'rentPosts' => $rentPosts, 'allPosts' => $allPosts, 'agentPost' => $agentPost, 'posts' => $post, 'specialPost' => $specialPost, 'sale' => $sale, 'rent' => $rent, 'soldout' => $soldout, 'rentout' => $rentout]);
    }

    public function MyanmarAgentDetailRentPage($id)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $agentDetail = User::where(['is_admin' => 0, 'id' => $id])->get();

        foreach ($agentDetail as $as) {
            $salePosts = Post::where(['post_owner' => $as->name, 'contract_type' => 'Sell'])->get();

            $rentPosts = Post::where(['post_owner' => $as->name, 'contract_type' => 'Rent'])->get();

            $allPosts = Post::where(['post_owner' => $as->name])->get();

            $post = Post::where(['post_owner' => $as->name, 'specialPost' => 'No', 'contract_type' => 'Rent'])->orderByRaw('RAND()')->paginate(5);

            $specialPost = Post::where(['post_owner' => $as->name, 'specialPost' => 'Yes', 'contract_type' => 'Rent'])->orderByRaw('RAND()')->paginate(50);

            $agentPost = Post::where(['post_owner' => $as->name])->get();

            $sale = Post::where(['post_owner' => $as->name, 'contract_type' => 'Sell'])->get();
            $rent = Post::where(['post_owner' => $as->name, 'contract_type' => 'Rent'])->get();
        }

        return view('myanmar/MyanmarAgentDetailRentPage')->with(['agentDetail' => $agentDetail, 'requests' => $requests, 'salePosts' => $salePosts, 'rentPosts' => $rentPosts, 'allPosts' => $allPosts, 'agentPost' => $agentPost, 'posts' => $post, 'specialPost' => $specialPost, 'sale' => $sale, 'rent' => $rent]);
    }

    public function MyanmarShowAgentDetailSellPage($id)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $agentDetail = User::where(['is_admin' => 0, 'id' => $id])->get();

        foreach ($agentDetail as $as) {
            $salePosts = Post::where(['post_owner' => $as->name, 'contract_type' => 'Sell'])->get();

            $rentPosts = Post::where(['post_owner' => $as->name, 'contract_type' => 'Rent'])->get();

            $allPosts = Post::where(['post_owner' => $as->name])->get();

            $post = Post::where(['post_owner' => $as->name, 'specialPost' => 'No', 'contract_type' => 'Sell'])->orderByRaw('RAND()')->paginate(5);

            $specialPost = Post::where(['post_owner' => $as->name, 'specialPost' => 'Yes', 'contract_type' => 'Sell'])->orderByRaw('RAND()')->paginate(50);

            $agentPost = Post::where(['post_owner' => $as->name])->get();

            $sale = Post::where(['post_owner' => $as->name, 'contract_type' => 'Sell'])->get();
            $rent = Post::where(['post_owner' => $as->name, 'contract_type' => 'Rent'])->get();
        }

        return view('myanmar/MyanmarAgentDetailSellPage')->with(['agentDetail' => $agentDetail, 'requests' => $requests, 'salePosts' => $salePosts, 'rentPosts' => $rentPosts, 'allPosts' => $allPosts, 'agentPost' => $agentPost, 'posts' => $post, 'specialPost' => $specialPost, 'sale' => $sale, 'rent' => $rent]);
    }

    public function MyanmarRegisterPage()
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('auth/MyanmarRegister')->with(['requests' => $requests]);
    }

    public function MyanmarStore(userRegisterRequest $request)
    {
        $post = Post::all();
        $count = 0;
        $name = $request->get('username');
        $file = $request->file('img');
        $fileName = uniqid() . "_" . $file->getClientOriginalName();
        $file->move(public_path() . "/storage/", $fileName);
        $phone = $request->get('phone');
        $address = $request->get('address');
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);

        if ($request->get('password') === $request->get('passconfirm')) {
            try {
                User::create([
                    'name' => $request->get('username'),
                    'email' => $request->get('email'),
                    'phone' => $phone,
                    'password' => encrypt($request->get('password')),
                    // 'real_password'=>$request->get('password'),
                    'img' => $fileName,
                    'address' => $address,
                ]);
            } catch (Exception $e) {
                $errorCode = $e->errorInfo[1];
                if ($errorCode == 1062) {
                    return redirect('/user/register')->with('nameUsed', 'ဝင္ရန္ Username သည္အသံုးျပဳျပီးျဖစ္ပါသည္ ။');
                }
            }
        } else {
            return redirect('/user/register')->with('fail', 'Passwords မတူညီပါ ။ ေနာက္တစ္ေခါက္ျပန္ထည့္သြင္းပါ ။');
        }
        User::where('name', $name)->update(array('free_post' => DB::raw('free_post-10')));
        session(['username' => $request->get('username')]);
        return redirect('/myanmar')->with(['posts' => $post, 'count' => $count, 'requests' => $requests]);
    }

    public function MyanmarLoginPage()
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('auth/MyanmarLogin')->with(['requests' => $requests]);
    }

    public function MyanmarLogin(userLoginRequest $request)
    {
        $post = Post::all();
        $count = 0;
        $username = $request->get('username');
        $password = $request->get('password');
        $specialPost = DB::select("SELECT * FROM posts WHERE specialPost=? ORDER BY id DESC", ["Yes"]);
        $specialRent = Post::where(['specialPost' => 'Yes', 'soldout_post' => 0, 'contract_type' => 'Rent'])->orderByRaw('RAND()')->get();
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $agents = User::where(['is_admin' => 0])->orderByRaw('RAND()')->limit(20)->get();

        $users = User::where('name', $username)->get();
        foreach ($users as $user) {
            $innerName = $user->name;
            $innerPass = decrypt($user->password);
            if ($username === $innerName && $password === $innerPass) {
                session(['username' => $request->get('username')]);
                // return redirect('/myanmar')->with(['name'=>$username, 'posts'=>$post, 'count'=>$count, 'specialPost'=>$specialPost, 'specialRent'=>$specialRent, 'requests'=>$requests, 'agents'=>$agents]);
                return redirect('/myanmar');
            } else {
                return redirect('myanmar/user/login')->with(['loginFail' => 'Login ဝင္ေရာက္မှုမေအာင္ျမင္ပါ ။ ထပ္မံျကိိဳးစားျကည့္ပါ ။', 'specialPost' => $specialPost, 'specialRent' => $specialRent, 'requests' => $requests]);
            }
        }
        return redirect('myanmar/user/login')->with(['loginFail' => 'Login ဝင္ေရာက္မှုမေအာင္ျမင္ပါ ။ ထပ္မံျကိိဳးစားျကည့္ပါ ။', 'specialPost' => $specialPost, 'specialRent' => $specialRent, 'requests' => $requests]);
    }

    public function MyanmarLogout(Request $request)
    {
        $post = Post::all();
        $count = 0;
        $request->session()->flush();
        $specialPost = DB::select("SELECT * FROM posts WHERE specialPost=? ORDER BY id DESC", ["Yes"]);
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $agents = User::where(['is_admin' => 0])->orderByRaw('RAND()')->limit(20)->get();
        // return redirect('/myanmar')->with(['posts'=>$post, 'count'=>$count, 'specialPost'=>$specialPost, 'requests'=>$requests]);
        return redirect('/myanmar')->with(['agents' => $agents]);
    }

    public function MyanmarUploadPostPage()
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('myanmar/myanmarUpload')->with(['requests' => $requests]);
    }

    public function MyanmarUploadPost(postUploadRequest $request)
    {
        $post = Post::all();
        $count = 0;
        $post_owner = session('username');
        $title = $request->get('title');
        $contractType = $request->get('contractType');
        $type = $request->get('type');
        $price = $request->get('price');
        $bedroom = $request->get('bedroom');
        $bathroom = $request->get('bathroom');
        $region = $request->get('region');
        $township = $request->get('township');
        $phone = $request->get('phone');
        $specialPost = $request->get('specialPost');
        $description = $request->get('description');
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);

        $files = $request->file('file');
        $fileAry = array();
        if (!is_null($files)) {
            foreach ($files as $file) {
                $fileName = uniqid() . "_" . $file->getClientOriginalName();
                array_push($fileAry, $fileName);
                $file->move(public_path() . "/storage/", $fileName);
            }
        } else {
            $fileAry = null;
        }

        $name = session('username');
        $userDetails = User::where('name', $name)->get();

        foreach ($userDetails as $user) {
            $creditPoint = $user->credit_points;
            $freePost = $user->free_post;

            if ($creditPoint >= 15000 || $freePost > 0) {

                if ($specialPost == 'Yes') {
                    if ($freePost > 0) {
                        if ($creditPoint >= 15000) {
                            Post::create([
                                'post_owner' => $post_owner,
                                'contract_type' => $contractType,
                                'title' => $title,
                                'type' => $type,
                                'price' => $price,
                                'bedroom' => $bedroom,
                                'bathroom' => $bathroom,
                                'region' => $region,
                                'township' => $township,
                                'phone' => $phone,
                                'imgs' => serialize($fileAry),
                                'specialPost' => $specialPost,
                                'description' => $description,
                            ]);
                            User::where('name', $name)->update(array('credit_points' => DB::raw('credit_points-15000'), 'free_post' => DB::raw('free_post-1'), 'total_posts' => DB::raw('total_posts+1')));
                        } else if ($freePost == 0) {
                            Post::create([
                                'post_owner' => $post_owner,
                                'contract_type' => $contractType,
                                'title' => $title,
                                'type' => $type,
                                'price' => $price,
                                'bedroom' => $bedroom,
                                'bathroom' => $bathroom,
                                'region' => $region,
                                'township' => $township,
                                'phone' => $phone,
                                'imgs' => serialize($fileAry),
                                'specialPost' => $specialPost,
                                'description' => $description,
                            ]);
                            User::where('name', $name)->update(array('credit_points' => DB::raw('credit_points-30000'), 'total_posts' => DB::raw('total_posts+1')));
                        } else if ($creditPoint >= 15000) {
                            Post::create([
                                'post_owner' => $post_owner,
                                'contract_type' => $contractType,
                                'title' => $title,
                                'type' => $type,
                                'price' => $price,
                                'bedroom' => $bedroom,
                                'bathroom' => $bathroom,
                                'region' => $region,
                                'township' => $township,
                                'phone' => $phone,
                                'imgs' => serialize($fileAry),
                                'specialPost' => $specialPost,
                                'description' => $description,
                            ]);
                            User::where('name', $name)->update(array('credit_points' => DB::raw('credit_points-15000'), 'total_posts' => DB::raw('total_posts+1')));
                        } else if ($creditPoint < 15000 || $freePost == 0) {
                            return redirect('myanmar/user/upload/post')->with(['postFail' => 'ေျကာ္ျငာတင္၍မရပါ ။ ခရက္ဒစ္ပြိ ုင့္ (သို ့) ေျကာ္ျငာအခမဲ့တင္ခြင့္ လံုေလာက္ေသးသလား စစ္ေဆးပါ ။', 'requests' => $requests]);
                        }

                    } else if ($freePost == 0) {
                        Post::create([
                            'post_owner' => $post_owner,
                            'contract_type' => $contractType,
                            'title' => $title,
                            'type' => $type,
                            'price' => $price,
                            'bedroom' => $bedroom,
                            'bathroom' => $bathroom,
                            'region' => $region,
                            'township' => $township,
                            'phone' => $phone,
                            'imgs' => serialize($fileAry),
                            'specialPost' => $specialPost,
                            'description' => $description,
                        ]);
                        User::where('name', $name)->update(array('credit_points' => DB::raw('credit_points-30000'), 'total_posts' => DB::raw('total_posts+1')));
                    } else if ($creditPoint >= 15000) {
                        Post::create([
                            'post_owner' => $post_owner,
                            'contract_type' => $contractType,
                            'title' => $title,
                            'type' => $type,
                            'price' => $price,
                            'bedroom' => $bedroom,
                            'bathroom' => $bathroom,
                            'region' => $region,
                            'township' => $township,
                            'phone' => $phone,
                            'imgs' => serialize($fileAry),
                            'specialPost' => $specialPost,
                            'description' => $description,
                        ]);
                        User::where('name', $name)->update(array('credit_points' => DB::raw('credit_points-15000'), 'total_posts' => DB::raw('total_posts+1')));
                    } else if ($creditPoint < 15000 || $freePost == 0) {
                        return redirect('myanmar/user/upload/post')->with(['postFail' => 'ေျကာ္ျငာတင္၍မရပါ ။ ခရက္ဒစ္ပြိ ုင့္ (သို ့) ေျကာ္ျငာအခမဲ့တင္ခြင့္ လံုေလာက္ေသးသလား စစ္ေဆးပါ ။', 'requests' => $requests]);
                    } else {
                        return redirect('myanmar/user/upload/post')->with(['noSpecialPost' => 'အထူုူးေျကာ္ျငာလုပ္ရန္ခရက္ဒစ္ပြိ ုင့္မလံုေလာက္ေတာ့ပါ ။ ခရက္ဒစ္ပြိ ုင့္မ်ားဝယ္ယူ၍ ထပ္မံတင္ပါ ။', 'requests' => $requests]);
                    }

                } else if ($specialPost == 'No') {
                    if ($freePost > 0) {
                        Post::create([
                            'post_owner' => $post_owner,
                            'contract_type' => $contractType,
                            'title' => $title,
                            'type' => $type,
                            'price' => $price,
                            'bedroom' => $bedroom,
                            'bathroom' => $bathroom,
                            'region' => $region,
                            'township' => $township,
                            'phone' => $phone,
                            'imgs' => serialize($fileAry),
                            'specialPost' => $specialPost,
                            'description' => $description,
                        ]);
                        User::where('name', $name)->update(array('free_post' => DB::raw('free_post-1'), 'total_posts' => DB::raw('total_posts+1')));
                    } else if ($creditPoint >= 15000) {
                        Post::create([
                            'post_owner' => $post_owner,
                            'contract_type' => $contractType,
                            'title' => $title,
                            'type' => $type,
                            'price' => $price,
                            'bedroom' => $bedroom,
                            'bathroom' => $bathroom,
                            'region' => $region,
                            'township' => $township,
                            'phone' => $phone,
                            'imgs' => serialize($fileAry),
                            'specialPost' => $specialPost,
                            'description' => $description,
                        ]);
                        User::where('name', $name)->update(array('credit_points' => DB::raw('credit_points-15000'), 'total_posts' => DB::raw('total_posts+1')));
                    } else if ($creditPoint < 15000 || $freePost == 0) {
                        return redirect('myanmar/user/upload/post')->with(['postFail' => 'ေျကာ္ျငာတင္၍မရပါ ။ ခရက္ဒစ္ပြိ ုင့္ (သို ့) ေျကာ္ျငာအခမဲ့တင္ခြင့္ လံုေလာက္ေသးသလား စစ္ေဆးပါ ။', 'requests' => $requests]);
                    }

                } else if ($creditPoint < 15000 || $freePost == 0) {
                    return redirect('myanmar/user/upload/post')->with(['postFail' => 'ေျကာ္ျငာတင္၍မရပါ ။ ခရက္ဒစ္ပြိ ုင့္ (သို ့) ေျကာ္ျငာအခမဲ့တင္ခြင့္ လံုေလာက္ေသးသလား စစ္ေဆးပါ ။', 'requests' => $requests]);
                } else {
                    return redirect('myanmar/user/upload/post')->with(['noSpecialPost' => 'ေျကာ္ျငာတင္၍မရပါ ။ ခရက္ဒစ္ပြိ ုင့္ (သို ့) ေျကာ္ျငာအခမဲ့တင္ခြင့္ လံုေလာက္ေသးသလား စစ္ေဆးပါ ။', 'requests' => $requests]);
                }

                return redirect('/myanmar')->with(['posts' => $post, 'count' => $count, 'requests' => $requests]);

            } else if ($creditPoint < 15000 || $freePost == 0) {
                return redirect('myanmar/user/upload/post')->with(['postFail' => 'ေျကာ္ျငာတင္၍မရပါ ။ ခရက္ဒစ္ပြိ ုင့္ (သို ့) ေျကာ္ျငာအခမဲ့တင္ခြင့္ လံုေလာက္ေသးသလား စစ္ေဆးျကည့္ပါ ။', 'requests' => $requests]);
            }
        }
    }

    public function MyanmarShowCreditPage()
    {
        $name = session('username');
        $creditPoints = DB::select("SELECT * FROM users WHERE name=?", [$name]);
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('myanmar/MyanmarCreditPoint')->with(['creditPoints' => $creditPoints, 'requests' => $requests]);
    }

    public function MyanmarRequestCredit(creditRequest $request)
    {
        $name = session('username');
        $phone = $request->phoneNumber;
        $points = $request->points;
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $creditPoints = DB::select("SELECT * FROM users WHERE name=?", [$name]);
        Credit::create([
            'name' => $name,
            'phone' => $phone,
            'credit_points' => $points,
        ]);

        // $post = Post::all();
        // $count = 0;
        // $specialPost = DB::select("SELECT * FROM posts WHERE specialPost=? ORDER BY id DESC",["Yes"]);
        // return redirect('/myanmar')->with(['posts'=>$post, 'count'=>$count ,'specialPost'=>$specialPost, 'requests'=>$requests]);
        return view('myanmar/MyanmarCreditPoint')->with(['points' => $points, 'creditPoints' => $creditPoints, 'requests' => $requests]);
    }

    public function MyanmarShowMyAccount($name)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $specific = User::where(['name' => $name])->first();
        $specialPost = Post::where(['post_owner' => $name, 'soldout_post' => 0])->paginate(50);
        $sale = Post::where(['post_owner' => $name, 'contract_type' => 'Sell', 'soldout_post' => 0])->get();
        $rent = Post::where(['post_owner' => $name, 'contract_type' => 'Rent', 'soldout_post' => 0])->get();
        $soldout = Post::where(['post_owner' => $name, 'soldout_post' => '1'])->get();
        $rentout = Post::where(['post_owner' => $name, 'soldout_post' => '2'])->get();
        $allPost = Post::where(['post_owner' => $name])->get();
        $favourite = Favourite::where('user_id', $specific->id)->get();

        return view('myanmar/MyanmarMyAccount')->with(['requests' => $requests, 'spec' => $specific, 'specialPost' => $specialPost, 'sale' => $sale, 'rent' => $rent, 'soldout' => $soldout, 'rentout' => $rentout, 'allPost' => $allPost, 'favourite' => $favourite]);
    }

    public function MyanmarShowMyAccountSellPage($name)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $specific = User::where(['name' => $name])->first();
        $specialPost = Post::where(['post_owner' => $name, 'contract_type' => 'Sell', 'soldout_post' => 0])->paginate(50);
        $sale = Post::where(['post_owner' => $name, 'contract_type' => 'Sell', 'soldout_post' => 0])->get();
        $favourite = Favourite::where('user_id', $specific->id)->get();
        return view('myanmar/MyanmarMyAccountSellPage')->with(['requests' => $requests, 'spec' => $specific, 'specialPost' => $specialPost, 'sale' => $sale, 'favourite' => $favourite]);
    }

    public function MyanmarMyAccountSoldoutPage($name)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $specific = User::where(['name' => $name])->first();
        $specialPost = Post::where(['post_owner' => $name, 'soldout_post' => '1'])->paginate(50);
        $sale = Post::where(['post_owner' => $name, 'soldout_post' => '1'])->get();
        $favourite = Favourite::where('user_id', $specific->id)->get();
        return view('myanmar/MyanmarMyAccountSoldoutPage')->with(['requests' => $requests, 'spec' => $specific, 'specialPost' => $specialPost, 'sale' => $sale, 'favourite' => $favourite]);
    }

    public function MyanmarMyAccountRentPage($name)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $specific = User::where(['name' => $name])->first();
        $specialPost = Post::where(['post_owner' => $name, 'contract_type' => 'Rent', 'soldout_post' => 0])->paginate(50);

        $rent = Post::where(['post_owner' => $name, 'contract_type' => 'Rent', 'soldout_post' => 0])->get();
        $favourite = Favourite::where('user_id', $specific->id)->get();

        return view('myanmar/MyanmarMyAccountRentPage')->with(['requests' => $requests, 'spec' => $specific, 'specialPost' => $specialPost, 'rent' => $rent, 'favourite' => $favourite]);
    }

    public function MyanmarMyAccountRentoutPage($name)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $specific = User::where(['name' => $name])->first();
        $specialPost = Post::where(['post_owner' => $name, 'soldout_post' => '2'])->paginate(50);
        $rent = Post::where(['post_owner' => $name, 'soldout_post' => '2'])->get();
        $favourite = Favourite::where('user_id', $specific->id)->get();
        return view('myanmar/MyanmarMyAccountRentoutPage')->with(['requests' => $requests, 'spec' => $specific, 'specialPost' => $specialPost, 'rent' => $rent, 'favourite' => $favourite]);
    }

    public function MyanmarMyAccountFavouritePage($name)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $specific = User::where(['name' => $name])->first();
        $specialPost = Post::where(['post_owner' => $name, 'contract_type' => 'Rent', 'soldout_post' => 2])->paginate(50);

        $favourites = DB::table('posts')
            ->join('favourites', 'posts.id', '=', 'favourites.post_id')
            ->where('favourites.user_id', $specific->id)
            ->select('posts.*')
            ->get();

        // $favourite = Favourite::where('user_id', $specific->id)->get();
        $rent = Post::where(['post_owner' => $name, 'soldout_post' => 2])->get();

        return view('myanmar/MyanmarMyAccountFavouritePage')->with(['requests' => $requests, 'spec' => $specific, 'specialPost' => $specialPost, 'rent' => $rent, 'favourites' => $favourites]);
    }

    public function MyanmarHowToUse()
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('myanmar/MyanmarHowToUse')->with(['requests' => $requests]);
    }

    public function addToFavourite(Request $request)
    {
        $post_id = $request->get('post_id');
        if (session('username') !== null) {
            $name = session('username');
            $userDetails = User::where('name', $name)->first();
            // dd($userDetails->id);
            Favourite::create([
                "post_id" => $post_id,
                "user_id" => $userDetails->id,
            ]);

            return back();
        } else {
            $count = 0;
            $post = Post::find($post_id);
            $post->views += 1;
            $postDetails = DB::select("SELECT * FROM posts WHERE id=?", [$post_id]);
            $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
            $post->save();

            $sell = $request->sell;
            $rent = $request->rent;

            echo $sell;
            if (session('username') !== null) {
                $name = session('username');
                $userDetails = User::where('name', $name)->first();
                $favourites = DB::select("SELECT * FROM favourites WHERE user_id=? AND post_id=?", [$userDetails->id, $post_id]);

                return view('myanmar/MyanmarPostDetail')->with(['postDetails' => $postDetails, 'count' => $count, 'requests' => $requests, 'favourites' => $favourites]);
            }

            return view('myanmar/MyanmarPostDetail')->with(['postDetails' => $postDetails, 'count' => $count, 'requests' => $requests, 'success' => 0]);
        }

    }
}
