<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OperatorSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('OPERATOR_SEED_PASSWORD', 'KursusKu#Operator2026!');

        $user = User::firstOrNew(['email' => 'operator@kursusku.test']);
        if (!$user->exists) {
            $user->forceFill([
                'name' => 'Operator KursusKu',
                'username' => 'operator',
                'password' => Hash::make($password),
                'role' => 'operator',
                'is_active' => true,
                'email_verified_at' => now(),
            ])->save();
        }
    }
}
