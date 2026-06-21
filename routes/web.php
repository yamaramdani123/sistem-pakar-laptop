<?php

use App\Http\Controllers\Admin\BasisPengetahuanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DiagnosaController as AdminDiagnosaController;
use App\Http\Controllers\Admin\GejalaController;
use App\Http\Controllers\Admin\KerusakanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\TempatServisController as AdminTempatServisController;
use App\Http\Controllers\DiagnosaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KomponenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TempatServisController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/diagnosa', [DiagnosaController::class, 'index'])->name('diagnosa.index');
Route::post('/diagnosa/proses', [DiagnosaController::class, 'proses'])->name('diagnosa.proses');
Route::get('/diagnosa/hasil/{id}', [DiagnosaController::class, 'hasil'])->name('diagnosa.hasil');
Route::get('/diagnosa/riwayat', [DiagnosaController::class, 'riwayat'])->name('diagnosa.riwayat');

Route::get('/komponen', [KomponenController::class, 'index'])->name('komponen');
Route::get('/tempat-servis', [TempatServisController::class, 'index'])->name('tempat-servis');

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('/kerusakan', KerusakanController::class)->except('show');
    Route::resource('/gejala', GejalaController::class)->except('show');

    Route::get('/basis-pengetahuan', [BasisPengetahuanController::class, 'index'])->name('basis-pengetahuan.index');
    Route::get('/basis-pengetahuan/create', [BasisPengetahuanController::class, 'create'])->name('basis-pengetahuan.create');
    Route::post('/basis-pengetahuan', [BasisPengetahuanController::class, 'store'])->name('basis-pengetahuan.store');
    Route::delete('/basis-pengetahuan/{basisPengetahuan}', [BasisPengetahuanController::class, 'destroy'])->name('basis-pengetahuan.destroy');

    Route::resource('/tempat-servis', AdminTempatServisController::class);

    Route::get('/diagnosa', [AdminDiagnosaController::class, 'index'])->name('diagnosa.index');
    Route::get('/diagnosa/{diagnosa}', [AdminDiagnosaController::class, 'show'])->name('diagnosa.show');
    Route::delete('/diagnosa/{diagnosa}', [AdminDiagnosaController::class, 'destroy'])->name('diagnosa.destroy');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/diagnosa-pdf', [LaporanController::class, 'diagnosaPdf'])->name('laporan.diagnosa-pdf');
    Route::get('/laporan/kerusakan-pdf', [LaporanController::class, 'kerusakanPdf'])->name('laporan.kerusakan-pdf');
});

require __DIR__ . '/auth.php';
