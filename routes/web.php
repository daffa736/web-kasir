<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;
use App\Models\Produk;
use App\Models\Transaksi;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware(['auth'])->group(function () {
Route::get('/dashboard',[DashboardController::class , 'index'])->name('dashboard');

      Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi/simpan', [TransaksiController::class, 'store']);
    Route::get('/transaksi/struk/{id}', [TransaksiController::class, 'struk'])->name('transaksi.struk');
    Route::get('/transaksi/riwayat', [TransaksiController::class, 'riwayat']);
   
})->middleware('throttle:30,1');

Route::middleware(['auth', 'role:admin'])->group(function(){
    Route::resource('produk', ProdukController::class);
     
});

require __DIR__.'/auth.php';
  