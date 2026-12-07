<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;

/**
 * --------------------------------------------------------------------------
 * Web Routes
 * --------------------------------------------------------------------------
 * Here is where you can register web routes for your application.
 * Routes are loaded by the RouteServiceProvider and assigned to the "web" middleware group.
 */

// Root URL: Redirect directly to tasks listing (or login if not authenticated)
Route::redirect('/', '/tasks');

// =========================================================================
// GUEST ROUTES (Only accessible by users who are NOT logged in)
// =========================================================================
Route::middleware('guest')->group(function () {
    // Show registration form
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    // Submit registration form
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    // Show login form
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Submit login credentials
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// =========================================================================
// AUTHENTICATED ROUTES (Only accessible by users who ARE logged in)
// =========================================================================
Route::middleware('auth')->group(function () {
    // Log out user
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Resource routes for Task CRUD (index, create, store, edit, update, destroy)
    // We exclude 'show' because task details are already visible on the index list.
    Route::resource('tasks', TaskController::class)
        ->except(['show']);
});