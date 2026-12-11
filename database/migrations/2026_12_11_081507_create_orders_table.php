<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan', 20)->unique();
            $table->string('nama');
            $table->string('no_hp', 20);
            $table->string('file_path');
            $table->string('file_nama');
            $table->enum('jenis_cetak', ['hitam_putih', 'berwarna']);
            $table->unsignedInteger('jumlah_halaman');
            $table->unsignedInteger('jumlah_salinan');
            $table->unsignedInteger('total_harga');
            $table->text('catatan')->nullable();
            $table->enum('status', ['menunggu', 'diproses', 'selesai', 'diambil'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};