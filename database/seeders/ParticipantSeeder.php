<?php

namespace Database\Seeders;

use App\Models\Participant;
use Illuminate\Database\Seeder;

class ParticipantSeeder extends Seeder
{
    public function run(): void
    {
        $participants = [
            ['name' => 'Alya Rahma', 'email' => 'alya.rahma@example.test', 'phone' => '081234560001', 'photo' => null],
            ['name' => 'Bima Pratama', 'email' => 'bima.pratama@example.test', 'phone' => '081234560002', 'photo' => null],
            ['name' => 'Citra Nabila', 'email' => 'citra.nabila@example.test', 'phone' => '081345670003', 'photo' => null],
            ['name' => 'Dimas Saputra', 'email' => 'dimas.saputra@example.test', 'phone' => '081567890004', 'photo' => null],
            ['name' => 'Eka Putri Lestari', 'email' => 'eka.putri@example.test', 'phone' => '082112340005', 'photo' => null],
            ['name' => 'Fajar Nugroho', 'email' => 'fajar.nugroho@example.test', 'phone' => '082223450006', 'photo' => null],
            ['name' => 'Gita Permata', 'email' => 'gita.permata@example.test', 'phone' => '085234560007', 'photo' => null],
            ['name' => 'Hendra Wijaya', 'email' => 'hendra.wijaya@example.test', 'phone' => '085345670008', 'photo' => null],
            ['name' => 'Intan Kusuma', 'email' => 'intan.kusuma@example.test', 'phone' => '085678900009', 'photo' => null],
            ['name' => 'Joko Santoso', 'email' => 'joko.santoso@example.test', 'phone' => '085789010010', 'photo' => null],
            ['name' => 'Kartika Sari', 'email' => 'kartika.sari@example.test', 'phone' => '087712340011', 'photo' => null],
            ['name' => 'Lukman Hakim', 'email' => 'lukman.hakim@example.test', 'phone' => '087823450012', 'photo' => null],
            ['name' => 'Maya Anggraini', 'email' => 'maya.anggraini@example.test', 'phone' => '081834560013', 'photo' => null],
            ['name' => 'Nanda Kurniawan', 'email' => 'nanda.kurniawan@example.test', 'phone' => '081945670014', 'photo' => null],
            ['name' => 'Olivia Maharani', 'email' => 'olivia.maharani@example.test', 'phone' => '089656780015', 'photo' => null],
        ];

        foreach ($participants as $p) {
            Participant::updateOrCreate(
                ['email' => $p['email']],
                $p
            );
        }
    }
}
