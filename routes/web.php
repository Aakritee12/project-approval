<?php

declare(strict_types=1);

use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// ── Auth ───────────────────────────────────────────────────────────────────
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login',   [AuthController::class, 'login'])->middleware('guest');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register',[AuthController::class, 'register'])->middleware('guest');
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/', fn () => redirect()->route('login'));

// ── Authenticated ──────────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // ── Admin ──────────────────────────────────────────────────────────────
    Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        Route::get('/projects',                       [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/{id}',                  [ProjectController::class, 'show'])->name('projects.show');
        Route::patch('/projects/{id}/approve',        [ProjectController::class, 'approve'])->name('projects.approve');
        Route::patch('/projects/{id}/reject',         [ProjectController::class, 'reject'])->name('projects.reject');
        Route::delete('/projects/{id}',               [ProjectController::class, 'destroy'])->name('projects.destroy');
        Route::post('/projects/bulk-action',          [ProjectController::class, 'bulkAction'])->name('projects.bulk');

        Route::get('/audit-logs',                     [AuditController::class, 'index'])->name('audit.index');
        Route::get('/audit-logs/export',              [AuditController::class, 'export'])->name('audit.export');
    });

    // ── User ───────────────────────────────────────────────────────────────
    Route::prefix('user')->middleware('role:user')->name('user.')->group(function () {
        Route::get('/dashboard',                      [DashboardController::class, 'user'])->name('dashboard');

        Route::get('/projects',                       [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/create',                [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects',                      [ProjectController::class, 'store'])->name('projects.store');
        Route::get('/projects/{id}',                  [ProjectController::class, 'show'])->name('projects.show');
        Route::get('/projects/{id}/edit',             [ProjectController::class, 'edit'])->name('projects.edit');
        Route::put('/projects/{id}',                  [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{id}',               [ProjectController::class, 'destroy'])->name('projects.destroy');

        Route::post('/projects/{id}/files',           [FileController::class, 'upload'])->name('projects.files.upload');
        Route::delete('/projects/{id}/files/{fid}',   [FileController::class, 'destroy'])->name('projects.files.destroy');
    });

    // ── Shared ─────────────────────────────────────────────────────────────
    Route::get('/profile',                  [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile',                  [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/files/{fid}/download',     [FileController::class, 'download'])->name('files.download');
});
