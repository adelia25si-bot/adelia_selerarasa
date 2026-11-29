<section class="container-fluid py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h5 class="section-title">Pesanan</h5>
            <h1>Daftar Pesanan</h1>
        </div>

        @if(isset($pesanans) && $pesanans->count())
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Tanggal Pesanan</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanans as $pesanan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $pesanan->pelanggan->nama_pelanggan ?? '-' }}</td>
                                <td>{{ $pesanan->tanggal_acara ?? $pesanan->tanggal_pesanan }}</td>
                                <td>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                <td>{{ $pesanan->status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center">Belum ada data pesanan.</p>
        @endif
    </div>
</section>
