<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ville;

class VilleSeeder extends Seeder
{
    public function run(): void
    {
        $villes = [
            ['nom' => 'Casablanca', 'code_postal' => '20000', 'region' => 'Casablanca-Settat'],
            ['nom' => 'Rabat', 'code_postal' => '10000', 'region' => 'Rabat-Salé-Kénitra'],
            ['nom' => 'Fès', 'code_postal' => '30000', 'region' => 'Fès-Meknès'],
            ['nom' => 'Marrakech', 'code_postal' => '40000', 'region' => 'Marrakech-Safi'],
            ['nom' => 'Agadir', 'code_postal' => '80000', 'region' => 'Souss-Massa'],
            ['nom' => 'Tanger', 'code_postal' => '90000', 'region' => 'Tanger-Tétouan-Al Hoceïma'],
            ['nom' => 'Meknès', 'code_postal' => '50000', 'region' => 'Fès-Meknès'],
            ['nom' => 'Oujda', 'code_postal' => '60000', 'region' => 'Oriental'],
        ];

        foreach ($villes as $ville) {
            Ville::create($ville);
        }
    }
}