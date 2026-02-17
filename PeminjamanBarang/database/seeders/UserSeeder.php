<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat beberapa user contoh
        $users = [
            [
                'nama_lengkap' => 'Galang',
                'email' => 'galang@example.com',
                'password' => Hash::make('password'),
                'no_telepon' => '081234567890',
                'alamat' => 'Jl. Contoh No. 1',
                'role' => 'user',
                'status_peminjaman' => 'sudah_kembali'
            ],
            [
                'nama_lengkap' => 'Dina',
                'email' => 'dina@example.com',
                'password' => Hash::make('password'),
                'no_telepon' => '081234567891',
                'alamat' => 'Jl. Contoh No. 2',
                'role' => 'admin',
                'status_peminjaman' => 'sudah_kembali'
            ],
            [
                'nama_lengkap' => 'Budi',
                'email' => 'budi@example.com',
                'password' => Hash::make('password'),
                'no_telepon' => '081234567892',
                'alamat' => 'Jl. Contoh No. 3',
                'role' => 'user',
                'status_peminjaman' => 'sudah_kembali'
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        $this->command->info('User berhasil ditambahkan!');
    }
}