<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Pesanan Catering</title>
</head>
<body>
    <h2>Terima kasih telah memesan di Selera Rasa!</h2>

    <p>Halo, {{ $pesanan->pelanggan->nama_pelanggan }}.</p>

    <p>Pesanan catering kamu berhasil kami terima.</p>

    <h3>Detail Pesanan</h3>

    <p>Tanggal Acara: {{ $pesanan->tanggal_acara }}</p>
    <p>Jenis Acara: {{ $pesanan->jenis_acara }}</p>
    <p>Status: {{ $pesanan->status }}</p>
    <p>Total Harga: Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>

    <p>Terima kasih telah mempercayakan kebutuhan catering kamu kepada Selera Rasa.</p>

    <p>Salam,<br>Tim Selera Rasa</p>
</body>
</html>
