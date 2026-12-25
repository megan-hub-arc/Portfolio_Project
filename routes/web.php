<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', PortfolioController::class)->name('home');

// Any visitor may send a message, up to five per minute from one address.
Route::post('/contact', [MessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('messages.store');

// Require the signed-in owner for management and project writes.
Route::middleware(['auth', 'can:manage-projects'])->group(function () {
    Route::get('/projects/manage', [ProjectController::class, 'manage'])->name('projects.manage');

    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::patch('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // The inbox is private to the owner.
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::patch('/messages/{message}/read', [MessageController::class, 'markRead'])->name('messages.read');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
});

require __DIR__.'/settings.php';
