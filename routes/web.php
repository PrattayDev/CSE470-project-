<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentVersionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\ComplianceController;
use App\Http\Controllers\ScopeDisputeController;

/*
|--------------------------------------------------------------------------
| UniNexus CSE 470 MVC Web Routes (Sprint 4: Rownak F9, F15, F16, F17 & F18)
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

// Protected Application Routes
Route::middleware('auth')->group(function () {
    // Main Application Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Feature 9: Document Version Control & SRS/Report Submission Portal (Rownak - Sprint 1)
    Route::get('/documents', [DocumentVersionController::class, 'index'])->name('documents.index');
    Route::post('/documents', [DocumentVersionController::class, 'store'])->middleware('role:student')->name('documents.store');
    Route::get('/documents/{document}/download', [DocumentVersionController::class, 'download'])->name('documents.download');
    Route::post('/documents/{document}/review', [DocumentVersionController::class, 'review'])->middleware('role:supervisor,coordinator')->name('documents.review');

    // Feature 15: Automated Notification & Deadline Reminder System (Rownak - Sprint 2)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/broadcast', [NotificationController::class, 'broadcastReminder'])->middleware('role:supervisor,coordinator')->name('notifications.broadcast');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read_all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    // Feature 16: Project Showcase & Digital Archive Repository (Rownak - Sprint 2)
    Route::get('/archive', [ArchiveController::class, 'index'])->name('archive.index');
    Route::post('/archive', [ArchiveController::class, 'store'])->middleware('role:supervisor,coordinator')->name('archive.store');
    Route::post('/archive/from-team/{team}', [ArchiveController::class, 'archiveTeam'])->middleware('role:supervisor,coordinator')->name('archive.from_team');

    // Feature 17: Plagiarism & AI-Disclosure Compliance Tracker (Rownak - Sprint 3)
    Route::get('/compliance', [ComplianceController::class, 'index'])->name('compliance.index');
    Route::post('/compliance', [ComplianceController::class, 'store'])->middleware('role:student')->name('compliance.store');
    Route::post('/compliance/{disclosure}/verify', [ComplianceController::class, 'verify'])->middleware('role:supervisor,coordinator')->name('compliance.verify');

    // Feature 18: Group Dispute & Scope Change Request Module (Rownak - Sprint 4)
    Route::get('/disputes', [ScopeDisputeController::class, 'index'])->name('disputes.index');
    Route::post('/disputes', [ScopeDisputeController::class, 'store'])->middleware('role:student')->name('disputes.store');
    Route::post('/disputes/{scopeChangeRequest}/decide', [ScopeDisputeController::class, 'decide'])->middleware('role:coordinator')->name('disputes.decide');
});
