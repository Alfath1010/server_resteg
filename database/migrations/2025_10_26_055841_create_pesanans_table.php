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
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->increments('id_pelanggan');
            $table->string('nama_pelanggan');
            $table->string('nomor_meja');
            $table->string('no_telepon');
            $table->timestamps();
        });
        
        Schema::create('kategori_menu', function (Blueprint $table) {
            $table->increments('id_kategori');
            $table->string('nama_kategori');
        });

        Schema::create('menu', function (Blueprint $table) {
            $table->increments('id_menu');
            $table->string('nama_menu');
            $table->integer('harga');
            $table->unsignedInteger('id_kategori');
            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori_menu')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->unsignedInteger('id_pelanggan');
            $table->foreign('id_pelanggan')
                ->references('id_pelanggan')
                ->on('pelanggan')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->dateTime('tanggal_pesanan');
            $table->integer('total_bayar');
            $table->enum('status_pesanan', ['Draft', 'Proses', 'Selesai', 'Batal']);
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->unsignedInteger('id_pesanan');
            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanan')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->dateTime('tanggal_pembayaran');
            $table->enum('status_verifikasi', ['Pending', 'Verifikasi']);
        });

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_pesanan');
            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanan')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->unsignedInteger('id_menu');
            $table->foreign('id_menu')
                ->references('id_menu')
                ->on('menu')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->integer('jumlah');
            $table->string('catatan_khusus');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('menu');
        Schema::dropIfExists('kategori_menu');
        Schema::dropIfExists('pelanggan');
    }
};
