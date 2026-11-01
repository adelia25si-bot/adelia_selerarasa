@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2>Edit Pesanan</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('pesanans.update', $pesanan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Pelanggan</label>
                    <select name="pelanggan_id" class="form-control" required>
                        @foreach ($pelanggans as $pelanggan)
                            <option value="{{ $pelanggan->id }}"
                                {{ old('pelanggan_id', $pesanan->pelanggan_id) == $pelanggan->id ? 'selected' : '' }}>
                                {{ $pelanggan->nama_pelanggan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pesanan</label>
                    <input type="date" name="tanggal_pesanan"
                        class="form-control"
                        value="{{ old('tanggal_pesanan', $pesanan->tanggal_pesanan) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Total Harga</label>
                    <input type="number" name="total_harga"
                        class="form-control"
                        value="{{ old('total_harga', $pesanan->total_harga) }}"
                        min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        @foreach (['menunggu', 'diproses', 'selesai'] as $status)
                            <option value="{{ $status }}"
                                {{ old('status', $pesanan->status) == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('pesanans.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
