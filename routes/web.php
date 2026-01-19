<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TrainTicketController;
use App\Http\Controllers\FlightTicketController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth Routes
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Train Tickets Routes
Route::resource('train-tickets', TrainTicketController::class)->middleware('auth');

// Flight Tickets Routes
Route::resource('flight-tickets', FlightTicketController::class)->middleware('auth');
