<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('tickets', TicketController::class)
        ->only(['index', 'create', 'store', 'show']);

    Route::post('tickets/{ticket}/assign', [TicketController::class, 'assign'])
        ->name('tickets.assign');

    Route::post('tickets/{ticket}/status', [TicketController::class, 'updateStatus'])
        ->name('tickets.status');

    Route::post('tickets/{ticket}/requests', [TicketController::class, 'requestDocument'])
        ->name('tickets.requests.store');

    Route::post('tickets/{ticket}/documents', [TicketController::class, 'uploadDocument'])
        ->name('tickets.documents.store');

    Route::post('/notifications/read', [DashboardController::class, 'markNotifications'])
        ->name('notifications.read');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
