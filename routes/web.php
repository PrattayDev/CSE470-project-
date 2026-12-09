<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvaluationController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/consultations', [ConsultationController::class, 'index'])
        ->middleware('role:student,supervisor,coordinator')
        ->name('consultations.index');
    Route::post('/consultations/slots', [ConsultationController::class, 'storeSlot'])
        ->middleware('role:supervisor,coordinator')
        ->name('consultations.slots.store');
    Route::post('/consultations/slots/{slot}/book', [ConsultationController::class, 'bookSlot'])
        ->middleware('role:student')
        ->name('consultations.slots.book');
    Route::post('/consultations/slots/{slot}/cancel', [ConsultationController::class, 'cancelBooking'])
        ->middleware('role:student,supervisor,coordinator')
        ->name('consultations.slots.cancel');
    Route::post('/consultations/minutes', [ConsultationController::class, 'storeMinutes'])
        ->middleware('role:supervisor,coordinator')
        ->name('consultations.minutes.store');
    Route::post('/consultations/minutes/{minute}/status', [ConsultationController::class, 'updateMinuteStatus'])
        ->middleware('role:student,supervisor,coordinator')
        ->name('consultations.minutes.status');

    Route::get('/evaluations', [EvaluationController::class, 'index'])
        ->middleware('role:student,supervisor,coordinator')
        ->name('evaluations.index');
    Route::post('/evaluations/rubric', [EvaluationController::class, 'storeRubric'])
        ->middleware('role:supervisor,coordinator')
        ->name('evaluations.rubric.store');
    Route::post('/evaluations/rubric/{rubric}/finalize', [EvaluationController::class, 'finalizeRubric'])
        ->middleware('role:coordinator')
        ->name('evaluations.rubric.finalize');
});
