<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ClinicaManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login.show');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware('auth.session');
Route::get('/perfil', [DashboardController::class, 'showProfile'])
    ->name('perfil')
    ->middleware('auth.session');
Route::put('/perfil', [DashboardController::class, 'updateProfile'])
    ->name('perfil.update')
    ->middleware('auth.session');
Route::get('/ver-pdf/{id_clinica}/{id_laudo}', [DashboardController::class, 'verPDF'])
    ->name('ver.pdf');
Route::get('/download-pdf/{id_clinica}/{id_laudo}', [DashboardController::class, 'downloadPDF'])
    ->name('download.pdf');

// Rutas de administrador
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login.show');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->name('admin.dashboard');
Route::get('/admin/ver-pdf/{id_clinica}/{id_laudo}', [AdminDashboardController::class, 'verPDF'])
    ->name('admin.ver.pdf');
Route::get('/admin/download-pdf/{id_clinica}/{id_laudo}', [AdminDashboardController::class, 'downloadPDF'])
    ->name('admin.download.pdf');
Route::delete('/admin/laudo/{id_clinica}/{id_laudo}', [AdminDashboardController::class, 'deleteLaudo'])
    ->name('admin.delete.pdf');

// Gestión de usuarios
Route::get('/admin/usuarios', [UserManagementController::class, 'indexUsuarios'])->name('admin.usuarios.index');
Route::get('/admin/usuarios/create', [UserManagementController::class, 'createUsuario'])->name('admin.usuarios.create');
Route::post('/admin/usuarios', [UserManagementController::class, 'storeUsuario'])->name('admin.usuarios.store');
Route::get('/admin/usuarios/{id}/edit', [UserManagementController::class, 'editUsuario'])->name('admin.usuarios.edit');
Route::put('/admin/usuarios/{id}', [UserManagementController::class, 'updateUsuario'])->name('admin.usuarios.update');
Route::delete('/admin/usuarios/{id}', [UserManagementController::class, 'destroyUsuario'])->name('admin.usuarios.destroy');

// Gestión de administradores
Route::get('/admin/administradores', [UserManagementController::class, 'indexAdministradores'])->name('admin.administradores.index');
Route::get('/admin/administradores/create', [UserManagementController::class, 'createAdministrador'])->name('admin.administradores.create');
Route::post('/admin/administradores', [UserManagementController::class, 'storeAdministrador'])->name('admin.administradores.store');
Route::get('/admin/administradores/{id}/edit', [UserManagementController::class, 'editAdministrador'])->name('admin.administradores.edit');
Route::put('/admin/administradores/{id}', [UserManagementController::class, 'updateAdministrador'])->name('admin.administradores.update');
Route::delete('/admin/administradores/{id}', [UserManagementController::class, 'destroyAdministrador'])->name('admin.administradores.destroy');

// Gestión de clínicas
Route::get('/admin/clinicas', [ClinicaManagementController::class, 'index'])->name('admin.clinicas.index');
Route::get('/admin/clinicas/create', [ClinicaManagementController::class, 'create'])->name('admin.clinicas.create');
Route::post('/admin/clinicas', [ClinicaManagementController::class, 'store'])->name('admin.clinicas.store');
Route::get('/admin/clinicas/{id}/edit', [ClinicaManagementController::class, 'edit'])->name('admin.clinicas.edit');
Route::put('/admin/clinicas/{id}', [ClinicaManagementController::class, 'update'])->name('admin.clinicas.update');
Route::delete('/admin/clinicas/{id}', [ClinicaManagementController::class, 'destroy'])->name('admin.clinicas.destroy');