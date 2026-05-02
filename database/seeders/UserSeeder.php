<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Inspector;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@ittb.gov.co',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Inspector 1
        $inspector1 = User::create([
            'name' => 'Carlos López',
            'email' => 'inspector1@ittb.gov.co',
            'password' => Hash::make('12345678'),
            'role' => 'inspector',
            'is_active' => true,
        ]);

        Inspector::create([
            'user_id' => $inspector1->id,
            'disponible' => true,
        ]);

        // Inspector 2
        $inspector2 = User::create([
            'name' => 'María Rodríguez',
            'email' => 'inspector2@ittb.gov.co',
            'password' => Hash::make('12345678'),
            'role' => 'inspector',
            'is_active' => true,
        ]);

        Inspector::create([
            'user_id' => $inspector2->id,
            'disponible' => true,
        ]);
    }
}