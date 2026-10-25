<?php

namespace App\Http\Controllers;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $today =today();
    $totalProduk = Produk::count();

    $stokMenipis = Produk::where('stok', '<', 5)->count();

    $transaksiHariIni = Transaksi::whereDate('created_at',$today)->count();
    $pendapatanHariIni = Transaksi::whereDate('created_at',$today)->sum('total_harga');
    $transaksiTerbaru = Transaksi::whereDate('created_at', $today)->latest()->take(5)->get();

    return view('dashboard',compact(
        'totalProduk',
        'stokMenipis',
        'transaksiHariIni',
        'pendapatanHariIni',
        'transaksiTerbaru'
    ));
    }
}
