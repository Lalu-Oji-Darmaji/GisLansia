<?php

use App\Http\Controllers\AksesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LansiaController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserManajemenController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'viewLogin'])->name('login');
Route::post('/login', [AuthController::class, 'Login']);


Route::middleware(['auth', 'chek_role:admin'])->group(function () {
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);

    // Role & Permission Management
    Route::controller(RoleController::class)->group(function () {
        Route::get('roles/{id}/permissions', 'editPermissions')->name('roles.permissions');
        Route::post('roles/{id}/permissions', 'updatePermissions')->name('roles.permissions.update');
        Route::get('roles/{id}/view-edit-roles', 'viewEditRoles')->name('roles.view-edit-roles');
        Route::post('roles/{id}/post-edit-roles', 'PostUpdateRoles')->name('roles.post.edit');
    });

    // User Role Assignment
    Route::controller(UserManajemenController::class)->group(function () {
        Route::get('users-manage', 'index')->name('users-manage.index');
        Route::get('users-manage/{id}/roles', 'editRoles')->name('users-manage.roles');
        Route::post('users-manage/{id}/roles', 'updateRoles')->name('users-manage.roles.update');
    });

    // Access Overview
    Route::get('/akses', [AksesController::class, 'index'])->name('akses.index');
});
Route::middleware(['auth', 'izin'])->group(function () {

    // Main Dashboard & Redirects
    Route::get('/', fn() => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'Logout'])->name('logout');


    // Resources
    Route::resource('lansia', LansiaController::class)->parameters(['lansia' => 'lansia']);
    Route::patch('/lansia/{uuid}/update-status', [LansiaController::class, 'updateStatus'])->name('lansia.updateStatus');
    Route::resource('users', UserController::class);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

 

    Route::controller(NotifikasiController::class)->group(function () {

        // halaman notifikasi
        Route::get('/notifikasi', 'index')
            ->name('notifikasi.index');

        // tandai dibaca
        Route::get('/notifikasi/read/{id}', 'read')
            ->name('notifikasi.read');

        // tandai semua dibaca
        Route::get('/notifikasi/read-all', 'readAll')
            ->name('notifikasi.readAll');

        // hapus notifikasi
        Route::delete('/notifikasi/{id}', 'destroy')
            ->name('notifikasi.destroy');
    });
});
