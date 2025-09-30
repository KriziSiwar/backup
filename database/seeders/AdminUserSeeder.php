<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Créer l'utilisateur admin
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@mercedes-benz.ch',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'phone' => '+41 27 123 45 67',
            'department' => 'Direction',
        ]);

        // Utilisateur Logistique
        User::create([
            'name' => 'Jean Dupont',
            'email' => 'logistique@mercedes-benz.ch',
            'username' => 'logistique',
            'password' => Hash::make('password'),
            'role' => 'logistique',
            'is_active' => true,
            'phone' => '+41 27 123 45 68',
            'department' => 'Logistique',
        ]);

        // Utilisateur Direction
        User::create([
            'name' => 'Directeur Général',
            'email' => 'direction@mercedes-benz.ch',
            'username' => 'direction',
            'password' => Hash::make('password'),
            'role' => 'direction',
            'is_active' => true,
            'phone' => '+41 27 123 45 69',
            'department' => 'Direction',
        ]);

        // Utilisateur Bureau
        User::create([
            'name' => 'Marie Martin',
            'email' => 'bureau@mercedes-benz.ch',
            'username' => 'bureau',
            'password' => Hash::make('password'),
            'role' => 'bureau',
            'is_active' => true,
            'phone' => '+41 27 123 45 70',
            'department' => 'Bureau',
        ]);
    }
}
