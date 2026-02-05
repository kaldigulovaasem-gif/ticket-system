<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ROOT
Route::get('/', function () {
    return auth()->check()
        ? redirect('/tickets')
        : redirect('/login');
});

// AUTH ROUTES (login, register, logout, etc.)
require __DIR__.'/auth.php';

// PROTECTED ROUTES
Route::middleware('auth')->group(function () {

    // tickets list
    Route::get('/tickets', [TicketController::class, 'index']);

    // create ticket
    Route::get('/tickets/create', [TicketController::class, 'create']);
    Route::post('/tickets', [TicketController::class, 'store']);

    // show ticket
    Route::get('/tickets/{ticket}', [TicketController::class, 'show']);

    // reply to ticket (admin)
    Route::post('/tickets/{ticket}/reply', [TicketController::class, 'reply']);

});




    
