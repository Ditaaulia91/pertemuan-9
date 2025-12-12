<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;

Route::get('/produks', [ProdukController::class, 'index']);
Route::get('/produks/create', [ProdukController::class, 'create']);
Route::get('/produks/store', [ProdukController::class, 'store']);


Route::get('/', function () {
    return view('welcome');
});
