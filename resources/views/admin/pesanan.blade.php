@extends('layout')
@section('judul', 'Kelola Pesanan')
@section('isi')
<div style="display:flex;justify-content:space-between;align-items:center;margin-top:20px">
    <h1 style="margin:0">Kelola pesanan</h1>
    <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="btn abu kecil" type="submit">Keluar</button>
    </form>
</div>

<div class="scroll" style="margin-top:16px">
<table>
    <thead>
        <tr><th>Kode</th><th>Pelanggan</th><th>Detail cetak</th><th>Total</th><th>File</th><th>Status</th></tr>
    </thead>
    <tbody>
    @forelse ($orders as $o)
        <tr>
            <td>{{ $o->kode_pesanan }}<br><small>{{ $o->created_at->format('d/m/y H:i') }}</small></td>
            <td>{{ $o->nama }}<br><small>{{ $o->no_hp }}</small></td>
            <td>
                {{ $o->jenis_cetak == 'berwarna' ? 'Berwarna' : 'Hitam putih' }}<br>
                {{ $o->jumlah_halaman }} hal x {{ $o->jumlah_salinan }}
                @if ($o->catatan)<br><small>Catatan: {{ $o->catatan }}</small>@endif
            </td>
            <td>Rp {{ number_format($o->total_harga, 0, ',', '.') }}</td>
            <td><a href="{{ asset('storage/' . $o->file_path) }}" target="_blank">{{ $o->file_nama }}</a></td>
            <td>
                <form method="POST" action="{{ route('admin.status', $o) }}">
                    @csrf @method('PATCH')
                    <select name="status" onchange="this.form.submit()">
                        @foreach (['menunggu', 'diproses', 'selesai', 'diambil'] as $s)
                            <option value="{{ $s }}" @selected($o->status == $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Belum ada pesanan masuk.</td></tr>
    @endforelse
    </tbody>
</table>
</div>

<div style="margin-top:16px">{{ $orders->links() }}</div>
@endsection