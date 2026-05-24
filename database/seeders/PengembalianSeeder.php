<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Pengembalian;

class PengembalianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pengembalian::insert([

            [
                'peminjaman_id'         => 1,
                'tanggal_pengembalian'  => now(),
                'keterlambatan'         => 0,
                'denda'                 => 0,
                'kondisi_kembali'       => 'baik',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],

            [
                'peminjaman_id'         => 3,
                'tanggal_pengembalian'  => now(),
                'keterlambatan'         => 2,
                'denda'                 => 10000,
                'kondisi_kembali'       => 'baik',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],

        ]);
    }
}