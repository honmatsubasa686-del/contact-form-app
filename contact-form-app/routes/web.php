<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\AdminController;

Route::get('/', [ContactController::class, 'index']);

Route::post('/contacts/confirm', [ContactController::class, 'confirm'])
    ->name('contacts.confirm');

Route::post('/contacts', [ContactController::class, 'store'])
    ->name('contacts.store');

Route::get('/thanks', [ContactController::class, 'thanks'])
    ->name('thanks');

Route::get('/admin', [AdminController::class, 'index'])
    ->middleware('auth');

Route::get('/admin/contacts/{contact}', [ContactController::class, 'show'])
    ->middleware('auth');

Route::delete('/admin/contacts/{contact}', [ContactController::class, 'destroy'])
    ->middleware('auth')
    ->name('contacts.destroy');

Route::post('/admin/tags', [TagController::class, 'store'])
    ->middleware('auth')
    ->name('tags.store');

Route::get('/admin/tags/{tag}/edit', [TagController::class, 'edit'])
    ->middleware('auth')
    ->name('tags.edit');

Route::put('/admin/tags/{tag}', [TagController::class, 'update'])
    ->middleware('auth')
    ->name('tags.update');

Route::delete('/admin/tags/{tag}', [TagController::class, 'destroy'])
    ->middleware('auth')
    ->name('tags.destroy');