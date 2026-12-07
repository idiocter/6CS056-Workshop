<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('WORKSHOP_ADMIN_PASSWORD');
        if (! is_string($password) || strlen($password) < 8 || strlen($password) > 72) {
            throw new RuntimeException('Set WORKSHOP_ADMIN_PASSWORD to a password between 8 and 72 bytes before seeding.');
        }

        $admin = User::firstOrNew(['email' => 'admin@example.com']);
        $admin->forceFill([
            'name' => 'Admin',
            'password' => $password,
            'role' => 'admin',
        ])->save();
    }
}
