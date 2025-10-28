<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

// Routes d'administration
Route::middleware(['auth'])->group(function () {
    Route::get('admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('admin/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('admin/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('admin/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::post('admin/users/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('admin.users.toggle');
    
    Route::get('admin/roles', [AdminController::class, 'roles'])->name('admin.roles');
    Route::get('admin/roles/create', [AdminController::class, 'createRole'])->name('admin.roles.create');
    Route::post('admin/roles', [AdminController::class, 'storeRole'])->name('admin.roles.store');
    Route::get('admin/roles/{role}/edit', [AdminController::class, 'editRole'])->name('admin.roles.edit');
    Route::put('admin/roles/{role}', [AdminController::class, 'updateRole'])->name('admin.roles.update');
    Route::delete('admin/roles/{role}', [AdminController::class, 'destroyRole'])->name('admin.roles.destroy');
    
    Route::get('admin/permissions', [AdminController::class, 'permissions'])->name('admin.permissions');
    Route::get('admin/permissions/create', [AdminController::class, 'createPermission'])->name('admin.permissions.create');
    Route::post('admin/permissions', [AdminController::class, 'storePermission'])->name('admin.permissions.store');
    Route::get('admin/permissions/{permission}/edit', [AdminController::class, 'editPermission'])->name('admin.permissions.edit');
    Route::put('admin/permissions/{permission}', [AdminController::class, 'updatePermission'])->name('admin.permissions.update');
    Route::delete('admin/permissions/{permission}', [AdminController::class, 'destroyPermission'])->name('admin.permissions.destroy');
});