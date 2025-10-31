<?php
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */
// set locale
if (in_array(Request::segment(1), ['en', 'my'])) {
    App::setLocale(Request::segment(1));
} else {
    // set default / fallback locale
    App::setLocale('en');
}

Route::get('/', function () {
    
    return redirect(App()->getLocale());
});

Route::group(['prefix' => '{locale}', 'where' => ['locale' => '[a-zA-Z]{2}']], function () {
    Route::get('/home', 'HomeController@index')->name('home');

    Route::get('/', 'myController@index');

    Route::get('/user/upload/post', 'myController@uploadPostPage');
    Route::post('/user/upload/post', 'myController@uploadPost');

    Route::get('/user/admin/dashboard/page', 'adminController@adminDashboard');
    Route::get('/user/post/detail/page/{id}', 'myController@postDetail');
    Route::post('/user/post/detail/page/{id}', 'myController@postOut');
    Route::get('/user/sell/page', 'myController@showSellPage');
    Route::get('/user/sell/search', 'myController@sellPage');

    Route::get('/user/rent/page', 'myController@showRentPage');
    Route::get('/user/rent/search', 'myController@rentPage');

    Route::get('/user/homr/page', 'myController@showHomrPage');
    Route::get('/user/fo/page', 'myController@showforOfficePage');
    Route::get('/user/fr/page', 'myController@showforRestPage');

    Route::get('/user/lomr/page', 'myController@showLomrPage');
    Route::get('/user/fol/page', 'myController@showforOfficelPage');
    Route::get('/user/fbl/page', 'myController@showforBotPage');
    Route::get('/user/frl/page', 'myController@showforRestlPage');

    Route::get('/user/agent/page', 'myController@showAgentPage');
    Route::get('/user/agent/search', 'myController@searchAgent');
    Route::get('/user/agent/detail/page/{id}', 'myController@showAgentDetailPage');
    Route::get('/user/agent/detail/sell/page/{id}', 'myController@showAgentDetailSalePage');
    Route::get('/user/agent/detail/rent/page/{id}', 'myController@showAgentDetailRentPage');
    Route::get('/user/buy/credit/page', 'myController@showCreditPage');
    Route::post('/user/buy/credit/page', 'myController@requestCredit');
    Route::get('/user/show/myAccount/page/{name}', 'myController@showMyAccount');
    Route::get('/user/show/myAccount/page/sell/page/{name}', 'myController@showMyAccountSellPage');
    Route::get('/user/show/myAccount/page/soldout/page/{name}', 'myController@showMyAccountSoldoutPage');
    Route::get('/user/show/myAccount/page/rent/page/{name}', 'myController@showMyAccountRentPage');
    Route::get('/user/show/myAccount/page/rentout/page/{name}', 'myController@showMyAccountRentoutPage');
    Route::get('/user/show/myAccount/page/favourite/page/{name}', 'myController@showMyAccountFavouritePage');
    Route::get('/user/admin/allPost/page', 'adminController@showAllPostPage');
    Route::get('user/post/edit/page/{id}', 'myController@showEditPage');
    Route::post('user/post/edit/page/{id}', 'myController@editPost');
    Route::get('/user/show/howtouse', 'myController@howToUse');
    Route::post('addtofavourite', 'myController@addToFavourite');

    // News routes
    Route::get('/news/category/{id}', 'API\NewsController@showNewsCategory');
    Route::get('/news/{id}', 'API\NewsController@show');

    Route::get('/pages/{id}', 'API\PagesController@show');

    // Dashboard
    Route::group(['prefix' => 'dash', 'middleware' => ['auth', 'admin']], function () {
        Route::get('/', 'dashboardController@index')->name('dash');
    });

    // Actions that admins can perform
    Route::group(['middleware' => 'auth'], function () {
        Route::get('/property/{id}/sold', 'PropertiesController@sold');
        Route::get('/property/{id}/delete', 'PropertiesController@destroy');

        Route::group(['middleware' => 'admin'], function () {
            Route::get('/user/buy/credit/request/page', 'myController@showRequestPage');
            Route::get('/user/buy/credit/request/page/{id}', 'myController@approveRequest');
        });

    });
});

// Auth routes
Auth::routes();
