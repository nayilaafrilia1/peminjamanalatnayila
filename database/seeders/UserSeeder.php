<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([

            [
                'nama'          => 'Administrator',
                'username'      => 'admin',
                'password'      => Hash::make('admin123'),
                'role'          => 'admin',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

            [
                'nama'          => 'Petugas Sekolah',
                'username'      => 'petugas',
                'password'      => Hash::make('petugas123'),
                'role'          => 'petugas',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

            [
                'nama'          => 'nayila afrilia',
                'username'      => 'nayila',
                'password'      => Hash::make('nayila123'),
                'role'          => 'peminjam',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

            [
                'nama'          => 'budi utomo ',
                'username'      => 'budi',
                'password'      => Hash::make('budi123'),
                'role'          => 'peminjam',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

        ]);
    }
}