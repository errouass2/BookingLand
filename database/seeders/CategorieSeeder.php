<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorieSeeder extends Seeder
{
    public function run(): void
{
    $categories = [
        ['nom' => 'Chambre en cité universitaire'],
        ['nom' => 'Studio meublé'],
        ['nom' => 'Chambre chez l\'habitant'],
        ['nom' => 'Colocation'],
        ['nom' => 'Appartement partagé'],
        ['nom' => 'Chambre meublée indépendante'],
    ];

    foreach ($categories as $categorie) {
        DB::table('categories')->insertOrIgnore([
            'nom'        => $categorie['nom'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
}