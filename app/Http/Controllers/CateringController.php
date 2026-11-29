<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\CateringConfirmationMail;

class CateringController extends Controller
{
    public function store(Request $request)
{
    $validated = $request->validate([
        'nama_pemesan' => 'required|string|max:255',
        'kontak' => 'required|string|max:20',
        'email' => 'required|email',
        'menu_id' => 'required|exists:menus,id',
        'jumlah' => 'required|integer|min:1',
        'tanggal_acara' => 'required|date|after_or_equal:today',
        'jenis_acara' => 'required|string|max:255',
        'alamat' => 'required|string',
        'catatan' => 'nullable|string',
    ]);

    $pesanan = DB::transaction(function () use ($validated) {
        $menu = Menu::findOrFail($validated['menu_id']);

        $pelanggan = Pelanggan::create([
            'nama_pelanggan' => $validated['nama_pemesan'],
            'email' => $validated['email'],
            'no_telepon' => $validated['kontak'],
            'alamat' => $validated['alamat'],
        ]);

        $total = $menu->harga * $validated['jumlah'];

        $pesanan = Pesanan::create([
            'pelanggan_id' => $pelanggan->id,
            'tanggal_pesanan' => now()->toDateString(),
            'total_harga' => $total,
            'status' => 'menunggu',
            'tanggal_acara' => $validated['tanggal_acara'],
            'jenis_acara' => $validated['jenis_acara'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        DetailPesanan::create([
            'pesanan_id' => $pesanan->id,
            'menu_id' => $menu->id,
            'jumlah' => $validated['jumlah'],
            'subtotal' => $total,
        ]);

        return $pesanan;
    });

    $pesanan->load('pelanggan');

    Mail::to($validated['email'])
        ->send(new CateringConfirmationMail($pesanan));

    return redirect('/guest')
        ->with('success', 'Pesanan catering berhasil dikirim!');
}
}

