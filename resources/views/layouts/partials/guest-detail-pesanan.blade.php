<section class="container-fluid py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h5 class="section-title">Detail Pesanan</h5>
            <h1>Daftar Detail Pesanan</h1>
        </div>

        @if(isset($detailPesanans) && $detailPesanans->count())
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pesanan</th>
                            <th>Menu</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($detailPesanans as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $detail->pesanan_id }}</td>
                                <td>{{ $detail->nama_menu }}</td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center">Belum ada detail pesanan.</p>
        @endif
    </div>
</section>
