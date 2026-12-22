<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('home'));
    Route::view('/home', 'home');
    Route::view('/admin', 'admin');
    Route::get('/api/bootstrap', function () {
    return response()->json([
        'users'    => \App\Models\User::select('id', 'name', 'email', 'role', 'active')->get(),
        'accounts' => \App\Models\Account::all(),
        'periods'  => \App\Models\AccountingPeriod::all(),
        'journals' => \App\Models\JournalEntry::with('lines')->get(),
    ]);
});

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/schedules/{kind}', [\App\Http\Controllers\ScheduleController::class, 'index']);
    Route::get('/schedules/{kind}/create', [\App\Http\Controllers\ScheduleController::class, 'form']);
    Route::get('/schedules/{kind}/{record}/edit', [\App\Http\Controllers\ScheduleController::class, 'form']);
    Route::post('/schedules/{kind}/{record}/delete', [\App\Http\Controllers\ScheduleController::class, 'delete']);
    Route::post('/schedules/{kind}/{record?}', [\App\Http\Controllers\ScheduleController::class, 'save']);

    Route::get('/journals', [JournalController::class, 'index']);
    Route::get('/journals/create', [JournalController::class, 'create']);
    Route::post('/journals', [JournalController::class, 'store']);
    Route::get('/journals/{entry}', [JournalController::class, 'show']);
    Route::put('/journals/{entry}', [JournalController::class, 'update']);
    Route::post('/journals/{entry}/void', [JournalController::class, 'void']);
    Route::post('/journals/{entry}/reverse', [JournalController::class, 'reverse']);
    Route::post('/journals/{entry}/{action}', [JournalController::class, 'transition'])->where('action', 'submit|approve|post|reject');
    Route::get('/reports/{type?}', [ReportController::class, 'show']);
    Route::get('/accounts', [AdminController::class, 'accounts']);
    Route::post('/accounts/{account?}', [AdminController::class, 'account']);
    Route::get('/periods', [AdminController::class, 'periods']);
    Route::post('/periods/year', [AdminController::class, 'year']);
    Route::post('/periods/{period}', [AdminController::class, 'period']);
    Route::get('/users', [AdminController::class, 'users']);
    Route::post('/users/{user?}', [AdminController::class, 'user']);
    Route::get('/audit', [AdminController::class, 'audit']);
    Route::get('/import', [ImportController::class, 'show']);
    Route::post('/import', [ImportController::class, 'store']);
});
