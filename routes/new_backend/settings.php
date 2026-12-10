<?php

use Illuminate\Support\Facades\Route;

// Shared settings routes (accessible to both role 4 and role 8 under CheckNewMaster)
Route::get('/settings', 'SettingsController@index')->name('new-backend.settings');

// Blog / Articles CRUD & cover image management
Route::get('/settings/articles', 'SettingsController@articles')->name('new-backend.settings.articles');
Route::get('/settings/articles/create', 'SettingsController@createArticle')->name('new-backend.settings.articles.create');
Route::post('/settings/articles', 'SettingsController@storeArticle')->name('new-backend.settings.articles.store');
Route::get('/settings/articles/{id}/edit', 'SettingsController@editArticle')->where('id', '[0-9]+')->name('new-backend.settings.articles.edit');
Route::put('/settings/articles/{id}', 'SettingsController@updateArticle')->where('id', '[0-9]+')->name('new-backend.settings.articles.update');
Route::delete('/settings/articles/{id}', 'SettingsController@destroyArticle')->where('id', '[0-9]+')->name('new-backend.settings.articles.destroy');
Route::post('/settings/articles/{id}/image', 'SettingsController@uploadArticleImage')->where('id', '[0-9]+')->name('new-backend.settings.articles.image.upload');
Route::delete('/settings/articles/{id}/image', 'SettingsController@destroyArticleImage')->where('id', '[0-9]+')->name('new-backend.settings.articles.image.destroy');

// Contacts CRUD
Route::get('/settings/contacts', 'SettingsController@contacts')->name('new-backend.settings.contacts');
Route::get('/settings/contacts/create', 'SettingsController@createContact')->name('new-backend.settings.contacts.create');
Route::post('/settings/contacts', 'SettingsController@storeContact')->name('new-backend.settings.contacts.store');
Route::get('/settings/contacts/{id}/edit', 'SettingsController@editContact')->where('id', '[0-9]+')->name('new-backend.settings.contacts.edit');
Route::put('/settings/contacts/{id}', 'SettingsController@updateContact')->where('id', '[0-9]+')->name('new-backend.settings.contacts.update');
Route::delete('/settings/contacts/{id}', 'SettingsController@destroyContact')->where('id', '[0-9]+')->name('new-backend.settings.contacts.destroy');

// Programmer-only settings routes (role 8 only)
Route::middleware(['CheckNewRole:8'])->group(function () {
    // Link Program CRUD
    Route::get('/settings/links', 'SettingsController@links')->name('new-backend.settings.links');
    Route::get('/settings/links/create', 'SettingsController@createLink')->name('new-backend.settings.links.create');
    Route::post('/settings/links', 'SettingsController@storeLink')->name('new-backend.settings.links.store');
    Route::get('/settings/links/{id}/edit', 'SettingsController@editLink')->where('id', '[0-9]+')->name('new-backend.settings.links.edit');
    Route::put('/settings/links/{id}', 'SettingsController@updateLink')->where('id', '[0-9]+')->name('new-backend.settings.links.update');
    Route::delete('/settings/links/{id}', 'SettingsController@destroyLink')->where('id', '[0-9]+')->name('new-backend.settings.links.destroy');

    // Mail system
    Route::get('/settings/mail', 'MailController@index')->name('new-backend.settings.mail');
    Route::post('/settings/mail/send', 'MailController@send')->name('new-backend.settings.mail.send');

    // Audit Log Viewer
    Route::get('/audit-logs', 'SettingsController@auditLogs')->name('new-backend.audit_logs');
});
