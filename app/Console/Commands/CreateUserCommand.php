<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateUserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create {name} {email} {password} {role=utilisateur}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer un nouvel utilisateur avec un rôle spécifique';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $name = $this->argument('name');
        $email = $this->argument('email');
        $password = $this->argument('password');
        $role = $this->argument('role');

        // Vérifier si l'email existe déjà
        if (User::where('email', $email)->exists()) {
            $this->error("Un utilisateur avec l'email {$email} existe déjà !");
            return 1;
        }

        // Vérifier si le rôle est valide
        $validRoles = ['utilisateur', 'bureau', 'logistique', 'direction'];
        if (!in_array($role, $validRoles)) {
            $this->error("Rôle invalide ! Rôles disponibles : " . implode(', ', $validRoles));
            return 1;
        }

        try {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => $role,
            ]);

            $this->info("✅ Utilisateur créé avec succès !");
            $this->table(
                ['Nom', 'Email', 'Rôle', 'ID'],
                [[$user->name, $user->email, $user->role, $user->id]]
            );

            return 0;
        } catch (\Exception $e) {
            $this->error("❌ Erreur lors de la création : " . $e->getMessage());
            return 1;
        }
    }
} 