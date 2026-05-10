<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;


/*
|--------------------------------------------------------------------------
| Public Routes (Guest only)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
});
Route::middleware('guest:employee')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:employee')->group(function () {

    // Dashboard
    Route::get('/home', [DashboardController::class, 'index'])
        ->name('home');

         Route::get('/dashboard', [DashboardController::class, 'showdashboard'])
        ->name('showdashboard');   
    // Tickets
    Route::post('/tickets', [TicketController::class, 'store'])
        ->name('tickets.store');
Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])
    ->name('tickets.destroy');
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
