<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ConsultationController;

/*
|--------------------------------------------------------------------------
| UniNexus CSE 470 MVC Web Routes (Features 7 and 8)
|--------------------------------------------------------------------------
*/

// Mandatory Authentication Module (Excluded from 20 features count)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Feature 7: Consultation Slot Booking + Feature 8: Meeting Minutes & Action Item Tracker (Samara)
    Route::get('/consultations', [ConsultationController::class, 'index'])->name('consultations.index');
    Route::post('/consultations/slots', [ConsultationController::class, 'storeSlot'])->middleware('role:supervisor,coordinator')->name('consultations.slots.store');
    Route::post('/consultations/slots/{slot}/book', [ConsultationController::class, 'bookSlot'])->middleware('role:student')->name('consultations.slots.book');
    Route::post('/consultations/slots/{slot}/cancel', [ConsultationController::class, 'cancelBooking'])->middleware('role:student,supervisor,coordinator')->name('consultations.slots.cancel');
    Route::post('/consultations/minutes', [ConsultationController::class, 'storeMinutes'])->middleware('role:student,supervisor,coordinator')->name('consultations.minutes.store');
    Route::post('/consultations/minutes/{minute}/status', [ConsultationController::class, 'updateMinuteStatus'])->middleware('role:student,supervisor,coordinator')->name('consultations.minutes.status');
});
