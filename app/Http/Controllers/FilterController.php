<?php

namespace App\Http\Controllers;

use App\Models\Logement;
use App\Models\Ville;
use App\Models\Category;
use Illuminate\Http\Request;

class FilterController extends Controller
{
    public function index(Request $request)
    {
        $query = Logement::with(['photos', 'category', 'reviews', 'ville', 'owner'])
            // Filtre Catégorie
            ->when($request->category, fn($q) => $q->where('category_id', $request->category))
            
            // Filtre Ville
            ->when($request->ville, fn($q) => $q->where('ville_id', $request->ville))
            
            // Filtre Prix Min
            ->when($request->prix_min, fn($q) => $q->where('prix', '>=', $request->prix_min))
            
            // Filtre Prix Max
            ->when($request->prix_max, fn($q) => $q->where('prix', '<=', $request->prix_max))
            
            // Filtre Distance Université
            ->when($request->distance, fn($q) => $q->where('distance_universite', '<=', $request->distance))
            
            // Filtre Eau et Lumière inclus
            ->when($request->water_electricity, fn($q) => $q->where('water_electricity_included', true))
            
            // Filtre WiFi
            ->when($request->wifi, fn($q) => $q->whereHas('equipements', function($eq) {
                $eq->where('nom', 'WiFi');
            }))
            
            // Filtre Cuisine
            ->when($request->cuisine, fn($q) => $q->whereHas('equipements', function($eq) {
                $eq->where('nom', 'Cuisine');
            }))
            
            // Filtre Chambre Privée
            ->when($request->chambre_privee, fn($q) => $q->where('chambre_privee', true))
            
            // Filtre Genre (Filles/Garçons/Mixte)
            ->when($request->genre && $request->genre != 'mixte', fn($q) => $q->where('genre_autorise', $request->genre))
            
            // Disponibilité
            ->when($request->disponible, fn($q) => $q->where('disponible', true))
            // Filtre WiFi
->when($request->wifi, fn($q) => $q->where('wifi', true))

// Filtre Cuisine
->when($request->cuisine, fn($q) => $q->where('cuisine', true))
            ->latest();

        $logements = $query->paginate(12);
        $categories = Category::all();
        $villes = Ville::all();

        return view('logements.index', compact('logements', 'categories', 'villes'));
    }


    // Afficher un logement spécifique
    public function show(Logement $logement)
    {
        $logement->load(['photos', 'category', 'reviews', 'ville', 'owner']);
        return view('logements.show', compact('logement'));
    }
}