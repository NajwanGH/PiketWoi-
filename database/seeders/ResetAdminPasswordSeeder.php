<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class ResetAdminPasswordSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_RESET_EMAIL');
        $password = env('ADMIN_RESET_PASSWORD');

        if (!$email || !$password) {
            throw new RuntimeException(
                'ADMIN_RESET_EMAIL dan ADMIN_RESET_PASSWORD wajib diisi.'
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin PiketWoi',
                'password' => Hash::make($password),
            ]
        );
    }
}