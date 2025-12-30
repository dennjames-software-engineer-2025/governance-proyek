<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'          => 'Admin SuperApp',
            'email'         => 'admin@admin.com',
            'password'      => Hash::make('admingov'),
            'nik'           => '1234567890123456',
            'no_kk'         => '1234567890123456',
            'nomor_telepon' => '123456789012',
            'role'          => 'admin', // pastikan kamu punya kolom 'role'
        ]);

        // User Biasa
        User::create([
            'name'          => 'Dennis',
            'email'         => 'dennis@user.com',
            'password'      => Hash::make('dennisuser'),
            'nik'           => '6543210987654321',
            'no_kk'         => '6543210987654321',
            'nomor_telepon' => '123456789012',
            'role'          => 'user',
        ]);
    }
}
