<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class RolesAndAdminSeeder extends Seeder
{
    public function run()
    {
        // 1️⃣ Création des rôles
        $roles = ['Admin', 'Student', 'Professor', 'Parent', 'Gestionnaire'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // 2️⃣ Création d'un utilisateur Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'], // Vérifie si l'utilisateur existe déjà
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123') // Tu peux changer le mot de passe
            ]
        );

        // 3️⃣ Attribution du rôle Admin
        $admin->assignRole('Admin');

        $this->command->info('Rôles et utilisateur Admin créés avec succès !');
    }
}
