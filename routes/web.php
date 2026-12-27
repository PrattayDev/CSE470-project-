<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DefenseScheduleController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\PeerEvaluationController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});


Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return redirect()->route('consultations.index');
    });


    /*
    |--------------------------------------------------------------------------
    | Feature 7: Consultation Slot Booking & Meeting Scheduler
    |--------------------------------------------------------------------------
    */


    // View available consultation slots
    Route::get('/consultations',
        [ConsultationController::class, 'index']
    )->name('consultations.index');


    // Supervisor/Coordinator creates consultation slots
    Route::post('/consultations/slots',
        [ConsultationController::class, 'storeSlot']
    )
    ->middleware('role:supervisor,coordinator')
    ->name('consultations.slots.store');


    // Student books a consultation slot
    Route::post('/consultations/slots/{slot}/book',
        [ConsultationController::class, 'bookSlot']
    )
    ->middleware('role:student')
    ->name('consultations.slots.book');


    // Cancel booking
    Route::post('/consultations/slots/{slot}/cancel',
        [ConsultationController::class, 'cancelBooking']
    )
    ->middleware('role:student,supervisor,coordinator')
    ->name('consultations.slots.cancel');



    /*
    |--------------------------------------------------------------------------
    | Feature 8: Meeting Minutes & Action Items
    |--------------------------------------------------------------------------
    */


    // Store meeting minutes
    Route::post('/consultations/slots/{slot}/minutes',
        [ConsultationController::class, 'storeMinutes']
    )
    ->middleware('role:supervisor,coordinator')
    ->name('consultations.minutes.store');


    // Store action items
    Route::post('/consultations/slots/{slot}/action-items',
        [ConsultationController::class, 'storeActionItem']
    )
    ->middleware('role:student,supervisor,coordinator')
    ->name('consultations.action-items.store');


    // Update action item
    Route::patch('/consultations/action-items/{actionItem}',
        [ConsultationController::class, 'updateActionItem']
    )
    ->middleware('role:student,supervisor,coordinator')
    ->name('consultations.action-items.update');


    // Update action item status
    Route::patch('/consultations/action-items/{actionItem}/status',
        [ConsultationController::class, 'updateActionItemStatus']
    )
    ->middleware('role:student,supervisor,coordinator')
    ->name('consultations.action-items.status');


    /*
    |--------------------------------------------------------------------------
    | Feature 10: Rubric-Based Evaluation & Individual Viva Grading
    |--------------------------------------------------------------------------
    */

    Route::get('/evaluations',
        [EvaluationController::class, 'index']
    )->name('evaluations.index');

    Route::post('/evaluations/rubric',
        [EvaluationController::class, 'storeRubric']
    )
    ->middleware('role:supervisor,coordinator')
    ->name('evaluations.rubric.store');

    Route::post('/evaluations/rubric/{rubric}/finalize',
        [EvaluationController::class, 'finalizeRubric']
    )
    ->middleware('role:coordinator')
    ->name('evaluations.rubric.finalize');


    /*
    |--------------------------------------------------------------------------
    | Feature 11: Peer Evaluation & Contribution Weightage
    |--------------------------------------------------------------------------
    */

    Route::get('/peer-evaluations',
        [PeerEvaluationController::class, 'index']
    )
    ->middleware('role:student')
    ->name('peer-evaluations.index');

    Route::post('/teams/{team}/peer-evaluations',
        [PeerEvaluationController::class, 'store']
    )
    ->middleware('role:student')
    ->name('peer-evaluations.store');


    /*
    |--------------------------------------------------------------------------
    | Feature 14: Defense/Viva Scheduling
    |--------------------------------------------------------------------------
    */

    Route::get('/defenses',
        [DefenseScheduleController::class, 'index']
    )->name('defenses.index');

    Route::post('/defenses',
        [DefenseScheduleController::class, 'store']
    )
    ->middleware('role:coordinator')
    ->name('defenses.store');

});