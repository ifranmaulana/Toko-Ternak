<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed USERS
        DB::table('USERS')->insert([
            [
                'ID_USER' => 1,
                'USERNAME' => 'admin',
                'PASSWORD' => 'admin123',
                'ROLE' => 'ADMIN',
                'NAMA_LENGKAP' => 'Administrator',
                'CREATED_AT' => now()
            ],
            [
                'ID_USER' => 2,
                'USERNAME' => 'kasir',
                'PASSWORD' => 'kasir123',
                'ROLE' => 'KASIR',
                'NAMA_LENGKAP' => 'Petugas Kasir',
                'CREATED_AT' => now()
            ]
        ]);

        // 2. Seed KATEGORI
        DB::table('KATEGORI')->insert([
            ['ID_KATEGORI' => 1, 'NAMA_KATEGORI' => 'Pakan Ayam'],
            ['ID_KATEGORI' => 2, 'NAMA_KATEGORI' => 'Pakan Sapi'],
            ['ID_KATEGORI' => 3, 'NAMA_KATEGORI' => 'Pakan Ikan'],
            ['ID_KATEGORI' => 4, 'NAMA_KATEGORI' => 'Vitamin & Obat'],
            ['ID_KATEGORI' => 5, 'NAMA_KATEGORI' => 'Peralatan Kandang'],
            ['ID_KATEGORI' => 6, 'NAMA_KATEGORI' => 'Pakan Kelinci'],
            ['ID_KATEGORI' => 7, 'NAMA_KATEGORI' => 'Pakan Burung'],
            ['ID_KATEGORI' => 8, 'NAMA_KATEGORI' => 'Pakan Kuda'],
            ['ID_KATEGORI' => 9, 'NAMA_KATEGORI' => 'Aksesoris Kandang'],
            ['ID_KATEGORI' => 10, 'NAMA_KATEGORI' => 'Suplemen Organik']
        ]);

        // 3. Seed PAKAN
        DB::table('PAKAN')->insert([
            ['ID_PAKAN' => 101, 'ID_KATEGORI' => 1, 'NAMA_PAKAN' => 'Pur Ayam BR-1', 'STOK' => 50, 'HARGA' => 150000],
            ['ID_PAKAN' => 102, 'ID_KATEGORI' => 1, 'NAMA_PAKAN' => 'Dedak Padi Super', 'STOK' => 100, 'HARGA' => 5000],
            ['ID_PAKAN' => 103, 'ID_KATEGORI' => 1, 'NAMA_PAKAN' => 'Jagung Giling Halus', 'STOK' => 100, 'HARGA' => 8000],
            ['ID_PAKAN' => 104, 'ID_KATEGORI' => 2, 'NAMA_PAKAN' => 'Konsentrat Sapi S-12', 'STOK' => 100, 'HARGA' => 210000],
            ['ID_PAKAN' => 105, 'ID_KATEGORI' => 3, 'NAMA_PAKAN' => 'Pelet Ikan Apung', 'STOK' => 100, 'HARGA' => 120000],
            ['ID_PAKAN' => 106, 'ID_KATEGORI' => 4, 'NAMA_PAKAN' => 'Vitamin Ternak Booster', 'STOK' => 100, 'HARGA' => 45000],
            ['ID_PAKAN' => 107, 'ID_KATEGORI' => 5, 'NAMA_PAKAN' => 'Tempat Minum Otomatis', 'STOK' => 100, 'HARGA' => 25000],
            ['ID_PAKAN' => 108, 'ID_KATEGORI' => 6, 'NAMA_PAKAN' => 'Pelet Kelinci Pedaging', 'STOK' => 100, 'HARGA' => 35000],
            ['ID_PAKAN' => 109, 'ID_KATEGORI' => 7, 'NAMA_PAKAN' => 'Pakan Kenari Super', 'STOK' => 100, 'HARGA' => 15000],
            ['ID_PAKAN' => 110, 'ID_KATEGORI' => 8, 'NAMA_PAKAN' => 'Pakan Kuda Atlet', 'STOK' => 100, 'HARGA' => 300000]
        ]);

        // 4. Seed PELANGGAN
        DB::table('PELANGGAN')->insert([
            ['ID_PELANGGAN' => 501, 'NAMA_PELANGGAN' => 'Budi Hartono', 'TELEPON' => '08120000001'],
            ['ID_PELANGGAN' => 502, 'NAMA_PELANGGAN' => 'Siti Aminah', 'TELEPON' => '08130000002'],
            ['ID_PELANGGAN' => 503, 'NAMA_PELANGGAN' => 'Haji Udin', 'TELEPON' => '08570000003'],
            ['ID_PELANGGAN' => 504, 'NAMA_PELANGGAN' => 'Toko Berkah', 'TELEPON' => '08210000004'],
            ['ID_PELANGGAN' => 505, 'NAMA_PELANGGAN' => 'Andi Wijaya', 'TELEPON' => '08990000005'],
            ['ID_PELANGGAN' => 506, 'NAMA_PELANGGAN' => 'Peternakan Jaya', 'TELEPON' => '08110000006'],
            ['ID_PELANGGAN' => 507, 'NAMA_PELANGGAN' => 'Ibu Ratna', 'TELEPON' => '08120000007'],
            ['ID_PELANGGAN' => 508, 'NAMA_PELANGGAN' => 'Bapak Slamet', 'TELEPON' => '08130000008'],
            ['ID_PELANGGAN' => 509, 'NAMA_PELANGGAN' => 'Kelompok Tani A', 'TELEPON' => '08560000009'],
            ['ID_PELANGGAN' => 510, 'NAMA_PELANGGAN' => 'Toko Pakan Indramayu', 'TELEPON' => '08770000010']
        ]);
    }
}
