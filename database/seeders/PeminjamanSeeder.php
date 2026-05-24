<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Peminjaman;

class PeminjamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Peminjaman::insert([

            [
                'user_id'           => 1,
                'alat_id'           => 1,
                'tanggal_pinjam'    => now(),
                'tanggal_kembali'   => now()->addDays(3),
                'jumlah'            => 1,
                'status'            => 'dipinjam',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],

            [
                'user_id'           => 2,
                'alat_id'           => 2,
                'tanggal_pinjam'    => now(),
                'tanggal_kembali'   => now()->addDays(5),
                'jumlah'            => 1,
                'status'            => 'pending',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],

            [
                'user_id'           => 3,
                'alat_id'           => 3,
                'tanggal_pinjam'    => now(),
                'tanggal_kembali'   => now()->addDays(2),
                'jumlah'            => 2,
                'status'            => 'selesai',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],

            [
                'user_id'           => 2,
                'alat_id'           => 4,
                'tanggal_pinjam'    => now(),
                'tanggal_kembali'   => now()->addDays(1),
                'jumlah'            => 1,
                'status'            => 'ditolak',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],

        ]);
    }
}