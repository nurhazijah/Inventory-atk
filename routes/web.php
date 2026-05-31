<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'DashboardController@index');

Route::resource('barang', 'BarangController');