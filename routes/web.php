<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Drug routes with permissions
    Route::middleware('permission:view drugs')->group(function () {
        Route::get('/drugs', [\App\Http\Controllers\DrugController::class, 'index'])->name('drugs.index');
    });
    Route::middleware('permission:create drugs')->group(function () {
        Route::get('/drugs/create', [\App\Http\Controllers\DrugController::class, 'create'])->name('drugs.create');
        Route::post('/drugs', [\App\Http\Controllers\DrugController::class, 'store'])->name('drugs.store');
    });
    Route::middleware('permission:view drugs')->group(function () {
        Route::get('/drugs/{drug}', [\App\Http\Controllers\DrugController::class, 'show'])->name('drugs.show');
    });
    Route::middleware('permission:edit drugs')->group(function () {
        Route::get('/drugs/{drug}/edit', [\App\Http\Controllers\DrugController::class, 'edit'])->name('drugs.edit');
        Route::put('/drugs/{drug}', [\App\Http\Controllers\DrugController::class, 'update'])->name('drugs.update');
    });
    Route::middleware('permission:delete drugs')->group(function () {
        Route::delete('/drugs/{drug}', [\App\Http\Controllers\DrugController::class, 'destroy'])->name('drugs.destroy');
    });
    
    // Alert routes with permissions
    Route::middleware('permission:view alerts')->group(function () {
        Route::get('/alerts', [\App\Http\Controllers\AlertController::class, 'index'])->name('alerts.index');
        Route::get('/alerts/{alert}', [\App\Http\Controllers\AlertController::class, 'show'])->name('alerts.show');
        Route::get('/alerts/count', [\App\Http\Controllers\AlertController::class, 'count'])->name('alerts.count');
    });
    Route::middleware('permission:resolve alerts')->group(function () {
        Route::post('/alerts/resolve-all', [\App\Http\Controllers\AlertController::class, 'resolveAll'])->name('alerts.resolve-all');
        Route::post('/alerts/{alert}/resolve', [\App\Http\Controllers\AlertController::class, 'resolve'])->name('alerts.resolve');
    });
    Route::middleware('permission:dismiss alerts')->group(function () {
        Route::post('/alerts/{alert}/dismiss', [\App\Http\Controllers\AlertController::class, 'dismiss'])->name('alerts.dismiss');
    });
    
    // Report routes with permissions
    Route::middleware('permission:view reports')->group(function () {
        Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    });
    Route::middleware('permission:generate reports')->group(function () {
        Route::post('/reports/generate', [\App\Http\Controllers\ReportController::class, 'generate'])->name('reports.generate');
    });
    
    // User management routes with permissions
    Route::middleware('permission:view users')->group(function () {
        Route::get('/users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    });
    Route::middleware('permission:create users')->group(function () {
        Route::get('/users/create', [\App\Http\Controllers\UserController::class, 'create'])->name('users.create');
        Route::post('/users', [\App\Http\Controllers\UserController::class, 'store'])->name('users.store');
    });
    Route::middleware('permission:view users')->group(function () {
        Route::get('/users/{user}', [\App\Http\Controllers\UserController::class, 'show'])->name('users.show');
    });
    Route::middleware('permission:edit users')->group(function () {
        Route::get('/users/{user}/edit', [\App\Http\Controllers\UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [\App\Http\Controllers\UserController::class, 'update'])->name('users.update');
    });
    Route::middleware('permission:delete users')->group(function () {
        Route::delete('/users/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');
    });
});

require __DIR__.'/auth.php';
