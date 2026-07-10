<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DataAdminController;
use App\Http\Controllers\DataCrmController;
use App\Http\Controllers\DataKeuanganController;
use App\Http\Controllers\DataLapanganController;
use App\Http\Controllers\DataLegalController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/admin', [DashboardController::class, 'home'])->name('admin.home');
    Route::get('/admin/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/data-admin', [DataAdminController::class, 'index'])->name('admin.data-admin.index');
    Route::post('/admin/data-admin', [DataAdminController::class, 'store'])->name('admin.data-admin.store');
    Route::put('/admin/data-admin/{dataAdmin}', [DataAdminController::class, 'update'])->name('admin.data-admin.update');
    Route::delete('/admin/data-admin/{dataAdmin}', [DataAdminController::class, 'destroy'])->name('admin.data-admin.destroy');
    Route::get('/admin/data-crm', [DataCrmController::class, 'index'])->name('admin.data-crm.index');
    Route::post('/admin/data-crm', [DataCrmController::class, 'store'])->name('admin.data-crm.store');
    Route::put('/admin/data-crm/{dataCrm}', [DataCrmController::class, 'update'])->name('admin.data-crm.update');
    Route::delete('/admin/data-crm/{dataCrm}', [DataCrmController::class, 'destroy'])->name('admin.data-crm.destroy');
    Route::get('/admin/data-keuangan', [DataKeuanganController::class, 'index'])->name('admin.data-keuangan.index');
    Route::post('/admin/data-keuangan', [DataKeuanganController::class, 'store'])->name('admin.data-keuangan.store');
    Route::put('/admin/data-keuangan/{dataKeuangan}', [DataKeuanganController::class, 'update'])->name('admin.data-keuangan.update');
    Route::delete('/admin/data-keuangan/{dataKeuangan}', [DataKeuanganController::class, 'destroy'])->name('admin.data-keuangan.destroy');
    Route::get('/admin/data-legal', [DataLegalController::class, 'index'])->name('admin.data-legal.index');
    Route::post('/admin/data-legal', [DataLegalController::class, 'store'])->name('admin.data-legal.store');
    Route::put('/admin/data-legal/{dataLegal}', [DataLegalController::class, 'update'])->name('admin.data-legal.update');
    Route::delete('/admin/data-legal/{dataLegal}', [DataLegalController::class, 'destroy'])->name('admin.data-legal.destroy');
    Route::get('/admin/data-lapangan', [DataLapanganController::class, 'index'])->name('admin.data-lapangan.index');
    Route::post('/admin/data-lapangan', [DataLapanganController::class, 'store'])->name('admin.data-lapangan.store');
    Route::put('/admin/data-lapangan/{dataLapangan}', [DataLapanganController::class, 'update'])->name('admin.data-lapangan.update');
    Route::delete('/admin/data-lapangan/{dataLapangan}', [DataLapanganController::class, 'destroy'])->name('admin.data-lapangan.destroy');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
