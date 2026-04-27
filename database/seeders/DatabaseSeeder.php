<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Truncate tables untuk menghindari duplikasi
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        User::truncate();
        Kategori::truncate();
        Produk::truncate();
        Pelanggan::truncate();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // User - pastikan kolom 'role' ada di fillable model User
        User::create([
            'name' => 'Admin SIA',
            'email' => 'admin@buah.com',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir@buah.com',
            'password' => Hash::make('password123'),
            'role' => 'kasir'
        ]);

        // Kategori
        $kategoris = [
            [
                'kode_kategori' => 'KTG001', 
                'nama_kategori' => 'Buah Tropis', 
                'deskripsi' => 'Buah-buahan tropis'
            ],
            [
                'kode_kategori' => 'KTG002', 
                'nama_kategori' => 'Buah Impor', 
                'deskripsi' => 'Buah-buahan impor'
            ],
            [
                'kode_kategori' => 'KTG003', 
                'nama_kategori' => 'Buah Lokal', 
                'deskripsi' => 'Buah-buahan lokal'
            ],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }

        // Produk - pastikan semua field sesuai dengan migration
        $produks = [
            [
                'kategori_id' => 1,
                'kode_produk' => 'APL001',
                'nama_produk' => 'Apel Malang',
                'harga_beli' => 25000,
                'harga_jual' => 35000,
                'stok' => 100,
                'stok_minimum' => 20,
                'satuan' => 'kg',
                'deskripsi' => 'Apel malang segar',
                'aktif' => true  // Tambahkan field 'aktif'
            ],
            [
                'kategori_id' => 1,
                'kode_produk' => 'MNG001',
                'nama_produk' => 'Mangga Harum Manis',
                'harga_beli' => 20000,
                'harga_jual' => 30000,
                'stok' => 80,
                'stok_minimum' => 15,
                'satuan' => 'kg',
                'deskripsi' => 'Mangga harum manis kualitas terbaik',
                'aktif' => true
            ],
            [
                'kategori_id' => 2,
                'kode_produk' => 'APL002',
                'nama_produk' => 'Apel Fuji',
                'harga_beli' => 45000,
                'harga_jual' => 60000,
                'stok' => 50,
                'stok_minimum' => 10,
                'satuan' => 'kg',
                'deskripsi' => 'Apel Fuji import dari Jepang',
                'aktif' => true
            ],
            [
                'kategori_id' => 3,
                'kode_produk' => 'JRK001',
                'nama_produk' => 'Jeruk Medan',
                'harga_beli' => 15000,
                'harga_jual' => 25000,
                'stok' => 120,
                'stok_minimum' => 25,
                'satuan' => 'kg',
                'deskripsi' => 'Jeruk Medan manis segar',
                'aktif' => true
            ],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }

        // Pelanggan
        $pelanggans = [
            [
                'kode_pelanggan' => 'PLG001',
                'nama_pelanggan' => 'Toko Buah Segar',
                'email' => 'tokosegar@email.com',
                'telepon' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 123',
                'tipe' => 'grosir',
                'saldo_piutang' => 0,  // Tambahkan default value
                'batas_kredit' => 10000000
            ],
            [
                'kode_pelanggan' => 'PLG002',
                'nama_pelanggan' => 'Restoran Sari Rasa',
                'email' => 'sari.rasa@email.com',
                'telepon' => '082345678901',
                'alamat' => 'Jl. Sudirman No. 45',
                'tipe' => 'reseller',
                'saldo_piutang' => 0,
                'batas_kredit' => 5000000
            ],
            [
                'kode_pelanggan' => 'PLG003',
                'nama_pelanggan' => 'Pelanggan Retail',
                'tipe' => 'retail',
                'saldo_piutang' => 0  // Tambahkan default value
            ],
        ];

        foreach ($pelanggans as $pelanggan) {
            Pelanggan::create($pelanggan);
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin Login: admin@buah.com / password123');
        $this->command->info('Kasir Login: kasir@buah.com / password123');
    }
}