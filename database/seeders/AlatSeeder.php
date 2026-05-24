<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Alat;

class AlatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Alat::insert([

            [
                'kategori_id'   => 1,
                'nama_alat'     => 'Laptop Asus',
                'stok'          => 10,
                'kondisi'       => 'baik',
                'foto'          => 'default.png',
                'status'        => 'tersedia',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

            [
                'kategori_id'   => 1,
                'nama_alat'     => 'Proyektor Epson',
                'stok'          => 5,
                'kondisi'       => 'baik',
                'foto'          => 'default.png',
                'status'        => 'dipinjam',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

            [
                'kategori_id'   => 2,
                'nama_alat'     => 'Bola Basket',
                'stok'          => 15,
                'kondisi'       => 'baik',
                'foto'          => 'default.png',
                'status'        => 'tersedia',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

            [
                'kategori_id'   => 2,
                'nama_alat'     => 'Raket Badminton',
                'stok'          => 8,
                'kondisi'       => 'rusak ringan',
                'foto'          => 'default.png',
                'status'        => 'maintenance',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

            [
                'kategori_id'   => 3,
                'nama_alat'     => 'Mikroskop',
                'stok'          => 7,
                'kondisi'       => 'rusak berat',
                'foto'          => 'default.png',
                'status'        => 'maintenance',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

        ]);
    }
}