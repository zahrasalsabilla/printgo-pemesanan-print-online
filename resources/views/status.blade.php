@extends('layout')
@section('judul', 'Status Pesanan')
@section('isi')
<h1>Cek status pesanan</h1>

<form method="GET" action="{{ route('status') }}" class="kotak">
    <label for="kode">Kode pesanan</label>
    <div style="display:flex;gap:10px">
        <input id="kode" name="kode" value="{{ $kode }}" placeholder="contoh: PG-AB12CD" required>
        <button class="btn" type="submit">Cari</button>
    </div>
</form>

@if ($kode && !$order)
    <div class="alert err">Pesanan dengan kode <strong>{{ $kode }}</strong> tidak ditemukan. Periksa kembali kodenya.</div>
@endif

@if ($order)
    @php $urutan = ['menunggu', 'diproses', 'selesai', 'diambil']; @endphp
    <div class="kotak" style="margin-top:20px">
        <h2 style="margin-top:0">{{ $order->kode_pesanan }}
            <span class="badge {{ $order->status }}">{{ ucfirst($order->status) }}</span>
        </h2>

        <div class="langkah">
            @foreach ($urutan as $s)
                <div class="{{ $s == $order->status ? 'aktif' : '' }}">{{ ucfirst($s) }}</div>
            @endforeach
        </div>

        <table>
            <tr><th style="width:40%">Nama</th><td>{{ $order->nama }}</td></tr>
            <tr><th>File</th><td>{{ $order->file_nama }}</td></tr>
            <tr><th>Jenis cetak</th><td>{{ $order->jenis_cetak == 'berwarna' ? 'Berwarna' : 'Hitam putih' }}</td></tr>
            <tr><th>Halaman x salinan</th><td>{{ $order->jumlah_halaman }} x {{ $order->jumlah_salinan }}</td></tr>
            <tr><th>Total harga</th><td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td></tr>
            <tr><th>Dipesan</th><td>{{ $order->created_at->format('d M Y H:i') }}</td></tr>
        </table>
    </div>
@endif
@endsection