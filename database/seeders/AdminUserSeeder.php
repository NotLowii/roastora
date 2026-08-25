<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ROASTORA_ADMIN_EMAIL', 'lowicabardo@gmail.com');
        $password = env('ROASTORA_ADMIN_PASSWORD', 'adminpassword123');

        if (app()->environment('production') && ! env('ROASTORA_ADMIN_PASSWORD')) {
            throw new RuntimeException('Set ROASTORA_ADMIN_PASSWORD before seeding an admin account in production.');
        }

        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => env('ROASTORA_ADMIN_NAME', 'Roastora Admin'),
                'username' => env('ROASTORA_ADMIN_USERNAME', 'roastora_admin'),
                'password' => Hash::make($password),
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ],
        );

        // Existing accounts retain their password but gain the required access.
        $admin->update([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->command?->info("Admin account is ready: {$email}");
    }
}
