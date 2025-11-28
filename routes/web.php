<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\UserSearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('users.index');
})->name('home');


Route::get('users/search', UserSearchController::class)->name('users.search');
Route::resource('users', UserController::class);
