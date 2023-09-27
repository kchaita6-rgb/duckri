<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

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

Route::get('/', function () {
    return view('welcome');
});

/* Backend rount */
Route::match(['get','post'], '/backend-login','b_dashboardController@login');
Route::get('/backend-logout','b_dashboardController@logout');

Route::get('/dashboard','b_dashboardController@index');
Route::get('/member','b_dashboardController@list_member');
Route::get('/member_edit/{id}','b_dashboardController@member_edit');
Route::match(['get','post'], '/member_update','b_dashboardController@member_update');

Route::get('/listproduct','b_goodsController@listproduct');
Route::get('/viewproduct','b_goodsController@viewproduct');

Route::get('/listmachine','b_dashboardController@index');
Route::get('/newproduct','b_dashboardController@index');
Route::get('/newmachine','b_dashboardController@index');

Route::get('/list_order','b_dashboardController@index');
Route::get('/list_quotation','b_dashboardController@index');

Route::get('/link_program','b_dashboardController@index');
Route::get('/article_manage','b_dashboardController@index');

Route::get('/setting_profile','b_dashboardController@index');
Route::get('/widgets', function(){
    return view('backend/dashboard/404');
});

/* Mail */
Route::get('/send-mail','b_mailController@sendMail');
Route::resource('/contacts','ContactController');

/**
 * Backend 404 Errors
 */
Route::fallback(function () {
    return view('backend/dashboard/404');
});