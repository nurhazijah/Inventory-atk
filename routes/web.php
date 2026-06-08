<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'DashboardController@index');

Route::resource('barang', 'BarangController');

Route::resource('kategori', KategoriController::class);