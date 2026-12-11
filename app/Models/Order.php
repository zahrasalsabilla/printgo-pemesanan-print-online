<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Harga per halaman (Rupiah)
    public const HARGA = [
        'hitam_putih' => 500,
        'berwarna'    => 1500,
    ];

    protected $fillable = [
        'kode_pesanan', 'nama', 'no_hp', 'file_path', 'file_nama',
        'jenis_cetak', 'jumlah_halaman', 'jumlah_salinan',
        'total_harga', 'catatan', 'status',
    ];

    public static function hitungHarga(string $jenis, int $halaman, int $salinan): int
    {
        return self::HARGA[$jenis] * $halaman * $salinan;
    }
}