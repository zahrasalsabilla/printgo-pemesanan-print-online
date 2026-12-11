<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function home()
    {
        return view('home', ['harga' => Order::HARGA]);
    }

    public function create()
    {
        return view('order', ['harga' => Order::HARGA]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'           => 'required|string|max:100',
            'no_hp'          => 'required|string|max:20',
            'dokumen'        => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'jenis_cetak'    => 'required|in:hitam_putih,berwarna',
            'jumlah_halaman' => 'required|integer|min:1|max:1000',
            'jumlah_salinan' => 'required|integer|min:1|max:100',
            'catatan'        => 'nullable|string|max:500',
        ]);

        $file = $request->file('dokumen');

        $order = Order::create([
            'kode_pesanan'   => 'PG-' . strtoupper(Str::random(6)),
            'nama'           => $data['nama'],
            'no_hp'          => $data['no_hp'],
            'file_path'      => $file->store('dokumen', 'public'),
            'file_nama'      => $file->getClientOriginalName(),
            'jenis_cetak'    => $data['jenis_cetak'],
            'jumlah_halaman' => $data['jumlah_halaman'],
            'jumlah_salinan' => $data['jumlah_salinan'],
            // Harga dihitung ulang di server supaya tidak bisa diubah dari browser
            'total_harga'    => Order::hitungHarga($data['jenis_cetak'], $data['jumlah_halaman'], $data['jumlah_salinan']),
            'catatan'        => $data['catatan'] ?? null,
        ]);

        return redirect()->route('status', ['kode' => $order->kode_pesanan])
            ->with('sukses', 'Pesanan berhasil dikirim! Simpan kode pesanan Anda.');
    }

    public function status(Request $request)
    {
        $kode = strtoupper(trim($request->query('kode', '')));
        $order = $kode ? Order::where('kode_pesanan', $kode)->first() : null;

        return view('status', ['kode' => $kode, 'order' => $order]);
    }
}