<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\adminLoginRequest;
use DB;
use App\User;
use App\Post;
use Datatables;

class adminController extends Controller
{
  public function showLoginPage()
  {
    $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
    return view('admin/adminLogin')->with(['requests' => $requests]);
  }

  public function adminLogin(adminLoginRequest $request)
  {
    $username = $request->get('adminUsername');
    $password = $request->get('adminPassword');

    $admins = DB::select("SELECT * FROM users WHERE name=?", [$username]);
    $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);

    foreach ($admins as $admin) {
      $innerName = $admin->name;
      $innerPass = decrypt($admin->password);
      $isAdmin = $admin->is_admin;
      if ($username === $innerName && $password === $innerPass && $isAdmin == 1) {
        session(['username' => $username, 'admin' => $username]);
      } else {
        return redirect('/user/admin/login/page')->with(['loginFail' => 'Login Failed, Try Again!', 'requests' => $requests]);
      }

      $allUsers = User::all()->sortBy('name');
      $allPosts = Post::all();
      session(['username' => $username, 'admin' => $username]);
      return redirect('/user/admin/dashboard/page')->with(['users' => $allUsers, 'admin' => $username, 'posts' => $allPosts, 'requests' => $requests]);
    }
  }

  public function adminDashboard(Request $request)
  {
    $username = $request->get('adminUsername');
    $allUsers = User::all()->sortBy('name');
    $allPosts = Post::all();

    $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);

    return view('admin/adminDashboard')->with(['users' => $allUsers, 'admin' => $username, 'posts' => $allPosts, 'requests' => $requests]);
  }

  // public function addFreePosts(){
  //     // $username = $request->get('adminUsername');
  //     // $allUsers = User::all()->sortBy('name');
  //     // $allPosts = Post::all();

  //     // $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);

  //     // $addTenPosts = DB::update("UPDATE users SET free_post=?", [10]);

  //     // return redirect('/user/admin/dashboard/page')->with(['users'=>$allUsers, 'admin'=>$username, 'posts'=>$allPosts, 'requests'=>$requests]);

  //     return "Oh! It's Fucking Success";
  // }

  #This is Admin All Posts Page


  //   public function showAllPostPage(Request $request) {

  //     $posts = Post::orderBy('created_at', 'DESC')->get();

  //     return DataTables::of($posts)
//     ->rawColumns(['action'])
//     ->make(true);

  //     return view('admin/adminAllPostPage');
