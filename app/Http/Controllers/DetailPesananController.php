<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailPesananController extends Controller
{
    public function index()
    {
        $detailPesanans = DB::table('detail_pesanans')
        ->join('pesanans', 'detail_pesanans.pesanan_id', '=', 'pesanans.id')
        ->leftJoin('menus', 'detail_pesanans.menu_id', '=', 'menus.id')
        ->select(
            'detail_pesanans.*',
            'pesanans.id as nomor_pesanan',
            'menus.nama_menu'
        )
        ->where(function ($query) {
            $query->where('detail_pesanans.jumlah', '>=', 1)
                  ->where('detail_pesanans.subtotal', '>=', 0);
        })
        ->get();

    return view('detail_pesanans.index', compact('detailPesanans'));
    }

    public function create()
    {
    $pesanans = DB::table('pesanans')->get();
    $menus = DB::table('menus')->get();

    return view('detail_pesanans.create', compact('pesanans', 'menus'));
    }

   public function store(Request $request)
    {
    $request->validate([
        'pesanan_id' => 'required|exists:pesanans,id',
        'menu_id' => 'required|exists:menus,id',
        'jumlah' => 'required|integer|min:1',
        'subtotal' => 'required|numeric|min:0',
    ]);

    DB::table('detail_pesanans')->insert([
        'pesanan_id' => $request->pesanan_id,
        'menu_id' => $request->menu_id,
        'jumlah' => $request->jumlah,
        'subtotal' => $request->subtotal,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->route('detail-pesanans.index')
        ->with('success', 'Detail pesanan berhasil ditambahkan!');
    }

    public function edit($id)
    {
    $detail = DB::table('detail_pesanans')->where('id', $id)->first();
    $pesanans = DB::table('pesanans')->get();
    $menus = DB::table('menus')->get();

    return view('detail_pesanans.edit', compact('detail', 'pesanans', 'menus'));
    }

    public function update(Request $request, $id)
    {
    $request->validate([
        'pesanan_id' => 'required|exists:pesanans,id',
        'menu_id' => 'required|exists:menus,id',
        'jumlah' => 'required|integer|min:1',
        'subtotal' => 'required|numeric|min:0',
    ]);

    DB::table('detail_pesanans')
        ->where('id', $id)
        ->update([
            'pesanan_id' => $request->pesanan_id,
            'menu_id' => $request->menu_id,
            'jumlah' => $request->jumlah,
            'subtotal' => $request->subtotal,
            'updated_at' => now(),
        ]);

    return redirect()->route('detail-pesanans.index')
        ->with('success', 'Detail pesanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
    DB::table('detail_pesanans')->where('id', $id)->delete();

    return redirect()->route('detail-pesanans.index')
        ->with('success', 'Detail pesanan berhasil dihapus!');
    }

}


