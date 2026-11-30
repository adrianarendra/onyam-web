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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu', 100)->unique();
            $table->string('kategori', 50);
            $table->unsignedInteger('harga_dasar');
            $table->unsignedSmallInteger('kode_pembeda')->default(0);
            $table->unsignedInteger('harga_jual')->unique();
            $table->text('deskripsi')->nullable();
            $table->string('gambar', 255)->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
