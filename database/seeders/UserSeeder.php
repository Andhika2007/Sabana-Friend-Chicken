<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan role Owner tersedia
        $ownerRole = Role::firstOrCreate([
            'role_name' => 'owner',
        ]);

        // Pastikan role Staff tersedia
        $staffRole = Role::firstOrCreate([
            'role_name' => 'staff',
        ]);

        // Akun Owner
        User::updateOrCreate(
            [
                'email' => 'owner@sabana.test',
            ],
            [
                'name' => 'Owner Sabana',
                'role_id' => $ownerRole->id,
                'password' => Hash::make('Owner@12345'),
            ]
        );

        // Akun Staff
        User::updateOrCreate(
            [
                'email' => 'staff@sabana.test',
            ],
            [
                'name' => 'Staff Sabana',
                'role_id' => $staffRole->id,
                'password' => Hash::make('Staff@12345'),
            ]
        );
    }
}
