<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::apiResources([
    'pages' => 'API\PagesController',
    'categories' => 'API\CategoriesController',
]);

// News routes
Route::apiResource('news', 'API\NewsController')->only(['index', 'store', 'show', 'destroy']);
Route::post('/news/{news}', 'API\NewsController@update');

// Property routes
Route::apiResource('properties', 'API\PropertiesToBuy')->only(['index', 'store', 'show', 'destroy']);
Route::post('/properties/{property}', 'API\PropertiesToBuy@update');

// Slide routes
Route::apiResource('slides', 'API\SlidesController')->only(['index', 'store', 'show', 'destroy']);
Route::post('/slides/{slide}', 'API\SlidesController@update');