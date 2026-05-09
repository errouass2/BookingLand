<?php

namespace App\Http\Controllers;

use App\Models\Logement;
use App\Models\Category;
use App\Models\Ville;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LogementController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        $villes = Ville::all();

        return view('logements.create', compact('categories', 'villes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre'                      => 'required|string|max:255',
            'description'                => 'required|string|min:10',
            'adresse'                    => 'required|string|max:255',
            'ville_id'                   => 'required|exists:villes,id',
            'category_id'                => 'required|exists:categories,id',
            'prix'                       => 'required|numeric|min:0',
            'capacite_personnes'         => 'required|integer|min:1',
            'distance_universite'        => 'nullable|numeric|min:0',
            'genre_autorise'             => 'required|in:filles,garcons,mixte',
            'chambre_privee'             => 'boolean',
            'water_electricity_included' => 'boolean',
            'wifi'                       => 'boolean',
            'cuisine'                    => 'boolean',
            'disponible'                 => 'boolean',
            'user_phone'                 => 'nullable|string|max:20',
            'latitude'                   => 'nullable|numeric',
            'longitude'                  => 'nullable|numeric',
            'photos.*'                   => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['user_id'] = auth()->id();

        $logement = Logement::create($validated);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('logements', 'public');
                Photo::create([
                    'logement_id' => $logement->id,
                    'path'        => $path,
                ]);
            }
        }

        return redirect()->route('logements.show', $logement->id)
            ->with('success', 'Logement créé avec succès !');
    }

    public function show(Logement $logement)
    {
        $logement->load(['photos', 'category', 'reviews', 'ville', 'owner']);
        return view('logements.show', compact('logement'));
    }

    public function edit(Logement $logement)
    {
        if ($logement->user_id !== auth()->id()) {
            abort(403, 'Vous n\'avez pas la permission de modifier ce logement.');
        }

        $categories = Category::all();
        $villes = Ville::all();

        return view('logements.edit', compact('logement', 'categories', 'villes'));
    }

    public function update(Request $request, Logement $logement)
    {
        if ($logement->user_id !== auth()->id()) {
            abort(403, 'Vous n\'avez pas la permission de modifier ce logement.');
        }

        $validated = $request->validate([
            'titre'                      => 'required|string|max:255',
            'description'                => 'required|string|min:10',
            'adresse'                    => 'required|string|max:255',
            'ville_id'                   => 'required|exists:villes,id',
            'category_id'                => 'required|exists:categories,id',
            'prix'                       => 'required|numeric|min:0',
            'capacite_personnes'         => 'required|integer|min:1',
            'distance_universite'        => 'nullable|numeric|min:0',
            'genre_autorise'             => 'required|in:filles,garcons,mixte',
            'chambre_privee'             => 'boolean',
            'water_electricity_included' => 'boolean',
            'wifi'                       => 'boolean',
            'cuisine'                    => 'boolean',
            'disponible'                 => 'boolean',
            'user_phone'                 => 'nullable|string|max:20',
            'latitude'                   => 'nullable|numeric',
            'longitude'                  => 'nullable|numeric',
            'photos.*'                   => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'delete_photos.*'            => 'nullable|integer|exists:photos,id',
        ]);

        $logement->update($validated);

        // Supprimer les photos cochées
        if ($request->filled('delete_photos')) {
            foreach ($request->input('delete_photos') as $photoId) {
                $photo = Photo::where('id', $photoId)
                              ->where('logement_id', $logement->id)
                              ->first();
                if ($photo) {
                    Storage::disk('public')->delete($photo->path);
                    $photo->delete();
                }
            }
        }

        // Ajouter les nouvelles photos
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('logements', 'public');
                Photo::create([
                    'logement_id' => $logement->id,
                    'path'        => $path,
                ]);
            }
        }

        return redirect()->route('logements.show', $logement->id)
            ->with('success', 'Logement modifié avec succès !');
    }

    public function destroy(Logement $logement)
    {
        if ($logement->user_id !== auth()->id()) {
            abort(403, 'Vous n\'avez pas la permission de supprimer ce logement.');
        }

        foreach ($logement->photos as $photo) {
            Storage::disk('public')->delete($photo->path);
        }

        $logement->photos()->delete();
        $logement->delete();

        return redirect()->route('logements.index')
            ->with('success', 'Logement supprimé avec succès !');
    }
}