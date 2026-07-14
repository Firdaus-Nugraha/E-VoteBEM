<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VotingController;
use App\Http\Controllers\RealCountController;
use App\Http\Controllers\AdminController;

// Rute Default - alihkan ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Publik (Real Count & API)
Route::get('/realcount', [RealCountController::class, 'index'])->name('realcount');
Route::get('/api/realcount', [RealCountController::class, 'getRealCountData'])->name('api.realcount');

// Area Mahasiswa (Dilindungi Guard mahasiswa)
Route::middleware('auth:mahasiswa')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/detail/{id}', [DashboardController::class, 'showDetail'])->name('detail');
    Route::post('/vote', [VotingController::class, 'store'])->name('vote.store');
    Route::get('/sukses', [VotingController::class, 'sukses'])->name('sukses');
    
    // Fitur Ganti Password Mahasiswa
    Route::get('/password', [App\Http\Controllers\PasswordController::class, 'showChangePassword'])->name('password.change');
    Route::post('/password', [App\Http\Controllers\PasswordController::class, 'changePassword'])->name('password.update');
});

// Area Admin (Dilindungi Guard admin)
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/toggle-jadwal/{id}', [AdminController::class, 'toggleJadwal'])->name('admin.toggle-jadwal');
    Route::post('/admin/reset', [AdminController::class, 'resetVoting'])->name('admin.reset');
    
    // Kelola Data Mahasiswa (Impor Excel/CSV & CRUD manual)
    Route::get('/admin/mahasiswa', [AdminController::class, 'showMahasiswa'])->name('admin.mahasiswa');
    Route::post('/admin/mahasiswa/store', [AdminController::class, 'storeMahasiswa'])->name('admin.mahasiswa.store');
    Route::post('/admin/mahasiswa/import', [AdminController::class, 'importMahasiswa'])->name('admin.mahasiswa.import');
    Route::delete('/admin/mahasiswa/{nim}', [AdminController::class, 'destroyMahasiswa'])->name('admin.mahasiswa.destroy');
    
    // Kelola Data Kandidat (CRUD)
    Route::get('/admin/kandidat', [AdminController::class, 'showKandidat'])->name('admin.kandidat');
    Route::get('/admin/kandidat/create', [AdminController::class, 'createKandidat'])->name('admin.kandidat.create');
    Route::post('/admin/kandidat', [AdminController::class, 'storeKandidat'])->name('admin.kandidat.store');
    Route::get('/admin/kandidat/{id}/edit', [AdminController::class, 'editKandidat'])->name('admin.kandidat.edit');
    Route::post('/admin/kandidat/{id}/update', [AdminController::class, 'updateKandidat'])->name('admin.kandidat.update');
    Route::delete('/admin/kandidat/{id}', [AdminController::class, 'destroyKandidat'])->name('admin.kandidat.destroy');
    
    // Kelola Jadwal Pemilihan
    Route::get('/admin/jadwal', [AdminController::class, 'showJadwal'])->name('admin.jadwal');
    Route::post('/admin/jadwal/update', [AdminController::class, 'updateJadwal'])->name('admin.jadwal.update');
    Route::post('/admin/jadwal/{id}/umumkan-hasil', [AdminController::class, 'umumkanHasil'])
    ->name('admin.umumkan-hasil');
});
