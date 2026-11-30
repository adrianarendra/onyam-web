<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_po', 30)->unique();
            $table->string('nama_pemesan', 100);
            $table->string('no_wa', 20);
            $table->date('tanggal_ambil')->index();
            $table->string('lokasi_ambil', 100);
            $table->string('metode_pembayaran', 20)->default('qris');
            $table->string('status_pembayaran', 20)->default('belum_bayar')->index();
            $table->string('status_pesanan', 20)->default('menunggu');
            $table->unsignedInteger('total_harga')->default(0)->index();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
