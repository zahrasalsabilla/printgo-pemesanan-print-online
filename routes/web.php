<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Pelanggan
Route::get('/', [OrderController::class, 'home'])->name('home');
Route::get('/pesan', [OrderController::class, 'create'])->name('pesan');
Route::post('/pesan', [OrderController::class, 'store'])->name('pesan.simpan');
Route::get('/status', [OrderController::class, 'status'])->name('status');

// Admin
Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('login.proses');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/pesanan', [AdminController::class, 'pesanan'])->name('admin.pesanan');
    Route::patch('/pesanan/{order}', [AdminController::class, 'updateStatus'])->name('admin.status');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
});