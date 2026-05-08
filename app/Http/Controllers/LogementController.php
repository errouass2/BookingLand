<?php

namespace App\Http\Controllers;

use App\Models\Logement;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LogementController extends Controller
{
    // Liste tous les logements + filtres recherche
  public function index(Request $request)
{
    $query = Logement::with(['photos', 'category', 'reviews'])
        ->when($request->search, fn($q) => $q->where('titre', 'like', "%{$request->search}%")
            ->orWhere('ville', 'like', "%{$request->search}%"))
        ->when($request->category, fn($q) => $q->where('category_id', $request->category))
        ->when($request->prix_max, fn($q) => $q->where('prix', '<=', $request->prix_max))
        ->when($request->disponible, fn($q) => $q->where('disponible', true))
        ->latest();

    return view('logements.index', [
        'logements'  => $query->paginate(12),
        'categories' => Category::all(),
    ]);
}

    // Détail d'un logement
    public function show(Logement $logement)
    {
        $logement->load(['photos', 'category', 'owner', 'reviews.student']);
        
        return view('logements.show', compact('logement'));
    }

    // Formulaire créer (owner)
    public function create()
    {
        $categories = Category::all();
        return view('logements.create', compact('categories'));
    }

    // Sauvegarder logement + photos
    public function store(Request $request)
    {
        $request->validate([
            'titre'       => 'required|max:255',
            'description' => 'required',
            'adresse'     => 'required',
            'ville'       => 'required',
            'prix'        => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'photos'      => 'required',
            'photos.*'    => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $logement = Logement::create([
            'user_id'     => auth()->id(),
            'category_id' => $request->category_id,
            'titre'       => $request->titre,
            'description' => $request->description,
            'adresse'     => $request->adresse,
            'ville'       => $request->ville,
            'prix'        => $request->prix,
            'disponible'  => true,
        ]);

        foreach ($request->file('photos') as $file) {
            $path = $file->store('logements', 'public');
            $logement->photos()->create(['path' => $path]);
        }

        return redirect()->route('logements.show', $logement)
                         ->with('success', 'Logement ajouté avec succès !');
    }

    // Formulaire modifier
    public function edit(Logement $logement)
    {
        abort_if(auth()->id() !== $logement->user_id, 403);
        $categories = Category::all();
        return view('logements.edit', compact('logement', 'categories'));
    }

    // Sauvegarder modification
    public function update(Request $request, Logement $logement)
    {
        abort_if(auth()->id() !== $logement->user_id, 403);

        // Validez les données
        $validated = $request->validate([
            'titre'                => 'required|string|max:255',
            'description'          => 'required|string',
            'adresse'              => 'required|string|max:255',
            'ville'                => 'required|string|max:255',
            'prix'                 => 'required|numeric|min:0',
            'capacite_personnes'   => 'required|integer|min:1|max:10',
            'category_id'          => 'required|exists:categories,id',
            'disponible'           => 'required|in:0,1',
            'photos.*'             => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Convertissez disponible en booléen
        $validated['disponible'] = (bool)(int)$request->input('disponible');

        // Mettez à jour le logement
        $logement->update($validated);

        // Gérez les photos
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('logements', 'public');
                $logement->photos()->create(['path' => $path]);
            }
        }

        return redirect()->route('logements.show', $logement)
                        ->with('success', 'Logement modifié avec succès !');
    }

    // Supprimer logement
    public function destroy(Logement $logement)
    {
        abort_if(auth()->id() !== $logement->user_id, 403);

        // Supprimer les photos du storage
        foreach ($logement->photos as $photo) {
            Storage::disk('public')->delete($photo->path);
        }

        $logement->delete();

        return redirect()->route('dashboard')
                         ->with('success', 'Logement supprimé !');
    }
}