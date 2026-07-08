<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\ItineraryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ExpenseController;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/home', [HomeController::class, 'index'])->name('home');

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
    
Route::get('/alerts', [AlertController::class, 'index'])->name('alerts');
Route::post('/alerts/invitations/respond', [AlertController::class, 'respondInvitation'])->name('alerts.invitations.respond');

Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
