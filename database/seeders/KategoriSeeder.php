<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kategori::insert([

            [
                'nama_kategori' => 'Elektronik',
                'deskripsi'     => 'Kategori alat elektronik sekolah',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

            [
                'nama_kategori' => 'Olahraga',
                'deskripsi'     => 'Kategori alat olahraga sekolah',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

            [
                'nama_kategori' => 'Laboratorium',
                'deskripsi'     => 'Kategori alat laboratorium sekolah',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

            [
                'nama_kategori' => 'Multimedia',
                'deskripsi'     => 'Kategori alat multimedia sekolah',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

        ]);
    }
}