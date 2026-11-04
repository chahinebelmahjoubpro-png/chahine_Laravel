<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * php artisan db:seed  (ou  php artisan migrate:fresh --seed)
     * L'ordre compte : les livres ont besoin des catégories.
     */
    public function run(): void
    {
        $this->call([
            CategorieSeeder::class,
            LivreSeeder::class,
        ]);
        foreach (['admin', 'bibliothecaire', 'adherent'] as $role) {
            User::updateOrCreate(
                ['email' => $role.'@bibliotech.test'],
                ['name' => ucfirst($role), 'password' => Hash::make('motdepasse-solide'), 'role' => $role],
            );
        }
    }
}
