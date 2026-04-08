<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;

// guest routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class,'showRegister'])->name('register');
    Route::post('/register', [AuthController::class,'register']);
    Route::get('/login', [AuthController::class,'showLogin'])->name('login');
    Route::post('/login', [AuthController::class,'login']);
});

// auth routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class,'logout'])->name('logout');
    Route::get('/dashboard', function () { return view('dashboard'); })->name('dashboard');

    // user tickets
    Route::get('/tickets', [TicketController::class,'index'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class,'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class,'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class,'show'])->name('tickets.show');
    
});

// IT staff routes
Route::middleware(['auth','role:it_staff'])->group(function () {
    Route::get('/tickets/all', [TicketController::class,'allTickets'])->name('tickets.all');
});