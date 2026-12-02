<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
<<<<<<< HEAD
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
=======
        $this->call([
            AdminSeeder::class,
            OperatorSeeder::class,
        ]);

        $user = User::firstOrNew(['email' => 'user@kursusku.test']);
        if (!$user->exists) {
            $user->forceFill([
                'name' => 'Peserta KursusKu',
                'username' => 'peserta',
                'password' => Hash::make('KursusKu#User2026!'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
            ])->save();
        }

        $this->call([
            CourseSeeder::class,
            ParticipantSeeder::class,
>>>>>>> 2583089 (uas-pertemuan-15)
        ]);
    }
}