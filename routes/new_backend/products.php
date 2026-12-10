<?php

use Illuminate\Support\Facades\Route;

// Products
Route::get('/products', 'ProductController@index')->name('new-backend.products');
Route::get('/products/create', 'ProductController@create')->name('new-backend.products.create');
Route::post('/products', 'ProductController@store')->name('new-backend.products.store');
Route::get('/products/{id}', 'ProductController@show')->name('new-backend.products.show')->where('id', '[0-9]+');
Route::get('/products/{id}/edit', 'ProductController@edit')->name('new-backend.products.edit')->where('id', '[0-9]+');
Route::put('/products/{id}', 'ProductController@update')->name('new-backend.products.update')->where('id', '[0-9]+');
Route::delete('/products/{id}', 'ProductController@destroy')->name('new-backend.products.destroy')->where('id', '[0-9]+');
Route::post('/products/{id}/media', 'ProductController@uploadMedia')->name('new-backend.products.media.upload')->where('id', '[0-9]+');
Route::delete('/products/{id}/media/{pictureId}', 'ProductController@deleteMedia')->name('new-backend.products.media.delete')->where(['id' => '[0-9]+', 'pictureId' => '[0-9]+']);

// Machines (solution)
Route::get('/machines', 'MachineController@index')->name('new-backend.machines');
Route::get('/machines/create', 'MachineController@create')->name('new-backend.machines.create');
Route::post('/machines', 'MachineController@store')->name('new-backend.machines.store');
Route::get('/machines/{id}', 'MachineController@show')->name('new-backend.machines.show')->where('id', '[0-9]+');
Route::get('/machines/{id}/edit', 'MachineController@edit')->name('new-backend.machines.edit')->where('id', '[0-9]+');
Route::put('/machines/{id}', 'MachineController@update')->name('new-backend.machines.update')->where('id', '[0-9]+');
Route::delete('/machines/{id}', 'MachineController@destroy')->name('new-backend.machines.destroy')->where('id', '[0-9]+');
Route::post('/machines/{id}/images', 'MachineController@uploadImage')->name('new-backend.machines.images.store')->where('id', '[0-9]+');
Route::delete('/machines/{id}/images/{imageId}', 'MachineController@deleteImage')->name('new-backend.machines.images.destroy')->where(['id' => '[0-9]+', 'imageId' => '[0-9]+']);

// Catalog Taxonomies (Types, Categories, Brands)
Route::get('/products/taxonomies', 'CatalogTaxonomyController@index')->name('new-backend.taxonomies');
Route::get('/categories/by-type', 'CatalogTaxonomyController@categoriesByType')->name('new-backend.categories.by_type');

Route::post('/types', 'CatalogTaxonomyController@storeType')->name('new-backend.types.store');
Route::put('/types/{id}', 'CatalogTaxonomyController@updateType')->name('new-backend.types.update')->where('id', '[0-9]+');
Route::delete('/types/{id}', 'CatalogTaxonomyController@destroyType')->name('new-backend.types.destroy')->where('id', '[0-9]+');

Route::post('/categories', 'CatalogTaxonomyController@storeCategory')->name('new-backend.categories.store');
Route::put('/categories/{id}', 'CatalogTaxonomyController@updateCategory')->name('new-backend.categories.update')->where('id', '[0-9]+');
Route::delete('/categories/{id}', 'CatalogTaxonomyController@destroyCategory')->name('new-backend.categories.destroy')->where('id', '[0-9]+');

Route::post('/brands', 'CatalogTaxonomyController@storeBrand')->name('new-backend.brands.store');
Route::put('/brands/{id}', 'CatalogTaxonomyController@updateBrand')->name('new-backend.brands.update')->where('id', '[0-9]+');
Route::delete('/brands/{id}', 'CatalogTaxonomyController@destroyBrand')->name('new-backend.brands.destroy')->where('id', '[0-9]+');
