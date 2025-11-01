<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

// =====================================
// HALAMAN UMUM
// =====================================
Route::get('/', [App\Http\Controllers\Beranda::class, 'index'])->name('beranda');
Route::get('/datadiri', [App\Http\Controllers\DataDiri::class, 'index'])->name('datadiri');
Route::resource('aktivitas', App\Http\Controllers\AktivitasController::class)->names([
    'index' => 'aktivitas.index',
    'create' => 'aktivitas.create',
    'store' => 'aktivitas.store',
    'edit' => 'aktivitas.edit',
    'update' => 'aktivitas.update',
    'destroy' => 'aktivitas.destroy',
    'show' => 'aktivitas.show',
]);
Route::get('/kontak', [App\Http\Controllers\Kontak::class, 'index'])->name('kontak');
Route::post('/kontak/kirim', [App\Http\Controllers\Kontak::class, 'kirim'])->name('kontak.kirim');

// =====================================
// ADMIN ROUTES
// =====================================
Route::prefix('admin')->name('admin.')->middleware('web')->group(function () {
    // Login + Logout
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard (butuh login admin)
    Route::middleware(['auth', 'is_admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });
});

// =====================================
// TESTING ROUTES (bukan bagian admin)
// =====================================
Route::get('/csrf-test', function () {
    return csrf_token();
});

Route::get('/test-session', function () {
    session(['key' => 'value']);
    return session('key');
});
