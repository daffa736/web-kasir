<?php

use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::get('/index',[TransaksiController::class,'ApiIndex']);

Route::POST('/transaksi',[TransaksiController::class,'store']);