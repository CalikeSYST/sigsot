<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\AdminTicketController;


// Ruta principal
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas públicas
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

// Rutas para usuarios autenticados
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {

        if (Auth::user()->role === 'admin') {

            return redirect()->route('admin.tickets.index');
        }

        return redirect()->route('tickets.index');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // CRUD de solicitudes propias
    Route::resource('tickets', TicketController::class);
});

// Rutas exclusivas del administrador
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/tickets', [
            AdminTicketController::class,
            'index'
        ])->name('tickets.index');

        Route::get('/tickets/{ticket}', [
            AdminTicketController::class,
            'show'
        ])->name('tickets.show');

        Route::patch('/tickets/{ticket}/status', [
            AdminTicketController::class,
            'updateStatus'
        ])->name('tickets.status');
    });
