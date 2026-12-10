<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/new-backend/dashboard');
});

Route::get('/dashboard', 'DashboardController@index')->name('new-backend.dashboard');
Route::get('/production', 'ProductionController@index')->name('new-backend.production');

Route::post('/queue/save', 'ProductionController@saveQueue');
Route::post('/queue/{id}/status', 'ProductionController@updateQueueStatus');
Route::delete('/queue/{id}', 'ProductionController@deleteQueue');

Route::post('/stock/save', 'ProductionController@saveStock');
Route::post('/stock/{id}/adjust', 'ProductionController@adjustStock');

Route::post('/machine/save', 'ProductionController@saveMachineSchedule');
Route::post('/machine/{id}/status', 'ProductionController@updateMachineScheduleStatus');
Route::delete('/machine/{id}', 'ProductionController@deleteMachineSchedule');

Route::get('/staff-profile', 'StaffProfileController@show')->name('new-backend.staff_profile');
Route::put('/staff-profile', 'StaffProfileController@updateProfile')->name('new-backend.staff_profile.update');
Route::put('/staff-profile/password', 'StaffProfileController@updatePassword')->name('new-backend.staff_update_password');
