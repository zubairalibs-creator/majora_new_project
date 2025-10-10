<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\CountryController;


Route::get('/lang/{lang}', function($lang){
    if(!in_array($lang,['en','ar'])) $lang = 'en';
    Session::put('locale', $lang);
    return redirect()->back();
})->name('lang.switch');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // super-admin panels
    // Route:

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['role:Admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::resource('/countries', CountryController::class);
    Route::resource('/states', StateController::class);
    Route::resource('/cities', CityController::class);

    Route::get('/ajax/states/{country}', [App\Http\Controllers\LocationController::class,'states']);
    Route::get('/ajax/cities/{state}', [App\Http\Controllers\LocationController::class,'cities']);
});

require __DIR__.'/auth.php';