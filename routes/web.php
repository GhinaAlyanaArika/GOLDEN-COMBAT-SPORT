<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParentDashboardController;
use App\Http\Controllers\AdminController;

// Halaman Publik
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/program', [PublicController::class, 'program'])->name('program');
Route::get('/free-trial', [PublicController::class, 'freeTrial'])->name('free-trial');
Route::get('/memberships', [PublicController::class, 'memberships'])->name('memberships');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'storeContact'])->name('contact.store');

// Pendaftaran Siswa & Free Trial
Route::get('/daftar', [RegistrationController::class, 'create'])->name('register.form');
Route::post('/daftar', [RegistrationController::class, 'store'])->name('register.store');
Route::get('/daftar/berhasil/{registrationNumber}', [RegistrationController::class, 'success'])->name('register.success');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/admin/login', fn() => view('auth.admin-login'))->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Orang Tua (Protected)
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [ParentDashboardController::class, 'index'])->name('index');
    Route::get('/data-anak', [ParentDashboardController::class, 'students'])->name('students');
    Route::get('/data-anak/{id}', [ParentDashboardController::class, 'showStudent'])->name('students.show');
    Route::get('/pembayaran', [ParentDashboardController::class, 'payments'])->name('payments');
    Route::post('/pembayaran/upload', [ParentDashboardController::class, 'uploadProof'])->name('payments.upload');
    Route::get('/jadwal', [ParentDashboardController::class, 'schedules'])->name('schedules');
    Route::get('/invoice', [ParentDashboardController::class, 'invoices'])->name('invoices');
    Route::get('/pengaturan', [ParentDashboardController::class, 'settings'])->name('settings');
    Route::post('/pengaturan/profil', [ParentDashboardController::class, 'updateProfile'])->name('settings.profile');
    Route::post('/pengaturan/password', [ParentDashboardController::class, 'updatePassword'])->name('settings.password');
    Route::post('/pengaturan/notifikasi', [ParentDashboardController::class, 'updateNotifications'])->name('settings.notifications');
});

// Dashboard Admin / Mitra (Protected Role Admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/data-pendaftar', [AdminController::class, 'registrations'])->name('registrations');
    Route::get('/data-pendaftar/{id}', [AdminController::class, 'showRegistration'])->name('registrations.show');
    Route::post('/siswa/{id}/verifikasi', [AdminController::class, 'verifyStudent'])->name('students.verify');
    
    Route::get('/pembayaran', [AdminController::class, 'payments'])->name('payments');
    Route::get('/pembayaran/catat', [AdminController::class, 'createPayment'])->name('payments.create');
    Route::post('/pembayaran/catat', [AdminController::class, 'storePayment'])->name('payments.store');
    Route::get('/pembayaran/{id}', [AdminController::class, 'showPayment'])->name('payments.show');
    
    Route::get('/free-trial', [AdminController::class, 'freeTrials'])->name('freetrials');
    Route::get('/free-trial/{id}', [AdminController::class, 'showFreeTrial'])->name('freetrials.show');
    Route::post('/free-trial/{id}/progress', [AdminController::class, 'updateFreeTrial'])->name('freetrials.update');

    Route::get('/pengaturan', [AdminController::class, 'settings'])->name('settings');
    Route::post('/pengaturan', [AdminController::class, 'updateSettings'])->name('settings.update');
    Route::get('/riwayat-aktivitas', [AdminController::class, 'logs'])->name('logs');
});
