<?php

namespace App\Http\Controllers;

use App;
use App\Credit;
use App\Favourite;
use App\Http\Controllers\Controller;
use App\Http\Requests\creditRequest;
use App\Http\Requests\editPostRequest;
use App\Http\Requests\postUploadRequest;
use App\Http\Requests\userRegisterRequest;
use App\Post;
use App\PropertiesToBuy;
use App\Slide;
use App\User;
use Auth;
use DB;
use Exception;
use Illuminate\Http\Request;

class myController extends Controller
{
    public function __construct($value = '')
    {
    }
    public function index($locale)
    {
        $post = Post::all();
        // Properties to buy
        $toBuyToday = PropertiesToBuy::where("type", "To Buy")->get();
        $toRentToday = PropertiesToBuy::where('type', 'To Rent')->get();
        // Slides
        $imageSlides = Slide::where("type", "Image Slide")->get();
        $videoSlides = Slide::where('type', 'Video Slide')->get();
        $count = 0;

        $specialPost = Post::where(['contract_type' => 'Sell'])->special()->latest()->take(8)->get();
        $specialRent = Post::where(['contract_type' => 'Rent'])->special()->latest()->take(8)->get();

        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $agents = User::where(['is_admin' => 0])->orderByRaw('RAND()')->limit(20)->get();

        return view('welcome')->with(['locale' => $locale, 'posts' => $post, 'toBuyToday' => $toBuyToday, 'toRentToday' => $toRentToday, 'imageSlides' => $imageSlides, 'videoSlides' => $videoSlides, 'count' => $count, 'specialPost' => $specialPost, 'specialRent' => $specialRent, 'requests' => $requests, 'agents' => $agents]);
    }
    public function store(userRegisterRequest $request, $locale)
    {
        $validatedData = $request->validate([
            'img' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $post = Post::all();
        $count = 0;
        $name = $request->get('username');
        $file = $request->file('img');
        $fileName = uniqid() . "_" . $file->getClientOriginalName();
        $file->move(public_path() . "/storage/", $fileName);
        $phone = $request->get('phone');
        $address = $request->get('address');
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $agents = User::where(['is_admin' => 0])->orderByRaw('RAND()')->limit(20)->get();
        if ($request->get('password') === $request->get('passconfirm')) {
            try {
                User::create([
                    'name' => $request->get('username'),
                    'email' => $request->get('email'),
                    'phone' => $phone,
                    'password' => encrypt($request->get('password')),
                    // 'real_password' => $request->get('password'),
                    'img' => $fileName,
                    'address' => $address,
                ]);
            } catch (Exception $e) {
                $errorCode = $e->errorInfo[1];
                if ($errorCode == 1062) {
                    return redirect('/user/register')->with('nameUsed', 'Username is already used. Change name or add numbers behind your name. for example (Mr.Agent979)');
                }
            }
        } else {
            return redirect('/user/register')->with('fail', 'Passwords Are Not Same!');
        }
        User::where('name', $name)->update(array('free_post' => DB::raw('free_post-10')));
        session(['username' => $request->get('username')]);
        return redirect('/')->with(['locale' => $locale, 'posts' => $post, 'count' => $count, 'requests' => $requests, 'agents' => $agents]);
    }
    public function uploadPostPage($locale)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('upload')->with(['locale' => $locale, 'requests' => $requests]);
    }
    public function uploadPost(postUploadRequest $request, $locale)
    {
        $validatedData = $request->validate([
            'file' => 'required',
            'file.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $post = Post::all();
        $count = 0;
        $post_owner = Auth::user()->name;
        $title = $request->get('title');
        $contractType = $request->get('contractType');
        $type = $request->get('type');
        $hol = serialize($request->checkboxHL);
        $price = $request->get('price');
        $bedroom = $request->get('bedroom');
        $bathroom = $request->get('bathroom');
        $region = $request->get('region');
        $township = $request->get('township');
        $phone = $request->get('phone');
        $specialPost = $request->get('specialPost');
        $description = $request->get('description');
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $files = $request->file;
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
        $name = Auth::user()->name;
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
                                'hol' => $hol,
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
                                'hol' => $hol,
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
                                'hol' => $hol,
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
                            return redirect("/$locale/user/upload/post")->with(['locale' => $locale, 'postFail' => 'Upload Failed. Check your Credit Points or Free Posts are enough.', 'requests' => $requests]);
                        }
                    } else if ($freePost == 0) {
                        Post::create([
                            'post_owner' => $post_owner,
                            'contract_type' => $contractType,
                            'title' => $title,
                            'type' => $type,
                            'hol' => $hol,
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
                            'hol' => $hol,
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
                        return redirect("/$locale/user/upload/post")->with(['locale' => $locale, 'postFail' => 'Upload Failed. Check your Credit Points or Free Posts are enough.', 'requests' => $requests]);
                    } else {
                        return redirect("/$locale/user/upload/post")->with(['locale' => $locale, 'noSpecialPost' => 'Not enough Credit Points for Special Post. Buy More Credit Points.', 'requests' => $requests]);
                    }
                } else if ($specialPost == 'No') {
                    if ($freePost > 0) {
                        Post::create([
                            'post_owner' => $post_owner,
                            'contract_type' => $contractType,
                            'title' => $title,
                            'type' => $type,
                            'hol' => $hol,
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
                            'hol' => $hol,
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
                        return redirect("/$locale/user/upload/post")->with(['locale' => $locale, 'postFail' => 'Upload Failed. Check your Credit Points or Free Posts are enough.', 'requests' => $requests]);
                    }
                } else if ($creditPoint < 15000 || $freePost == 0) {
                    return redirect("/$locale/user/upload/post")->with(['locale' => $locale, 'postFail' => 'Upload Failed. Check your Credit Points or Free Posts are enough.', 'requests' => $requests]);
                } else {
                    return redirect("/$locale/user/upload/post")->with(['locale' => $locale, 'noSpecialPost' => 'Not enough Credit Points for Special Post. Buy More Credit Points.', 'requests' => $requests]);
                }
                return redirect('/')->with(['locale' => $locale, 'posts' => $post, 'count' => $count, 'requests' => $requests]);
            } else if ($creditPoint < 15000 || $freePost == 0) {
                return redirect("/$locale/user/upload/post")->with(['locale' => $locale, 'postFail' => 'Upload Failed. Check your Credit Points or Free Posts are enough.', 'requests' => $requests]);
            }
        }
    }
    public function postDetail(Request $request, $locale, $id)
    {
        $post = Post::find($id);
        if ($post != null) {
            $count = 0;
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
            if (Auth::check()) {
                $name = Auth::user()->name;
                $userDetails = User::where('name', $name)->first();
                $favourites = DB::select("SELECT * FROM favourites WHERE user_id=? AND post_id=?", [$userDetails->id, $id]);
                return view('postDetail')->with(['locale' => $locale, 'postDetails' => $postDetails, 'count' => $count, 'requests' => $requests, 'favourites' => $favourites, 'relatedPosts' => $relatedPosts, 'agentNameForRelatedPosts' => $agentNameForRelatedPosts, 'agentDetailForRelatedPosts' => $agentDetailForRelatedPosts, 'relatedPosts' => $relatedPosts, 'relatedRentPosts' => $relatedRentPosts, 'nameOfRelatedRentPosts' => $nameOfRelatedRentPosts]);
            }
            return view('postDetail')->with(['locale' => $locale, 'postDetails' => $postDetails, 'count' => $count, 'requests' => $requests, 'relatedPosts' => $relatedPosts, 'agentNameForRelatedPosts' => $agentNameForRelatedPosts, 'agentDetailForRelatedPosts' => $agentDetailForRelatedPosts, 'relatedPosts' => $relatedPosts, 'relatedRentPosts' => $relatedRentPosts, 'nameOfRelatedRentPosts' => $nameOfRelatedRentPosts]);
        } else {
            abort(404);
        }
    }
    public function postOut(Request $request, $locale, $id)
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
            return redirect('/')->with(['locale' => $locale, 'requests' => $requests, 'posts' => $posts, 'specialPost' => $specialPost, 'count' => $count]);
        }
        if ($rent) {
            $post->soldout_post = $rent; // 2
            $post->save();
            return redirect('/')->with(['locale' => $locale, 'requests' => $requests, 'posts' => $posts, 'specialPost' => $specialPost, 'count' => $count]);
        }
        return redirect('postDetail')->with(['locale' => $locale, 'postDetails' => $postDetails, 'count' => $count, 'requests' => $requests]);
    }
    public function showSellPage($locale)
    {
        $specialPost = Post::where('contract_type', 'Sell')->special()->latest()->paginate(8);
        $allPosts = Post::where('contract_type', 'Sell')->normal()->latest()->paginate(16);

        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);

