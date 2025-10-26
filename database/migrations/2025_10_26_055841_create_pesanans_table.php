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
            $table->integer('id_pelanggan')->primary()->unique();
            $table->string('nama_pelanggan');
            $table->string('nomor_meja');
            $table->string('no_telepon');
            $table->timestamps();
        });
        
        Schema::create('menu', function (Blueprint $table) {
            $table->integer('id_menu')->primary()->unique();
            $table->string('nama_menu');
            $table->integer('harga');
            $table->string('kategori');
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->integer('id_pesanan')->primary()->unique();
            $table->integer('id_pelanggan');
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
            $table->integer('id_pembayaran')->primary()->unique();
            $table->integer('id_pesanan');
            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanan')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->dateTime('tanggal_pembayaran');
            $table->enum('status_verifikasi', ['Pending', 'Verifikasi']);
        });

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->integer('id')->primary()->unique();
            $table->integer('id_pesanan');
            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanan')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->integer('id_menu');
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
        Schema::dropIfExists('pelanggan');
        Schema::dropIfExists('menu');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('detail_pesanan');
    }
};
