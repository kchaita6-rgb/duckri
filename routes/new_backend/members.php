<?php

use Illuminate\Support\Facades\Route;

Route::get('/members', 'MemberController@index')->name('new-backend.members');
Route::post('/members/filter', 'MemberController@filter')->name('new-backend.members.filter');
Route::get('/members/create', 'MemberController@create')->name('new-backend.members.create');
Route::post('/members', 'MemberController@store')->name('new-backend.members.store');
Route::get('/members/{id}', 'MemberController@show')->where('id', '[0-9]+')->name('new-backend.members.show');
Route::get('/members/{id}/edit', 'MemberController@edit')->where('id', '[0-9]+')->name('new-backend.members.edit');
Route::put('/members/{id}', 'MemberController@update')->where('id', '[0-9]+')->name('new-backend.members.update');
Route::put('/members/{id}/status', 'MemberController@toggleStatus')->where('id', '[0-9]+')->name('new-backend.members.status');
Route::delete('/members/{id}', 'MemberController@destroy')->where('id', '[0-9]+')->name('new-backend.members.destroy');
Route::put('/members/{id}/password', 'MemberController@updatePassword')->where('id', '[0-9]+')->name('new-backend.members.password');

Route::post('/members/{id}/addresses', 'MemberController@storeAddress')->where('id', '[0-9]+')->name('new-backend.members.addresses.store');
Route::put('/members/{id}/addresses/{addressId}', 'MemberController@updateAddress')->where(['id' => '[0-9]+', 'addressId' => '[0-9]+'])->name('new-backend.members.addresses.update');
Route::delete('/members/{id}/addresses/{addressId}', 'MemberController@destroyAddress')->where(['id' => '[0-9]+', 'addressId' => '[0-9]+'])->name('new-backend.members.addresses.destroy');
