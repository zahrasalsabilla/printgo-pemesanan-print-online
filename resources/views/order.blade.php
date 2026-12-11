@extends('layout')
@section('judul', 'Pesan Print')
@section('isi')
<h1>Form pemesanan</h1>

@if ($errors->any())
    <div class="alert err">
        <ul style="margin:0;padding-left:18px">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('pesan.simpan') }}" enctype="multipart/form-data" class="kotak">
    @csrf
    <div class="baris">
        <div>
            <label for="nama">Nama</label>
            <input id="nama" name="nama" value="{{ old('nama') }}" required>
        </div>
        <div>
            <label for="no_hp">Nomor HP / WhatsApp</label>
            <input id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required>
        </div>
    </div>

    <label for="dokumen">File dokumen (PDF, DOC, DOCX, JPG, PNG, maks. 10 MB)</label>
    <input id="dokumen" type="file" name="dokumen" required>

    <label for="jenis_cetak">Jenis cetakan</label>
    <select id="jenis_cetak" name="jenis_cetak">
        <option value="hitam_putih" @selected(old('jenis_cetak') == 'hitam_putih')>Hitam putih - Rp {{ number_format($harga['hitam_putih'], 0, ',', '.') }}/hal</option>
        <option value="berwarna" @selected(old('jenis_cetak') == 'berwarna')>Berwarna - Rp {{ number_format($harga['berwarna'], 0, ',', '.') }}/hal</option>
    </select>

    <div class="baris">
        <div>
            <label for="jumlah_halaman">Jumlah halaman</label>
            <input id="jumlah_halaman" type="number" min="1" name="jumlah_halaman" value="{{ old('jumlah_halaman', 1) }}" required>
        </div>
        <div>
            <label for="jumlah_salinan">Jumlah salinan</label>
            <input id="jumlah_salinan" type="number" min="1" name="jumlah_salinan" value="{{ old('jumlah_salinan', 1) }}" required>
        </div>
    </div>

    <label for="catatan">Catatan (opsional)</label>
    <textarea id="catatan" name="catatan" rows="3">{{ old('catatan') }}</textarea>

    <div class="total">
        <span>Perkiraan total</span>
        <strong id="total">Rp 0</strong>
    </div>

    <button type="submit" class="btn">Kirim pesanan</button>
</form>
@endsection

@push('script')
<script>
    // Perkiraan harga langsung di browser. Harga resmi tetap dihitung ulang oleh server.
    const harga = @json($harga);
    const jenis = document.getElementById('jenis_cetak');
    const hal = document.getElementById('jumlah_halaman');
    const salinan = document.getElementById('jumlah_salinan');
    const total = document.getElementById('total');

    function hitung() {
        const h = Math.max(parseInt(hal.value) || 0, 0);
        const s = Math.max(parseInt(salinan.value) || 0, 0);
        total.textContent = 'Rp ' + (harga[jenis.value] * h * s).toLocaleString('id-ID');
    }
    [jenis, hal, salinan].forEach(el => el.addEventListener('input', hitung));
    hitung();
</script>
@endpush