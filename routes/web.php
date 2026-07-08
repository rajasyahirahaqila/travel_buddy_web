<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TripController;
use App\Http\Controllers\ItineraryController;

Route::get('/', fn () => redirect()->route('trips.index'));

Route::view('/home', 'placeholder', ['title' => 'Home'])->name('home');

Route::get('/trips', [TripController::class, 'index'])->name('trips.index');
Route::get('/trips/{id}', [TripController::class, 'show'])->name('trips.show');

Route::get('/trips/{tripId}/itinerary', [ItineraryController::class, 'index'])->name('itinerary.index');

Route::view('/wallet', 'placeholder', ['title' => 'Wallet'])->name('wallet');

Route::view('/alerts', 'placeholder', ['title' => 'Alerts'])->name('alerts');

Route::view('/profile', 'placeholder', ['title' => 'Profile'])->name('profile');