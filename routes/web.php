<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Form Guestbook';
});

Auth::routes([
    'register' =>false,
    'reset' => false,
    'verify' => false,
    'confirm' => false,
]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group([
    'prefix' => 'admin',
    'as' => 'admin.',
    'middleware' => ['auth'],
], function () {
    Route::get ('/', [App\Http\Controllers\HomeController::class, 'index'])->name('');
    Route::get ('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
});