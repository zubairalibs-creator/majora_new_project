<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Protect routes with Sanctum
Route::middleware(['web', 'auth'])->group(function () {

        // Admin routes
        Route::middleware(['role:Admin'])->group(function () {
 
        });

        // Employee routes
        Route::middleware(['role:User'])->group(function () {
            
        });

});
