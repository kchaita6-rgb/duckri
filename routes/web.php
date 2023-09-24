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
/* Mail */
Route::get('/send-mail','b_mailController@sendMail');
Route::resource('/contacts','ContactController');