        return view('sellPage')->with(['locale' => $locale, 'allPosts' => $allPosts, 'specialPost' => $specialPost, 'requests' => $requests]);
    }
    public function sellPage(Request $request, $locale)
    {
        $region = $request->region;
        $township = $request->township;
        $type = $request->type;

        $price = $request->price;
        $priceAry = explode('-', $price);

        $specialPost = Post::when($region, function ($query, $region) {
            return $query->where('region', $region);
        })->when($township, function ($query, $township) {
            return $query->where('township', $township);
        })->where('contract_type', 'Sell')->type($type)->price($priceAry)->special()->latest()->paginate(8);

        $allPosts = Post::when($region, function ($query, $region) {
            return $query->where('region', $region);
        })->when($township, function ($query, $township) {
            return $query->where('township', $township);
        })->where('contract_type', 'Sell')->type($type)->price($priceAry)->normal()->latest()->paginate(16);

        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);

        return view('sellPage')->with(['locale' => $locale, 'allPosts' => $allPosts->appends(request()->query()), 'specialPost' => $specialPost->appends(request()->query()), 'requests' => $requests]);
    }

    public function showRentPage($locale)
    {
        $specialPost = Post::where('contract_type', 'Rent')->special()->latest()->paginate(8);
        $allPosts = Post::where('contract_type', 'Rent')->normal()->latest()->paginate(16);

        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);

        return view('rentPage')->with(['locale' => $locale, 'allPosts' => $allPosts, 'specialPost' => $specialPost, 'requests' => $requests]);
    }
    public function rentPage(Request $request, $locale)
    {
        $region = $request->region;
        $township = $request->township;
        $type = $request->type;

        $price = $request->price;
        $priceAry = explode('-', $price);

        $specialPost = Post::when($region, function ($query, $region) {
            return $query->where('region', $region);
        })->when($township, function ($query, $township) {
            return $query->where('township', $township);
        })->where('contract_type', 'Rent')->type($type)->price($priceAry)->special()->latest()->paginate(8);

        $allPosts = Post::when($region, function ($query, $region) {
            return $query->where('region', $region);
        })->when($township, function ($query, $township) {
            return $query->where('township', $township);
        })->where('contract_type', 'Rent')->type($type)->price($priceAry)->normal()->latest()->paginate(16);

        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);

        return view('rentPage')->with(['locale' => $locale, 'allPosts' => $allPosts->appends(request()->query()), 'specialPost' => $specialPost->appends(request()->query()), 'requests' => $requests]);
    }
    public function showHomrPage($locale)
    {
        $post = Post::where('hol', 'like', '%HouseOnMainRoad%')->get();
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('homrPage')->with(['locale' => $locale, 'posts' => $post, 'requests' => $requests]);
    }
    public function showforOfficePage($locale)
    {
        $post = Post::where('hol', 'like', '%ForOffice%')->get();
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('homrPage')->with(['locale' => $locale, 'posts' => $post, 'requests' => $requests]);
    }
    public function showforRestPage($locale)
    {
        $post = Post::where('hol', 'like', '%ForRestaurant%')->get();
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('homrPage')->with(['locale' => $locale, 'posts' => $post, 'requests' => $requests]);
    }
    public function showLomrPage($locale)
    {
        $post = Post::where('hol', 'like', '%LandOnMainRoad%')->get();
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('homrPage')->with(['locale' => $locale, 'posts' => $post, 'requests' => $requests]);
    }
    public function showforOfficelPage($locale)
    {
        $post = Post::where('hol', 'like', '%ForlandOffice%')->get();
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('homrPage')->with(['locale' => $locale, 'posts' => $post, 'requests' => $requests]);
    }
    public function showforBotPage($locale)
    {
        $post = Post::where('hol', 'like', '%ForBOT%')->get();
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('homrPage')->with(['locale' => $locale, 'posts' => $post, 'requests' => $requests]);
    }
    public function showforRestlPage($locale)
    {
        $post = Post::where('hol', 'like', '%ForlandRestaurant%')->get();
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('homrPage')->with(['locale' => $locale, 'posts' => $post, 'requests' => $requests]);
    }
    public function searchAgent(Request $request, $locale)
    {
        $agents = User::where('name', 'LIKE', '%' . $request->agent . '%')->where('is_admin', 0)->paginate(9);
        return view('agentPage')->with(['locale' => $locale, 'agents' => $agents->appends(request()->query())]);
    }
    public function showAgentPage(Request $request, $locale)
    {
        $agents = User::where('is_admin', 0)->orderByRaw('RAND()')->paginate(12);
        return view('agentPage')->with(['locale' => $locale, 'agents' => $agents]);
    }
    public function showAgentDetailPage($locale, $id)
    {
        // $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $agentDetail = User::where(['is_admin' => 0, 'id' => $id])->first();
        // foreach ($agentDetail as $as) {
        $salePosts = Post::where(['post_owner' => $agentDetail->name, 'contract_type' => 'Sell'])->get();
        $rentPosts = Post::where(['post_owner' => $agentDetail->name, 'contract_type' => 'Rent'])->get();
        $allPosts = Post::where(['post_owner' => $agentDetail->name])->get();
        $post = Post::where(['post_owner' => $agentDetail->name, 'specialPost' => 'No'])->latest()->paginate(8);
        $specialPost = Post::where(['post_owner' => $agentDetail->name, 'specialPost' => 'Yes'])->latest()->paginate(8);
        $agentPost = Post::where(['post_owner' => $agentDetail->name])->get();
        $sale = Post::where(['post_owner' => $agentDetail->name, 'contract_type' => 'Sell'])->get();
        $rent = Post::where(['post_owner' => $agentDetail->name, 'contract_type' => 'Rent'])->get();
        $soldout = Post::where(['post_owner' => $agentDetail->name, 'soldout_post' => '1'])->get();
        $rentout = Post::where(['post_owner' => $agentDetail->name, 'soldout_post' => '2'])->get();
        // }
        return view('agentDetailPage')->with(['locale' => $locale, 'agentDetail' => $agentDetail, 'salePosts' => $salePosts, 'rentPosts' => $rentPosts, 'allPosts' => $allPosts, 'agentPost' => $agentPost, 'posts' => $post, 'specialPost' => $specialPost, 'sale' => $sale, 'rent' => $rent, 'soldout' => $soldout, 'rentout' => $rentout]);
    }
    public function showAgentDetailSalePage($locale, $id)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $agentDetail = User::where(['is_admin' => 0, 'id' => $id])->get();
        foreach ($agentDetail as $as) {
            $salePosts = Post::where(['post_owner' => $as->name, 'contract_type' => 'Sell'])->get();
            $rentPosts = Post::where(['post_owner' => $as->name, 'contract_type' => 'Rent'])->get();
            $allPosts = Post::where(['post_owner' => $as->name])->get();
            $post = Post::where(['post_owner' => $as->name, 'specialPost' => 'No', 'contract_type' => 'Sell'])->orderByRaw('RAND()')->paginate(5);
            $specialPost = Post::where(['post_owner' => $as->name, 'specialPost' => 'Yes', 'contract_type' => 'Sell'])->orderByRaw('RAND()')->paginate(12);
            $agentPost = Post::where(['post_owner' => $as->name])->get();
            $sale = Post::where(['post_owner' => $as->name, 'contract_type' => 'Sell'])->get();
            $rent = Post::where(['post_owner' => $as->name, 'contract_type' => 'Rent'])->get();
        }
        return view('showAgentDetailSalePage')->with(['locale' => $locale, 'agentDetail' => $agentDetail, 'requests' => $requests, 'salePosts' => $salePosts, 'rentPosts' => $rentPosts, 'allPosts' => $allPosts, 'agentPost' => $agentPost, 'posts' => $post, 'specialPost' => $specialPost, 'sale' => $sale, 'rent' => $rent]);
    }
    public function showAgentDetailRentPage($locale, $id)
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
        return view('showAgentDetailRentPage')->with(['locale' => $locale, 'agentDetail' => $agentDetail, 'requests' => $requests, 'salePosts' => $salePosts, 'rentPosts' => $rentPosts, 'allPosts' => $allPosts, 'agentPost' => $agentPost, 'posts' => $post, 'specialPost' => $specialPost, 'sale' => $sale, 'rent' => $rent]);
    }
    public function showCreditPage($locale)
    {
        $name = Auth::user()->name;
        $creditPoints = DB::select("SELECT * FROM users WHERE name=?", [$name]);
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('creditPointPage')->with(['locale' => $locale, 'creditPoints' => $creditPoints, 'requests' => $requests]);
    }
    public function showRequestPage($locale)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $requestHistory = DB::select("SELECT * FROM credits");
        return view('admin/requestPage')->with(['locale' => $locale, 'requests' => $requests, 'requestHistory' => $requestHistory]);
    }
    public function requestCredit(creditRequest $request, $locale)
    {
        $name = Auth::user()->name;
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
        // return redirect('/myanmar')->with(['locale'=>$locale, 'posts'=>$post, 'count'=>$count ,'specialPost'=>$specialPost, 'requests'=>$requests]);
        return view('creditPointPage')->with(['locale' => $locale, 'points' => $points, 'creditPoints' => $creditPoints, 'requests' => $requests]);
    }
    public function approveRequest($locale, $id)
    {
        $credits = DB::select("SELECT name,credit_points FROM credits WHERE id=?", [$id]);
        foreach ($credits as $credit) {
            $specificDatas = User::where('name', $credit->name)->get();
            $specificCredits = Credit::where('id', $id)->get();
            foreach ($specificDatas as $specificData) {
                $specificData->credit_points += $credit->credit_points;
                $specificData->save();
                foreach ($specificCredits as $specificCredit) {
                    $specificCredit->approved = 1;
                    $specificCredit->save();
                }
            }
        }
        return redirect("/$locale/user/buy/credit/request/page/")->with(['locale' => $locale, 'approved' => 'Credit Points Approved Sucessfully.']);
    }
    public function showMyAccount($name, $locale)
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
        return view('myAccount')->with(['locale' => $locale, 'requests' => $requests, 'spec' => $specific, 'specialPost' => $specialPost, 'sale' => $sale, 'rent' => $rent, 'soldout' => $soldout, 'rentout' => $rentout, 'allPost' => $allPost, 'favourite' => $favourite]);
    }
    public function showMyAccountSellPage($name, $locale)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $specific = User::where(['name' => $name])->first();
        $specialPost = Post::where(['post_owner' => $name, 'contract_type' => 'Sell', 'soldout_post' => 0])->paginate(50);
        $sale = Post::where(['post_owner' => $name, 'contract_type' => 'Sell', 'soldout_post' => 0])->get();
        $favourite = Favourite::where('user_id', $specific->id)->get();
        return view('showMyAccountSellPage')->with(['locale' => $locale, 'requests' => $requests, 'spec' => $specific, 'specialPost' => $specialPost, 'sale' => $sale, 'favourite' => $favourite]);
    }
    public function showMyAccountSoldoutPage($name, $locale)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $specific = User::where(['name' => $name])->first();
        $specialPost = Post::where(['post_owner' => $name, 'soldout_post' => '1'])->paginate(50);
        $sale = Post::where(['post_owner' => $name, 'soldout_post' => 1])->get();
        $favourite = Favourite::where('user_id', $specific->id)->get();
        return view('showMyAccountSoldoutPage')->with(['locale' => $locale, 'requests' => $requests, 'spec' => $specific, 'specialPost' => $specialPost, 'sale' => $sale, 'favourite' => $favourite]);
    }
    public function showMyAccountRentPage($name, $locale)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $specific = User::where(['name' => $name])->first();
        $specialPost = Post::where(['post_owner' => $name, 'contract_type' => 'Rent', 'soldout_post' => 0])->paginate(50);
        $rent = Post::where(['post_owner' => $name, 'contract_type' => 'Rent', 'soldout_post' => 0])->get();
        $favourite = Favourite::where('user_id', $specific->id)->get();
        return view('showMyAccountRentPage')->with(['locale' => $locale, 'requests' => $requests, 'spec' => $specific, 'specialPost' => $specialPost, 'rent' => $rent, 'favourite' => $favourite]);
    }
    public function showMyAccountRentoutPage($name, $locale)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $specific = User::where(['name' => $name])->first();
        $specialPost = Post::where(['post_owner' => $name, 'contract_type' => 'Rent', 'soldout_post' => 2])->paginate(50);
        $rent = Post::where(['post_owner' => $name, 'soldout_post' => 2])->get();
        $favourite = Favourite::where('user_id', $specific->id)->get();
        return view('showMyAccountRentoutPage')->with(['locale' => $locale, 'requests' => $requests, 'spec' => $specific, 'specialPost' => $specialPost, 'rent' => $rent, 'favourite' => $favourite]);
    }
    public function showMyAccountFavouritePage($name, $locale)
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
        return view('showMyAccountFavouritePage')->with(['locale' => $locale, 'requests' => $requests, 'spec' => $specific, 'specialPost' => $specialPost, 'rent' => $rent, 'favourites' => $favourites]);
    }
    public function showEditPage($locale, $id)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        $specificData = Post::where(['id' => $id])->first();
        return view('editPost')->with(['locale' => $locale, 'requests' => $requests, 'specificData' => $specificData]);
    }
    public function editPost(editPostRequest $request, $locale, $id)
    {
        $validatedData = $request->validate([
            'file' => 'required',
            'file.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $adName = $request->title;
        $contractType = $request->contractType;
        $type = $request->type;
        if ($request->type == 'House') {
            $hol = serialize($request->checkboxH);
        } elseif ($request->type == 'Land') {
            $hol = serialize($request->checkboxL);
        } else {
            $hol = null;
        }
        $price = $request->price;
        $bedroom = $request->bedroom;
        $bathroom = $request->bathroom;
        $region = $request->region;
        $township = $request->township;
        $phone = $request->phone;
        $specialPost = $request->specialPost;
        $description = $request->description;
        $name = Auth::user()->name;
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
                        $post->hol = $hol;
                        $post->price = $price;
                        $post->bedroom = $bedroom;
                        $post->bathroom = $bathroom;
                        $post->phone = $phone;
                        $post->specialPost = "Yes";
                        $post->description = $description;
                        $post->save();
                        return redirect("/$locale/user/post/detail/page/$id")->with(['locale' => $locale, 'postDetails' => $postDetails, 'hol' => $hol, 'requests' => $requests, 'specificData' => $specificData]);
                    } else {
                        foreach ($sUsers as $su) {
                            if ($su->credit_points < 15000) {
                                return redirect('user/post/edit/page/' . $id)->with(['locale' => $locale, 'noSpecialPost' => 'Not enough Credit Points for Special Post. Buy More Credit Points.', 'requests' => $requests]);
                            } else {
                                $post = Post::find($id);
                                $post->title = $adName;
                                $post->contract_type = $contractType;
                                $post->type = $type;
                                $post->hol = $hol;
                                $post->price = $price;
                                $post->bedroom = $bedroom;
                                $post->bathroom = $bathroom;
                                $post->phone = $phone;
                                $post->specialPost = "Yes";
                                $post->description = $description;
                                $post->save();
                                User::where('name', $name)->update(array('credit_points' => DB::raw('credit_points-15000')));
                                return redirect("/$locale/user/post/detail/page/$id")->with(['locale' => $locale, 'postDetails' => $postDetails, 'hol' => $hol, 'requests' => $requests, 'specificData' => $specificData]);
                            }
                        }
                    }
                }
            } else if ($specialPost == "No") {
                $post = Post::find($id);
                $post->title = $adName;
                $post->contract_type = $contractType;
                $post->type = $type;
                $post->hol = $hol;
                $post->price = $price;
                $post->bedroom = $bedroom;
                $post->bathroom = $bathroom;
                $post->phone = $phone;
                $post->specialPost = "No";
                $post->description = $description;
                $post->save();
                return redirect("/$locale/user/post/detail/page/$id")->with(['locale' => $locale, 'postDetails' => $postDetails, 'hol' => $hol, 'requests' => $requests, 'specificData' => $specificData]);
            }
        } else if ($files == null) {
            if ($specialPost == "Yes") {
                foreach ($sPosts as $sp) {
                    if ($sp->specialPost == "Yes") {
                        $post = Post::find($id);
                        $post->title = $adName;
                        $post->contract_type = $contractType;
                        $post->type = $type;
                        $post->hol = $hol;
                        $post->price = $price;
                        $post->bedroom = $bedroom;
                        $post->bathroom = $bathroom;
                        $post->region = $region;
                        $post->township = $township;
                        $post->phone = $phone;
                        $post->specialPost = "Yes";
                        $post->description = $description;
                        $post->save();
                        return redirect("/$locale/user/post/detail/page/$id")->with(['locale' => $locale, 'postDetails' => $postDetails, 'hol' => $hol, 'requests' => $requests, 'specificData' => $specificData]);
                    } else {
                        foreach ($sUsers as $su) {
                            if ($su->credit_points < 15000) {
                                return redirect('user/post/edit/page/' . $id)->with(['locale' => $locale, 'noSpecialPost' => 'Not enough Credit Points for Special Post. Buy More Credit Points.', 'requests' => $requests]);
                            } else {
                                $post = Post::find($id);
                                $post->title = $adName;
                                $post->contract_type = $contractType;
                                $post->type = $type;
                                $post->hol = $hol;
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
                                return redirect("/$locale/user/post/detail/page/$id")->with(['locale' => $locale, 'postDetails' => $postDetails, 'hol' => $hol, 'requests' => $requests, 'specificData' => $specificData]);
                            }
                        }
                    }
                }
            } else if ($specialPost == "No") {
                $post = Post::find($id);
                $post->title = $adName;
                $post->contract_type = $contractType;
                $post->type = $type;
                $post->hol = $hol;
                $post->price = $price;
                $post->bedroom = $bedroom;
                $post->bathroom = $bathroom;
                $post->region = $region;
                $post->township = $township;
                $post->phone = $phone;
                $post->specialPost = "No";
                $post->description = $description;
                $post->save();
                return redirect("/$locale/user/post/detail/page/$id")->with(['locale' => $locale, 'postDetails' => $postDetails, 'hol' => $hol, 'requests' => $requests, 'specificData' => $specificData]);
            }
        } else if ($region == null && $township == null) {
            if ($specialPost == "Yes") {
                foreach ($sPosts as $sp) {
                    if ($sp->specialPost == "Yes") {
                        $post = Post::find($id);
                        $post->title = $adName;
                        $post->contract_type = $contractType;
                        $post->type = $type;
                        $post->hol = $hol;
                        $post->price = $price;
                        $post->bedroom = $bedroom;
                        $post->bathroom = $bathroom;
                        $post->imgs = serialize($fileAry);
                        $post->phone = $phone;
                        $post->specialPost = "Yes";
                        $post->description = $description;
                        $post->save();
                        return redirect("/$locale/user/post/detail/page/$id")->with(['locale' => $locale, 'postDetails' => $postDetails, 'hol' => $hol, 'requests' => $requests, 'specificData' => $specificData]);
                    } else {
                        foreach ($sUsers as $su) {
                            if ($su->credit_points < 15000) {
                                return redirect('user/post/edit/page/' . $id)->with(['locale' => $locale, 'noSpecialPost' => 'Not enough Credit Points for Special Post. Buy More Credit Points.', 'requests' => $requests]);
                            } else {
                                $post = Post::find($id);
                                $post->title = $adName;
                                $post->contract_type = $contractType;
                                $post->type = $type;
                                $post->hol = $hol;
                                $post->price = $price;
                                $post->bedroom = $bedroom;
                                $post->bathroom = $bathroom;
                                $post->imgs = serialize($fileAry);
                                $post->phone = $phone;
                                $post->specialPost = "Yes";
                                $post->description = $description;
                                $post->save();
                                User::where('name', $name)->update(array('credit_points' => DB::raw('credit_points-15000')));
                                return redirect("/$locale/user/post/detail/page/$id")->with(['locale' => $locale, 'postDetails' => $postDetails, 'hol' => $hol, 'requests' => $requests, 'specificData' => $specificData]);
                            }
                        }
                    }
                }
            } else if ($specialPost == "No") {
                $post = Post::find($id);
                $post->title = $adName;
                $post->contract_type = $contractType;
                $post->type = $type;
                $post->hol = $hol;
                $post->price = $price;
                $post->bedroom = $bedroom;
                $post->bathroom = $bathroom;
                $post->imgs = serialize($fileAry);
                $post->phone = $phone;
                $post->specialPost = "No";
                $post->description = $description;
                $post->save();
                return redirect("/$locale/user/post/detail/page/$id")->with(['locale' => $locale, 'postDetails' => $postDetails, 'hol' => $hol, 'requests' => $requests, 'specificData' => $specificData]);
            }
        } else {
            if ($specialPost == "Yes") {
                foreach ($sPosts as $sp) {
                    if ($sp->specialPost == "Yes") {
                        $post = Post::find($id);
                        $post->title = $adName;
                        $post->contract_type = $contractType;
                        $post->type = $type;
                        $post->hol = $hol;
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
                        return redirect("/$locale/user/post/detail/page/$id")->with(['locale' => $locale, 'postDetails' => $postDetails, 'hol' => $hol, 'requests' => $requests, 'specificData' => $specificData]);
                    } else {
                        foreach ($sUsers as $su) {
                            if ($su->credit_points < 15000) {
                                return redirect('user/post/edit/page/' . $id)->with(['locale' => $locale, 'noSpecialPost' => 'Not enough Credit Points for Special Post. Buy More Credit Points.', 'requests' => $requests]);
                            } else {
                                $post = Post::find($id);
                                $post->title = $adName;
                                $post->contract_type = $contractType;
                                $post->type = $type;
                                $post->hol = $hol;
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
                                return redirect("/$locale/user/post/detail/page/$id")->with(['locale' => $locale, 'postDetails' => $postDetails, 'hol' => $hol, 'requests' => $requests, 'specificData' => $specificData]);
                            }
                        }
                    }
                }
            } else if ($specialPost == "No") {
                $post = Post::find($id);
                $post->title = $adName;
                $post->contract_type = $contractType;
                $post->type = $type;
                $post->hol = $hol;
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
                return redirect("/$locale/user/post/detail/page/$id")->with(['locale' => $locale, 'postDetails' => $postDetails, 'hol' => $hol, 'requests' => $requests, 'specificData' => $specificData]);
            }
        }
        return redirect($locale . "/$locale/user/post/detail/page/$id")->with(['locale' => $locale, 'postDetails' => $postDetails, 'hol' => $hol, 'requests' => $requests, 'specificData' => $specificData]);
    }
    public function howToUse($locale)
    {
        $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
        return view('howToUse')->with(['locale' => $locale, 'requests' => $requests]);
    }
    public function addToFavourite(Request $request, $locale)
    {
        $post_id = $request->get('post_id');
        if (Auth::user()->name !== null) {
            $name = Auth::user()->name;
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
            if (Auth::user()->name !== null) {
                $name = Auth::user()->name;
                $userDetails = User::where('name', $name)->first();
                $favourites = DB::select("SELECT * FROM favourites WHERE user_id=? AND post_id=?", [$userDetails->id, $post_id]);
                return view('postDetail')->with(['locale' => $locale, 'postDetails' => $postDetails, 'count' => $count, 'requests' => $requests, 'favourites' => $favourites]);
            }
            return view('postDetail')->with(['locale' => $locale, 'postDetails' => $postDetails, 'count' => $count, 'requests' => $requests, 'success' => 0]);
        }
    }
}
