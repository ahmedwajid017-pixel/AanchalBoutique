<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AgentLoginController;
use App\Http\Controllers\AgentController;

// Login routes
Route::get('/login', [AgentLoginController::class, 'create'])
    ->name('login');

Route::post('/login', [AgentLoginController::class, 'store'])
    ->name('login.store');

Route::post('/logout', [AgentLoginController::class, 'destroy'])
    ->name('logout');

// Protected agent routes
Route::middleware(['agent'])->prefix('agent')->name('agent.')->group(function () {

    Route::get('/tickets', [AgentController::class, 'index'])
        ->name('tickets.index');

    Route::get('/tickets/{ticket}', [AgentController::class, 'show'])
        ->name('tickets.show');

    Route::put('/tickets/{ticket}', [AgentController::class, 'update'])
        ->name('tickets.update');
        Route::post('/tickets/{ticket}/notes', [AgentController::class, 'storeNote'])
    ->name('tickets.notes.store');

});