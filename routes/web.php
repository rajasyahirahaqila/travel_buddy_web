<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TripController;
use App\Http\Controllers\ItineraryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ExpenseController;

Route::get('/', fn () => redirect()->route('trips.index'));

Route::view('/home', 'placeholder', ['title' => 'Home'])->name('home');

Route::get('/trips', [TripController::class, 'index'])->name('trips.index');
Route::get('/trips/create', [TripController::class, 'create'])->name('trips.create');
Route::post('/trips', [TripController::class, 'store'])->name('trips.store');
Route::get('/trips/{id}/edit', [TripController::class, 'edit'])->name('trips.edit');
Route::put('/trips/{id}', [TripController::class, 'update'])->name('trips.update');
Route::delete('/trips/{id}', [TripController::class, 'destroy'])->name('trips.destroy');
Route::get('/trips/{id}', [TripController::class, 'show'])->name('trips.show');

Route::get('/trips/{tripId}/itinerary', [ItineraryController::class, 'index'])->name('itinerary.index');
Route::get('/trips/{tripId}/itinerary/add', [ItineraryController::class, 'create'])->name('itinerary.create');
Route::post('/trips/{tripId}/itinerary', [ItineraryController::class, 'store'])->name('itinerary.store');
Route::get('/trips/{tripId}/itinerary/{id}/edit', [ItineraryController::class, 'edit'])->name('itinerary.edit');
Route::put('/trips/{tripId}/itinerary/{id}', [ItineraryController::class, 'updateActivity'])->name('itinerary.update');
Route::delete('/trips/{tripId}/itinerary/{id}', [ItineraryController::class, 'destroy'])->name('itinerary.destroy');

Route::get('/wallet', [ExpenseController::class, 'index'])->name('wallet');
Route::get('/wallet/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
Route::get('/wallet/expenses/{id}', [ExpenseController::class, 'show'])->name('expenses.show');
Route::get('/wallet/expenses/{id}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
Route::put('/wallet/expenses/{id}', [ExpenseController::class, 'update'])->name('expenses.update');
Route::delete('/wallet/expenses/{id}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

Route::get('/trips/{tripId}/members', [MemberController::class, 'index'])->name('members.index');
Route::post('/trips/{tripId}/members/invite', [MemberController::class, 'invite'])->name('members.invite');
Route::delete('/trips/{tripId}/members/{memberId}', [MemberController::class, 'removeMember'])->name('members.remove');
    
Route::view('/alerts', 'placeholder', ['title' => 'Alerts'])->name('alerts');

Route::view('/profile', 'placeholder', ['title' => 'Profile'])->name('profile');