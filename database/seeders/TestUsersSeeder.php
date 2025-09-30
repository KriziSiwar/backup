<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Utilisateur Admin
        if (!User::where('email', 'admin@mercedes-benz.ch')->exists()) {
            User::create([
                'name' => 'Admin Mercedes',
                'email' => 'admin@mercedes-benz.ch',
                'username' => 'admin_mb',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'department' => 'Administration',
                'phone' => '+41 22 000 0001',
            ]);
        }

        // Utilisateur Direction
        if (!User::where('email', 'direction@test.com')->exists()) {
            User::create([
                'name' => 'Direction Test',
                'email' => 'direction@test.com',
                'username' => 'direction_test',
                'password' => Hash::make('password123'),
                'role' => 'direction',
                'is_active' => true,
                'department' => 'Direction',
                'phone' => '+41 22 000 0002',
            ]);
        }

        // Utilisateur Logistique
        if (!User::where('email', 'logistique@test.com')->exists()) {
            User::create([
                'name' => 'Logistique Test',
                'email' => 'logistique@test.com',
                'username' => 'logistique_test',
                'password' => Hash::make('password123'),
                'role' => 'logistique',
                'is_active' => true,
                'department' => 'Logistique',
                'phone' => '0123456791',
            ]);
        }

        // Utilisateur Bureau
        if (!User::where('email', 'bureau@test.com')->exists()) {
            User::create([
                'name' => 'Bureau Test',
                'email' => 'bureau@test.com',
                'username' => 'bureau_test',
                'password' => Hash::make('password'),
                'role' => 'bureau',
                'is_active' => true,
                'department' => 'Bureau',
                'phone' => '0123456792',
            ]);
        }

        $this->command->info('Test users created successfully!');
        $this->command->info('Admin: admin@mercedes-benz.ch / password');
        $this->command->info('Direction: direction@test.com / password123');
        $this->command->info('Logistique: logistique@test.com / password123');
        $this->command->info('Bureau: bureau@test.com / password123');
    }
} 