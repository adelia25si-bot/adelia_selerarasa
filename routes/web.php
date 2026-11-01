<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\DetailPesananController;


Route::get('/', function () {
    $pesanans = \App\Models\Pesanan::with('pelanggan')->get();

    $detailPesanans = \Illuminate\Support\Facades\DB::table('detail_pesanans')
        ->join('pesanans', 'detail_pesanans.pesanan_id', '=', 'pesanans.id')
        ->join('menus', 'detail_pesanans.menu_id', '=', 'menus.id')
        ->select(
            'detail_pesanans.*',
            'pesanans.id as nomor_pesanan',
            'menus.nama_menu'
        )
        ->get();

    return view('guest', compact('pesanans', 'detailPesanans'));
});

Route::get('/guest', function () {
    $pesanans = \App\Models\Pesanan::with('pelanggan')->get();

    $detailPesanans = \Illuminate\Support\Facades\DB::table('detail_pesanans')
        ->join('pesanans', 'detail_pesanans.pesanan_id', '=', 'pesanans.id')
        ->join('menus', 'detail_pesanans.menu_id', '=', 'menus.id')
        ->select(
            'detail_pesanans.*',
            'pesanans.id as nomor_pesanan',
            'menus.nama_menu'
        )
        ->get();

    return view('guest', compact('pesanans', 'detailPesanans'));
});

Route::get('/admin', function () {
    return view('admin');
});

Route::resource('menus', MenuController::class);

Route::resource('kategoris', KategoriController::class);

Route::resource('pelanggans', PelangganController::class);

Route::resource('users', UserController::class);

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/auth', function () {
    return view('login');
});

Route::post('/auth', [AuthController::class, 'login']);

Route::get('/dashboard', function () {
    return view('admin');
})->name('dashboard');

Route::resource('pesanans', PesananController::class);

Route::resource('detail-pesanans', DetailPesananController::class);
