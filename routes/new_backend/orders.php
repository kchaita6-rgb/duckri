<?php

use Illuminate\Support\Facades\Route;

// Orders Hub & CRUD
Route::get('/orders', 'OrderController@index')->name('new-backend.orders');
Route::get('/orders/create', 'OrderController@create')->name('new-backend.orders.create');
Route::post('/orders', 'OrderController@store')->name('new-backend.orders.store');
Route::get('/orders/{id}', 'OrderController@show')->where('id', '[0-9]+')->name('new-backend.orders.show');
Route::get('/orders/{id}/edit', 'OrderController@edit')->where('id', '[0-9]+')->name('new-backend.orders.edit');
Route::put('/orders/{id}', 'OrderController@update')->where('id', '[0-9]+')->name('new-backend.orders.update');
Route::delete('/orders/{id}', 'OrderController@destroy')->where('id', '[0-9]+')->name('new-backend.orders.destroy');
Route::get('/orders/{id}/print', 'OrderController@printOrder')->where('id', '[0-9]+')->name('new-backend.orders.print');
Route::post('/orders/{id}/status', 'OrderController@updateOrderStatus')->where('id', '[0-9]+')->name('new-backend.orders.status');

// Preserved M1 AJAX status endpoint
Route::post('/order/{id}/status', 'OrderController@updateOrderStatus')->where('id', '[0-9]+');

// Quotations CRUD
Route::get('/quotations', 'OrderController@quotationsIndex')->name('new-backend.quotations');
Route::get('/quotations/create', 'OrderController@createQuotation')->name('new-backend.quotations.create');
Route::post('/quotations', 'OrderController@storeQuotation')->name('new-backend.quotations.store');
Route::get('/quotations/{id}', 'OrderController@showQuotation')->where('id', '[0-9]+')->name('new-backend.quotations.show');
Route::get('/quotations/{id}/edit', 'OrderController@editQuotation')->where('id', '[0-9]+')->name('new-backend.quotations.edit');
Route::put('/quotations/{id}', 'OrderController@updateQuotation')->where('id', '[0-9]+')->name('new-backend.quotations.update');
Route::delete('/quotations/{id}', 'OrderController@destroyQuotation')->where('id', '[0-9]+')->name('new-backend.quotations.destroy');
Route::get('/quotations/{id}/print', 'OrderController@printQuotation')->where('id', '[0-9]+')->name('new-backend.quotations.print');
Route::post('/quotations/{id}/status', 'OrderController@updateQuotationStatus')->where('id', '[0-9]+')->name('new-backend.quotations.status');

// Preserved M1 AJAX status endpoint
Route::post('/quotation/{id}/status', 'OrderController@updateQuotationStatus')->where('id', '[0-9]+');
