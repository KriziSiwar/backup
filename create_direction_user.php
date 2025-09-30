<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illware\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Créer l'utilisateur admin
try {
    $user = User::firstOrNew(['email' => 'direction@example.com']);
    $user->name = 'Admin Direction';
    $user->password = Hash::make('Direction123!');
    $user->role = 'direction';
    $user->is_active = true;
    $user->save();
    
    echo "Utilisateur créé avec succès !\n";
    echo "Email: direction@example.com\n";
    echo "Mot de passe: Direction123!\n";
} catch (\Exception $e) {
    echo "Erreur lors de la création de l'utilisateur: " . $e->getMessage() . "\n";
}
