<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
               $pesanans = Pesanan::with('pelanggan')->get();

        return view('pesanans.index', compact('pesanans'));
    }

    /**
     * Show the form for creating a new resource.
     */


    public function create()
    {
    $pelanggans = Pelanggan::all();

    return view('pesanans.create', compact('pelanggans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_pesanan' => 'required|date',
            'total_harga' => 'required|numeric|min:0',
            'status' => 'required|string',
        ]);


        Pesanan::create($request->only([
            'pelanggan_id',
            'tanggal_pesanan',
            'total_harga',
            'status',
        ]));

        return redirect()->route('pesanans.index')
            ->with('success', 'Pesanan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pesanan $pesanan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pesanan $pesanan)
    {
        $pelanggans = Pelanggan::all();

    return view('pesanans.edit', compact('pesanan', 'pelanggans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pesanan $pesanan)
    {
        $request->validate([
        'pelanggan_id' => 'required|exists:pelanggans,id',
        'tanggal_pesanan' => 'required|date',
        'total_harga' => 'required|numeric|min:0',
        'status' => 'required|string',
    ]);

    $pesanan->update($request->only([
        'pelanggan_id',
        'tanggal_pesanan',
        'total_harga',
        'status',
    ]));

    return redirect()->route('pesanans.index')
        ->with('success', 'Pesanan berhasil diperbarui!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pesanan $pesanan)
    {
           $pesanan->delete();

    return redirect()->route('pesanans.index')
        ->with('success', 'Pesanan berhasil dihapus!');
    }
}