//   }

  // public function showAllPostPage()
  //   {
  // 	$posts = Post::orderBy('created_at', 'DESC')->get();
  // 	$requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
  //       $salePosts = Post::where(['contract_type'=>'Sell'])->orderBy('created_at', 'DESC')->get();
  //       $rentPosts = Post::where(['contract_type'=>'Rent'])->orderBy('created_at', 'DESC')->get();

  //       $yangon = Post::where(['region'=>'Yangon'])->get();
  //       $mandalay = Post::where(['region'=>'Mandalay'])->get();
  //       $bago = Post::where(['region'=>'Bago'])->get();
  //       $ayeyarwady = Post::where(['region'=>'Ayeyarwady'])->get();
  //       $magway = Post::where(['region'=>'Magway'])->get();
  //       $sagaing = Post::where(['region'=>'Sagaing'])->get();
  //       $tanintharyi = Post::where(['region'=>'Tanintharyi'])->get();
  //       $shan = Post::where(['region'=>'Shan'])->get();
  //       $kayin = Post::where(['region'=>'Kayin'])->get();
  //       $mon = Post::where(['region'=>'Mon'])->get();
  //       $rakhine = Post::where(['region'=>'Rakhine'])->get();
  //       $chin = Post::where(['region'=>'Chin'])->get();
  //       $kachin = Post::where(['region'=>'Kachin'])->get();
  //       $kayah = Post::where(['region'=>'Kayah'])->get();   


  //       # This is for sales by region table
  //       $s_yangon = Post::where(['region'=>'Yangon', 'contract_type'=>'Sell'])->get();
  //       $s_mandalay = Post::where(['region'=>'Mandalay', 'contract_type'=>'Sell'])->get();
  //       $s_bago = Post::where(['region'=>'Bago', 'contract_type'=>'Sell'])->get();
  //       $s_ayeyarwady = Post::where(['region'=>'Ayeyarwady', 'contract_type'=>'Sell'])->get();
  //       $s_magway = Post::where(['region'=>'Magway', 'contract_type'=>'Sell'])->get();
  //       $s_sagaing = Post::where(['region'=>'Sagaing', 'contract_type'=>'Sell'])->get();
  //       $s_tanintharyi = Post::where(['region'=>'Tanintharyi', 'contract_type'=>'Sell'])->get();
  //       $s_shan = Post::where(['region'=>'Shan', 'contract_type'=>'Sell'])->get();
  //       $s_kayin = Post::where(['region'=>'Kayin', 'contract_type'=>'Sell'])->get();
  //       $s_mon = Post::where(['region'=>'Mon'])->get();
  //       $s_rakhine = Post::where(['region'=>'Rakhine', 'contract_type'=>'Sell'])->get();
  //       $s_chin = Post::where(['region'=>'Chin', 'contract_type'=>'Sell'])->get();
  //       $s_kachin = Post::where(['region'=>'Kachin', 'contract_type'=>'Sell'])->get();
  //       $s_kayah = Post::where(['region'=>'Kayah', 'contract_type'=>'Sell'])->get();


  //       # This is for rent by region table
  //       $r_yangon = Post::where(['region'=>'Yangon', 'contract_type'=>'Rent'])->get();
  //       $r_mandalay = Post::where(['region'=>'Mandalay', 'contract_type'=>'Rent'])->get();
  //       $r_bago = Post::where(['region'=>'Bago', 'contract_type'=>'Rent'])->get();
  //       $r_ayeyarwady = Post::where(['region'=>'Ayeyarwady', 'contract_type'=>'Rent'])->get();
  //       $r_magway = Post::where(['region'=>'Magway', 'contract_type'=>'Rent'])->get();
  //       $r_sagaing = Post::where(['region'=>'Sagaing', 'contract_type'=>'Rent'])->get();
  //       $r_tanintharyi = Post::where(['region'=>'Tanintharyi', 'contract_type'=>'Rent'])->get();
  //       $r_shan = Post::where(['region'=>'Shan', 'contract_type'=>'Rent'])->get();
  //       $r_kayin = Post::where(['region'=>'Kayin', 'contract_type'=>'Rent'])->get();
  //       $r_mon = Post::where(['region'=>'Mon'])->get();
  //       $r_rakhine = Post::where(['region'=>'Rakhine', 'contract_type'=>'Rent'])->get();
  //       $r_chin = Post::where(['region'=>'Chin', 'contract_type'=>'Rent'])->get();
  //       $r_kachin = Post::where(['region'=>'Kachin', 'contract_type'=>'Rent'])->get();
  //       $r_kayah = Post::where(['region'=>'Kayah', 'contract_type'=>'Rent'])->get();


  //       # This is for sold out by region table
  //       $so_yangon = Post::where(['region'=>'Yangon', 'soldout_post'=>1])->get();
  //       $so_mandalay = Post::where(['region'=>'Mandalay', 'soldout_post'=>1])->get();
  //       $so_bago = Post::where(['region'=>'Bago', 'soldout_post'=>1])->get();
  //       $so_ayeyarwady = Post::where(['region'=>'Ayeyarwady', 'soldout_post'=>1])->get();
  //       $so_magway = Post::where(['region'=>'Magway', 'soldout_post'=>1])->get();
  //       $so_sagaing = Post::where(['region'=>'Sagaing', 'soldout_post'=>1])->get();
  //       $so_tanintharyi = Post::where(['region'=>'Tanintharyi', 'soldout_post'=>1])->get();
  //       $so_shan = Post::where(['region'=>'Shan', 'soldout_post'=>1])->get();
  //       $so_kayin = Post::where(['region'=>'Kayin', 'soldout_post'=>1])->get();
  //       $so_mon = Post::where(['region'=>'Mon', 'soldout_post'=>1])->get();
  //       $so_rakhine = Post::where(['region'=>'Rakhine', 'soldout_post'=>1])->get();
  //       $so_chin = Post::where(['region'=>'Chin', 'soldout_post'=>1])->get();
  //       $so_kachin = Post::where(['region'=>'Kachin', 'soldout_post'=>1])->get();
  //       $so_kayah = Post::where(['region'=>'Kayah', 'soldout_post'=>1])->get();

  //       # This is for rent out by region table
  //       $ro_yangon = Post::where(['region'=>'Yangon', 'soldout_post'=>2])->get();
  //       $ro_mandalay = Post::where(['region'=>'Mandalay', 'soldout_post'=>2])->get();
  //       $ro_bago = Post::where(['region'=>'Bago', 'soldout_post'=>2])->get();
  //       $ro_ayeyarwady = Post::where(['region'=>'Ayeyarwady', 'soldout_post'=>2])->get();
  //       $ro_magway = Post::where(['region'=>'Magway', 'soldout_post'=>2])->get();
  //       $ro_sagaing = Post::where(['region'=>'Sagaing', 'soldout_post'=>2])->get();
  //       $ro_tanintharyi = Post::where(['region'=>'Tanintharyi', 'soldout_post'=>2])->get();
  //       $ro_shan = Post::where(['region'=>'Shan', 'soldout_post'=>2])->get();
  //       $ro_kayin = Post::where(['region'=>'Kayin', 'soldout_post'=>2])->get();
  //       $ro_mon = Post::where(['region'=>'Mon', 'soldout_post'=>2])->get();
  //       $ro_rakhine = Post::where(['region'=>'Rakhine', 'soldout_post'=>2])->get();
  //       $ro_chin = Post::where(['region'=>'Chin', 'soldout_post'=>2])->get();
  //       $ro_kachin = Post::where(['region'=>'Kachin', 'soldout_post'=>2])->get();
  //       $ro_kayah = Post::where(['region'=>'Kayah', 'soldout_post'=>2])->get();

  //       # This is for sold out by region table

  //       $soldoutPosts = Post::where(['soldout_post'=>1])->get();
  // 	$rentoutPosts = Post::where(['soldout_post'=>2])->get();

  //       if(request()->ajax())
  //       {
  //           return DataTables()->of($posts)
  //                   ->addColumn('edit', function($posts){
  //                       $button = '<a class="postlink" href="#"><i class="far fa-edit"></i></a>';
  //                       return $button;
  //                   })
  //                   ->rawColumns(['edit'])
  //                   ->make(true);
  // 	}
  //       return view('admin/adminAllPostPage')->with(['requests'=>$requests, 'posts'=>$posts, 'salePosts'=>$salePosts, 'rentPosts'=>$rentPosts, 'soldoutPosts'=>$soldoutPosts, 'rentoutPosts'=>$rentoutPosts, 'yangon'=>$yangon, 'mandalay'=>$mandalay, 'bago'=>$bago, 'ayeyarwady'=>$ayeyarwady, 'magway'=>$magway, 'sagaing'=>$sagaing, 'tanintharyi'=>$tanintharyi, 'shan'=>$shan, 'kayin'=>$kayin, 'mon'=>$mon, 'rakhine'=>$rakhine, 'chin'=>$chin, 'kachin'=>$kachin, 'kayah'=>$kayah, 's_yangon'=>$s_yangon, 's_mandalay'=>$s_mandalay, 's_bago'=>$s_bago, 's_ayeyarwady'=>$s_ayeyarwady, 's_magway'=>$s_magway, 's_sagaing'=>$s_sagaing, 's_tanintharyi'=>$s_tanintharyi, 's_shan'=>$s_shan, 's_kayin'=>$s_kayin, 's_mon'=>$s_mon, 's_rakhine'=>$s_rakhine, 's_chin'=>$s_chin, 's_kachin'=>$s_kachin, 's_kayah'=>$s_kayah, 'r_yangon'=>$r_yangon, 'r_mandalay'=>$r_mandalay, 'r_bago'=>$r_bago, 'r_ayeyarwady'=>$r_ayeyarwady, 'r_magway'=>$r_magway, 'r_sagaing'=>$r_sagaing, 'r_tanintharyi'=>$r_tanintharyi, 'r_shan'=>$r_shan, 'r_kayin'=>$r_kayin, 'r_mon'=>$r_mon, 'r_rakhine'=>$r_rakhine, 'r_chin'=>$r_chin, 'r_kachin'=>$r_kachin, 'r_kayah'=>$r_kayah,

  // 	'so_yangon'=>$so_yangon, 'so_mandalay'=>$so_mandalay, 'so_bago'=>$so_bago, 'so_ayeyarwady'=>$so_ayeyarwady, 'so_magway'=>$so_magway, 'so_sagaing'=>$so_sagaing, 'so_tanintharyi'=>$so_tanintharyi, 'so_shan'=>$so_shan, 'so_kayin'=>$so_kayin, 'so_mon'=>$so_mon, 'so_rakhine'=>$so_rakhine, 'so_chin'=>$so_chin, 'so_kachin'=>$so_kachin, 'so_kayah'=>$so_kayah,

  // 	'ro_yangon'=>$ro_yangon, 'ro_mandalay'=>$ro_mandalay, 'ro_bago'=>$ro_bago, 'ro_ayeyarwady'=>$ro_ayeyarwady, 'ro_magway'=>$ro_magway, 'ro_sagaing'=>$ro_sagaing, 'ro_tanintharyi'=>$ro_tanintharyi, 'ro_shan'=>$ro_shan, 'ro_kayin'=>$ro_kayin, 'ro_mon'=>$ro_mon, 'ro_rakhine'=>$ro_rakhine, 'ro_chin'=>$ro_chin, 'ro_kachin'=>$ro_kachin, 'ro_kayah'=>$ro_kayah]);
  //   }

  public function showAllPostPage($locale)
  {
    $requests = DB::select("SELECT * FROM credits WHERE approved=?", [0]);
    $posts = Post::all();

    if (request()->ajax()) {
      return DataTables()->of($posts)
        ->addColumn('edit', function ($post) use ($locale) {
          return "<a class='postlink' href='/{$locale}/user/post/edit/page/{$post->id}'><i class='far fa-edit'></i></a>";
        })
        ->rawColumns(['edit'])
        ->make(true);
    }

    return view('admin/adminAllPostPage')->with(['locale' => $locale, 'posts' => $posts]);
  }

}

