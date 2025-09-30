<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateTestUsersCommand extends Command
{
    protected $signature = 'users:create-test {--role=all}';
    protected $description = 'Créer des utilisateurs de test avec différents rôles';

    public function handle()
    {
        $role = $this->option('role');
        
        $users = [
            'direction' => [
                'name' => 'Admin Direction',
                'email' => 'direction@test.com',
                'password' => 'password123',
                'role' => 'direction'
            ],
            'logistique' => [
                'name' => 'Manager Logistique',
                'email' => 'logistique@test.com',
                'password' => 'password123',
                'role' => 'logistique'
            ],
            'bureau' => [
                'name' => 'Employé Bureau',
                'email' => 'bureau@test.com',
                'password' => 'password123',
                'role' => 'bureau'
            ],
            'utilisateur' => [
                'name' => 'Utilisateur Test',
                'email' => 'utilisateur@test.com',
                'password' => 'password123',
                'role' => 'utilisateur'
            ]
        ];

        if ($role === 'all') {
            foreach ($users as $userData) {
                $this->createUser($userData);
            }
        } elseif (isset($users[$role])) {
            $this->createUser($users[$role]);
        } else {
            $this->error("Rôle invalide. Rôles disponibles : direction, logistique, bureau, utilisateur, all");
            return 1;
        }

        $this->info("✅ Utilisateurs créés avec succès !");
        $this->info("📧 Emails : direction@test.com, logistique@test.com, bureau@test.com, utilisateur@test.com");
        $this->info("🔑 Mot de passe pour tous : password123");
        
        return 0;
    }

    private function createUser($userData)
    {
        if (User::where('email', $userData['email'])->exists()) {
            $this->warn("⚠️ Utilisateur {$userData['email']} existe déjà");
            return;
        }

        User::create([
            'name' => $userData['name'],
            'email' => $userData['email'],
            'password' => Hash::make($userData['password']),
            'role' => $userData['role'],
        ]);

        $this->info("✅ Utilisateur créé : {$userData['name']} ({$userData['role']})");
    }
} 