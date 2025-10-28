<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Routes de profil
Route::middleware(['auth'])->group(function () {
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile/delete-avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.delete-avatar');
    Route::get('profile/activity', [ProfileController::class, 'activity'])->name('profile.activity');
    Route::get('profile/preferences', [ProfileController::class, 'preferences'])->name('profile.preferences');
    Route::put('profile/update-preferences', [ProfileController::class, 'updatePreferences'])->name('profile.update-preferences');
    Route::get('profile/export', [ProfileController::class, 'exportData'])->name('profile.export');
    Route::delete('profile/delete-account', [ProfileController::class, 'deleteAccount'])->name('profile.delete-account');
});


