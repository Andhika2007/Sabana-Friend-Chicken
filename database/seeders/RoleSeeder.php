<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat role
        $ownerRole = Role::firstOrCreate([
            'role_name' => 'owner'
        ]);

        Role::firstOrCreate([
            'role_name' => 'staff'
        ]);

        // Membuat akun Owner pertama
        User::firstOrCreate(
            ['email' => 'owner@sabana.com'],
            [
                'role_id' => $ownerRole->id,
                'name' => 'Owner Sabana',
                'password' => 'password123',
            ]
        );
    }
}
