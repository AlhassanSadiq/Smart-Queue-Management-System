<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\TicketController;
use App\Http\Controllers\AdminController;

Route::get('/', [TicketController::class, 'index'])->name('home');
Route::post('/ticket/store', [TicketController::class, 'store'])->name('ticket.store');
Route::get('/ticket/{ticket}', [TicketController::class, 'show'])->name('ticket.show');

Auth::routes(['register' => false]);

Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/call-next/{service}', [AdminController::class, 'callNext'])->name('admin.callNext');
    Route::post('/admin/complete/{ticket}', [AdminController::class, 'markComplete'])->name('admin.complete');
});
