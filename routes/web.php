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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', 'fn_page_control@home');
Route::get('/home', 'fn_page_control@home');
Route::get('/project', 'fn_page_control@project');
Route::get('/product', 'fn_page_control@product');
Route::get('/products', 'fn_page_control@products');
Route::get('/service', 'fn_page_control@service');
Route::get('/blogs', 'fn_page_control@blogs');
Route::get('/blog', 'fn_page_control@blog');
Route::get('/contact', 'fn_page_control@contact');
Route::get('/cart', 'fn_page_control@cart');
Route::get('/checkout', 'fn_page_control@checkout');
Route::get('/about', 'fn_page_control@about');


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