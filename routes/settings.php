<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SettingsController;

// Routes de paramètres
Route::middleware(['auth'])->group(function () {
    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::get('settings/company', [SettingsController::class, 'company'])->name('settings.company');
    Route::put('settings/update-company', [SettingsController::class, 'updateCompany'])->name('settings.update-company');
    Route::get('settings/security', [SettingsController::class, 'security'])->name('settings.security');
    Route::put('settings/update-security', [SettingsController::class, 'updateSecurity'])->name('settings.update-security');
    Route::get('settings/backup', [SettingsController::class, 'backup'])->name('settings.backup');
    Route::put('settings/update-backup', [SettingsController::class, 'updateBackup'])->name('settings.update-backup');
    Route::post('settings/test-email', [SettingsController::class, 'testEmail'])->name('settings.test-email');
    Route::post('settings/clear-cache', [SettingsController::class, 'clearCache'])->name('settings.clear-cache');
    Route::post('settings/optimize', [SettingsController::class, 'optimize'])->name('settings.optimize');
});


