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
Route::get('/login','b_dashboardController@login');
Route::get('/dashboard','b_dashboardController@index');
Route::resource('/contacts','ContactController');

Route::get('/mail','b_dashboardController@mail');
Route::get('/send-mail',function(){
    $details = [
        "title" => "Mail from PGM",
        'body' => "This is my body send from laravel framework"
    ];
    \Mail::to('addiydoeh@gmail.com')->send(new \App\Mail\DuckMail($details));
    echo "Email has been sent";
});