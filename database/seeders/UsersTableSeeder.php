<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Création de l'utilisateur Logistique
        User::create([
            'name' => 'Logistique User',
            'email' => 'logistique@example.com',
            'password' => Hash::make('logistique123'),
            'role' => 'logistique',
            'is_active' => 1,
        ]);

        // Création de l'utilisateur Bureau
        User::create([
            'name' => 'Bureau User',
            'email' => 'bureau@example.com',
            'password' => Hash::make('bureau123'),
            'role' => 'bureau',
            'is_active' => 1,
        ]);

        // Création de l'utilisateur Direction
        User::create([
            'name' => 'Direction User',
            'email' => 'direction@example.com',
            'password' => Hash::make('direction123'),
            'role' => 'direction',
            'is_active' => 1,
        ]);

        $this->command->info('3 utilisateurs ont été créés avec succès !');
    }
}
