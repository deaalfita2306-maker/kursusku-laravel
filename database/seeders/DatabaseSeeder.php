<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'nama_lengkap' => 'Administrator KursusKu',
            'email' => 'admin@kursusku.test',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'jabatan' => 'Administrator Sistem',
            'instansi' => 'KursusKu',
            'role' => 'admin',
            'status' => 'Aktif',
        ]);
    }
}