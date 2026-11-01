@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2>Tambah Detail Pesanan</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('detail-pesanans.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nomor Pesanan</label>
                    <select name="pesanan_id" class="form-control" required>
                        <option value="">Pilih Pesanan</option>
                        @foreach ($pesanans as $pesanan)
                            <option value="{{ $pesanan->id }}">
                                Pesanan #{{ $pesanan->id }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Menu</label>
                    <select name="menu_id" class="form-control" required>
                        <option value="">Pilih Menu</option>
                        @foreach ($menus as $menu)
                            <option value="{{ $menu->id }}">
                                {{ $menu->nama_menu }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" min="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Subtotal</label>
                    <input type="number" name="subtotal" class="form-control" min="0" required>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('detail-pesanans.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
