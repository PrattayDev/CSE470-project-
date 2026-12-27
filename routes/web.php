<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClearanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileSkillController;
use App\Http\Controllers\TeamFormationController;
use App\Http\Controllers\DocumentVersionController;
use App\Http\Controllers\LabInventoryController;
use App\Http\Controllers\SprintController;

/*
|--------------------------------------------------------------------------
| UniNexus CSE 470 MVC Web Routes (Sprint 1–4: Auth + F1, F2, F9, F5, F6, F12, F13 & F19)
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

// Sprint 1 Substantive Feature Routes (Protected by Authentication & Role-Based Access Control)
Route::middleware('auth')->group(function () {
    // Main Application Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Feature 1: Multi-Role Academic Profile & Skill Matrix Management (Prattay - Sprint 1)
    Route::get('/profiles', [ProfileSkillController::class, 'index'])->name('profiles.index');
    Route::post('/profiles/update', [ProfileSkillController::class, 'update'])->name('profiles.update');

    // Feature 2: Smart Team Formation & Teammate Finder (Prattay - Sprint 1)
    Route::get('/teams', [TeamFormationController::class, 'index'])->name('teams.index');
    Route::post('/teams', [TeamFormationController::class, 'storeTeam'])->middleware('role:student')->name('teams.store');
    Route::post('/teams/invite', [TeamFormationController::class, 'sendInvite'])->middleware('role:student')->name('teams.invite');
    Route::post('/teams/invitations/{invitation}/respond', [TeamFormationController::class, 'respondInvite'])->middleware('role:student')->name('teams.respond');
    Route::post('/teams/{team}/members/{member}/remove', [TeamFormationController::class, 'removeMember'])->middleware('role:student,coordinator')->name('teams.members.remove');

    // Feature 9: Document Version Control & SRS/Report Submission Portal (Rownak - Sprint 1)
    Route::get('/documents', [DocumentVersionController::class, 'index'])->name('documents.index');
    Route::post('/documents', [DocumentVersionController::class, 'store'])->middleware('role:student')->name('documents.store');
    Route::get('/documents/{document}/download', [DocumentVersionController::class, 'download'])->name('documents.download');
    Route::post('/documents/{document}/review', [DocumentVersionController::class, 'review'])->middleware('role:supervisor,coordinator')->name('documents.review');

    // Feature 5: Weekly Sprint Planning (Sprint 1) + Feature 6: Sprint Attainment & Review Workflow (Siddique - Sprint 2)
    Route::get('/sprints', [SprintController::class, 'index'])->name('sprints.index');
    Route::post('/sprints', [SprintController::class, 'storeSprint'])->middleware('role:student,supervisor,coordinator')->name('sprints.store');
    Route::post('/sprints/tasks', [SprintController::class, 'storeTask'])->middleware('role:student,supervisor,coordinator')->name('sprints.tasks.store');
    Route::post('/sprints/tasks/{task}/status', [SprintController::class, 'updateTaskStatus'])->middleware('role:student,supervisor,coordinator')->name('sprints.tasks.status');
    Route::post('/sprints/{sprint}/attainment', [SprintController::class, 'submitAttainment'])->middleware('role:student,supervisor,coordinator')->name('sprints.attainment');

    // Feature 12: Hardware & Lab Equipment Inventory + Feature 13: Requisition & Return Penalty Workflow (Siddique - Sprint 3)
    Route::get('/inventory', [LabInventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/equipment', [LabInventoryController::class, 'storeEquipment'])->middleware('role:lab_admin,coordinator')->name('inventory.equipment.store');
    Route::post('/inventory/equipment/{equipment}/update', [LabInventoryController::class, 'updateEquipment'])->middleware('role:lab_admin,coordinator')->name('inventory.equipment.update');
    Route::post('/inventory/requisition', [LabInventoryController::class, 'requestEquipment'])->middleware('role:student')->name('inventory.requisition.store');
    Route::post('/inventory/requisition/{requisition}/approve', [LabInventoryController::class, 'approveRequisition'])->middleware('role:lab_admin,coordinator')->name('inventory.requisition.approve');
    Route::post('/inventory/requisition/{requisition}/return', [LabInventoryController::class, 'returnEquipment'])->middleware('role:lab_admin,coordinator')->name('inventory.requisition.return');
    Route::post('/inventory/requisition/{requisition}/pay-fine', [LabInventoryController::class, 'payFine'])->middleware('role:lab_admin,coordinator')->name('inventory.requisition.pay');

    // Feature 19: Automated Certificate & Clearance Sheet Generator (Siddique - Sprint 4)
    Route::get('/clearance', [ClearanceController::class, 'index'])->name('clearance.index');
    Route::post('/clearance/generate', [ClearanceController::class, 'generate'])->middleware('role:lab_admin,supervisor,coordinator')->name('clearance.generate');
    Route::get('/clearance/{certificate}/print', [ClearanceController::class, 'printView'])->name('clearance.print');
});
