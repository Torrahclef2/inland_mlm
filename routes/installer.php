<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InstallerController;

Route::prefix('install')->name('install.')->group(function () {
    // Installation steps
    Route::get('/', [InstallerController::class, 'welcome'])->name('welcome');
    Route::get('/configuration', [InstallerController::class, 'configuration'])->name('configuration');
    Route::post('/configuration', [InstallerController::class, 'saveConfiguration'])->name('save-configuration');
    Route::get('/database', [InstallerController::class, 'database'])->name('database');
    Route::get('/seeding', [InstallerController::class, 'seeding'])->name('seeding');
    Route::get('/admin', [InstallerController::class, 'admin'])->name('admin');
    Route::post('/admin', [InstallerController::class, 'createAdmin'])->name('create-admin');
    Route::get('/completion', [InstallerController::class, 'completion'])->name('completion');

    // API endpoints for async operations
    Route::post('/api/migrations', [InstallerController::class, 'runMigrations'])->name('api.migrations');
    Route::post('/api/seeding', [InstallerController::class, 'runSeeding'])->name('api.seeding');
    Route::post('/api/finalize', [InstallerController::class, 'finalize'])->name('api.finalize');
});
