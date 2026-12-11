@extends('layout')
@section('judul', 'Beranda')
@section('isi')
<section class="hero">
    <h1>Print dokumen tanpa antre, pesan dari rumah.</h1>
    <p>Unggah file, pilih jenis cetak, lihat harga langsung, lalu pantau pesanan sampai siap diambil.</p>
    <a href="{{ route('pesan') }}" class="btn">Pesan sekarang</a>
</section>

<h2>Daftar harga</h2>
<div class="grid">
    <div class="kotak hp">
        <h3>Hitam putih</h3>
        <div class="harga">Rp {{ number_format($harga['hitam_putih'], 0, ',', '.') }}</div>
        <p>per halaman</p>
    </div>
    <div class="kotak wr">
        <h3>Berwarna</h3>
        <div class="harga">Rp {{ number_format($harga['berwarna'], 0, ',', '.') }}</div>
        <p>per halaman</p>
    </div>
</div>

<h2>Cara memesan</h2>
<div class="grid">
    <div class="kotak"><h3>1. Isi data</h3><p>Masukkan nama dan nomor HP.</p></div>
    <div class="kotak"><h3>2. Unggah file</h3><p>Format PDF, Word, atau gambar (maks. 10 MB).</p></div>
    <div class="kotak"><h3>3. Kirim pesanan</h3><p>Simpan kode pesanan yang muncul.</p></div>
    <div class="kotak"><h3>4. Pantau status</h3><p>Cek kapan pesanan selesai dan siap diambil.</p></div>
</div>
@endsection