<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TripController;
use App\Http\Controllers\ItineraryController;
use App\Http\Controllers\ExpenseController;

Route::get('/', fn () => redirect()->route('trips.index'));

Route::view('/home', 'placeholder', ['title' => 'Home'])->name('home');

Route::get('/trips', [TripController::class, 'index'])->name('trips.index');

Route::get('/trips/{id}', [TripController::class, 'show'])->name('trips.show');

Route::get('/trips/{tripId}/itinerary', [ItineraryController::class, 'index'])
    ->name('itinerary.index');

Route::get('/wallet', [ExpenseController::class, 'index'])
    ->name('wallet');

Route::get('/wallet/expenses/create', [ExpenseController::class, 'create'])
    ->name('expenses.create');

Route::get('/wallet/expenses/{id}', [ExpenseController::class, 'show'])
    ->name('expenses.show');

Route::get('/wallet/expenses/{id}/edit', [ExpenseController::class, 'edit'])
    ->name('expenses.edit');

Route::put('/wallet/expenses/{id}', [ExpenseController::class, 'update'])
    ->name('expenses.update');

Route::delete('/wallet/expenses/{id}', [ExpenseController::class, 'destroy'])
    ->name('expenses.destroy');
    
Route::view('/alerts', 'placeholder', ['title' => 'Alerts'])->name('alerts');

Route::view('/profile', 'placeholder', ['title' => 'Profile'])->name('profile');