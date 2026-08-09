<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::post('/', [App\Http\Controllers\HomeController::class, 'store'])->name('guest.store');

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
    Route::get('/', [App\Http\Controllers\HomeController::class, 'dashboard'])->name('');
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'dashboard'])->name('dashboard');

   // Route for Profile Page
   Route::get ('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
   Route::post ('/profile', [App\Http\Controllers\ProfileController::class, 'save'])->name('profile.save');

   //Route for Admin Page
   Route::resource('/admin', App\Http\Controllers\AdminController::class);

   //Route for Employee Page
   Route::resource('/employee', App\Http\Controllers\EmployeeController::class);

   // Route for Guest Page (read-only + delete)
   Route::get('/guest', [App\Http\Controllers\GuestController::class, 'index'])->name('guest.index');
   Route::get('/guest/{id}', [App\Http\Controllers\GuestController::class, 'show'])->name('guest.show');
   Route::delete('/guest/{id}', [App\Http\Controllers\GuestController::class, 'destroy'])->name('guest.destroy');

});