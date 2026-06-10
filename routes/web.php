<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\PengeluaranController;

Route::get('/', function () {
    return redirect('/login');
});

Auth::routes([
    'register' => false,
]);

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Redirect home ke dashboard
    Route::get('/home', function () {
        return redirect('/dashboard');
    })->name('home');

    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');

    Route::get('/stok-masuk', [StokMasukController::class, 'index'])->name('stok-masuk.index');
    Route::get('/stok-masuk/create', [StokMasukController::class, 'create'])->name('stok-masuk.create');
    Route::post('/stok-masuk/store', [StokMasukController::class, 'store'])->name('stok-masuk.store');
    Route::get('/stok-masuk/edit/{id}', [StokMasukController::class, 'edit'])->name('stok-masuk.edit');
    Route::put('/stok-masuk/update/{id}', [StokMasukController::class, 'update'])->name('stok-masuk.update');
    Route::delete('/stok-masuk/delete/{id}', [StokMasukController::class, 'destroy'])->name('stok-masuk.destroy');

    Route::get('/pengeluaran', [PengeluaranController::class, 'index'])->name('pengeluaran.index');
    Route::get('/pengeluaran/create', [PengeluaranController::class, 'create'])->name('pengeluaran.create');
    Route::post('/pengeluaran/store', [PengeluaranController::class, 'store'])->name('pengeluaran.store');
    Route::get('/pengeluaran/edit/{id}', [PengeluaranController::class, 'edit'])->name('pengeluaran.edit');
    Route::put('/pengeluaran/update/{id}', [PengeluaranController::class, 'update'])->name('pengeluaran.update');
    Route::delete('/pengeluaran/delete/{id}', [PengeluaranController::class, 'destroy'])->name('pengeluaran.destroy');
});