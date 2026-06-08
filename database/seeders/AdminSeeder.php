<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@chapservice.com'],
            [
                'nom' => 'Administrateur',
                'password' => Hash::make('password123'),
                'numero' => '+225 0707070707',
                'adresse' => 'Abidjan, Côte d\'Ivoire',
                'role' => 'admin',
                'admin_role' => 'super_admin',
                'statut' => 'actif',
            ]
        );
    }
}
