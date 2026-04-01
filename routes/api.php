<?php

declare(strict_types=1);

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {

    // ── Dashboard stats ────────────────────────────────────────────────────
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    // ── Project CRUD ───────────────────────────────────────────────────────
    Route::get('/projects',          [ProjectController::class, 'index']);
    Route::post('/projects',         [ProjectController::class, 'store']);
    Route::get('/projects/{id}',     [ProjectController::class, 'show']);
    Route::put('/projects/{id}',     [ProjectController::class, 'update']);
    Route::delete('/projects/{id}',  [ProjectController::class, 'destroy']);

    // ── Approval actions (admin only — enforced via ProjectPolicy) ─────────
    Route::patch('/projects/{id}/approve', [ProjectController::class, 'approve']);
    Route::patch('/projects/{id}/reject',  [ProjectController::class, 'reject']);

    // ── Bulk actions (admin only) ──────────────────────────────────────────
    Route::post('/projects/bulk-action',   [ProjectController::class, 'bulkAction']);
});
