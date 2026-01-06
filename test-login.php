<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Vérifier si l'admin existe
$admin = User::where('email', 'admin@chapservice.com')->first();

if ($admin) {
    echo "Admin trouvé:\n";
    echo "Email: " . $admin->email . "\n";
    echo "Nom: " . $admin->nom . "\n";
    echo "Rôle: " . $admin->role . "\n";
    echo "Statut: " . $admin->statut . "\n";
    
    // Tester le mot de passe
    if (Hash::check('password123', $admin->password)) {
        echo "\nMot de passe correct!\n";
    } else {
        echo "\nMot de passe incorrect!\n";
        echo "Hash actuel: " . $admin->password . "\n";
    }
} else {
    echo "Aucun admin trouvé avec cet email.\n";
    
    // Créer un nouvel admin
    echo "Création d'un nouvel admin...\n";
    $newAdmin = User::create([
        'nom' => 'Administrateur',
        'email' => 'admin@chapservice.com',
        'password' => Hash::make('password123'),
        'numero' => '+225 0707070707',
        'adresse' => 'Abidjan, Côte d\'Ivoire',
        'role' => 'admin',
        'statut' => 'actif',
    ]);
    
    echo "Nouvel admin créé avec succès!\n";
    echo "Email: admin@chapservice.com\n";
    echo "Mot de passe: password123\n";
}