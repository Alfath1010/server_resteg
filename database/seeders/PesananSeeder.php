<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PesananSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat data pelanggan terlebih dahulu
        DB::table('pelanggan')->insert([
            [
                'nama_pelanggan' => 'Budi Santoso',
                'nomor_meja' => '1',
                'no_telepon' => '081234567890',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nama_pelanggan' => 'Siti Aminah',
                'nomor_meja' => '2',
                'no_telepon' => '081234567891',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nama_pelanggan' => 'Ahmad Hidayat',
                'nomor_meja' => '3',
                'no_telepon' => '081234567892',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nama_pelanggan' => 'Dewi Lestari',
                'nomor_meja' => '4',
                'no_telepon' => '081234567893',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nama_pelanggan' => 'Rudi Hartono',
                'nomor_meja' => '5',
                'no_telepon' => '081234567894',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        // Buat data kategori menu
        DB::table('kategori_menu')->insert([
            ['nama_kategori' => 'Makanan'],
            ['nama_kategori' => 'Minuman'],
            ['nama_kategori' => 'Dessert'],
        ]);

        // Buat data menu
        DB::table('menu')->insert([
            [
                'nama_menu' => 'Nasi Goreng',
                'harga' => 35000,
                'id_kategori' => 1,
            ],
            [
                'nama_menu' => 'Mie Goreng',
                'harga' => 30000,
                'id_kategori' => 1,
            ],
            [
                'nama_menu' => 'Soto Ayam',
                'harga' => 25000,
                'id_kategori' => 1,
            ],
            [
                'nama_menu' => 'Es Jeruk',
                'harga' => 8000,
                'id_kategori' => 2,
            ],
            [
                'nama_menu' => 'Es Cendol',
                'harga' => 10000,
                'id_kategori' => 2,
            ],
            [
                'nama_menu' => 'Teh Manis',
                'harga' => 5000,
                'id_kategori' => 2,
            ],
            [
                'nama_menu' => 'Puding Coklat',
                'harga' => 15000,
                'id_kategori' => 3,
            ],
            [
                'nama_menu' => 'Tiramisu',
                'harga' => 20000,
                'id_kategori' => 3,
            ],
        ]);

        // Buat data pesanan
        DB::table('pesanan')->insert([
            [
                'id_pelanggan' => 1,
                'tanggal_pesanan' => Carbon::now()->subDays(5),
                'total_bayar' => 80000,
                'status_pesanan' => 'Selesai',
            ],
            [
                'id_pelanggan' => 2,
                'tanggal_pesanan' => Carbon::now()->subDays(3),
                'total_bayar' => 65000,
                'status_pesanan' => 'Selesai',
            ],
            [
                'id_pelanggan' => 3,
                'tanggal_pesanan' => Carbon::now()->subDays(1),
                'total_bayar' => 50000,
                'status_pesanan' => 'Selesai',
            ],
            [
                'id_pelanggan' => 4,
                'tanggal_pesanan' => Carbon::now(),
                'total_bayar' => 75000,
                'status_pesanan' => 'Proses',
            ],
            [
                'id_pelanggan' => 5,
                'tanggal_pesanan' => Carbon::now(),
                'total_bayar' => 0,
                'status_pesanan' => 'Draft',
            ],
        ]);
    }
}
