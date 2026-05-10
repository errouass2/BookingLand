<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Logement;
use App\Models\User;
use App\Models\Category;
use App\Models\Ville;
use Illuminate\Http\Request;

class AdminLogementController extends Controller
{
    public function index(Request $request)
    {
        $logements = Logement::with(['owner', 'ville', 'category'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) =>
                $q->where('titre', 'like', "%{$request->search}%")
                  ->orWhere('adresse', 'like', "%{$request->search}%"))
            ->when($request->featured, fn($q) => $q->where('is_featured', true))
            ->latest()->paginate(15);

        return view('admin.logements.index', compact('logements'));
    }

    public function create()
    {
        $owners     = User::where('role', 'owner')->get();
        $categories = Category::all();
        $villes     = Ville::all();
        return view('admin.logements.create', compact('owners', 'categories', 'villes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'               => 'required|exists:users,id',
            'category_id'           => 'required|exists:categories,id',
            'ville_id'              => 'nullable|exists:villes,id',
            'titre'                 => 'required|string|max:255',
            'description'           => 'required|string',
            'adresse'               => 'required|string',
            'prix'                  => 'required|numeric|min:0',
            'genre_autorise'        => 'required|in:homme,femme,mixte',
            'chambre_privee'        => 'boolean',
            'capacite_personnes'    => 'required|integer|min:1',
            'distance_universite'   => 'nullable|numeric',
            'user_phone'            => 'nullable|string',
            'status'                => 'required|in:pending,approved,rejected',
        ]);

        Logement::create($data);

        return redirect()->route('admin.logements.index')
                         ->with('success', 'Logement créé.');
    }

    public function show(Logement $logement)
    {
        $logement->load('user', 'ville', 'category', 'reviews.user');
        return view('admin.logements.show', compact('logement'));
    }

    public function edit(Logement $logement)
    {
        $owners     = User::where('role', 'owner')->get();
        $categories = Category::all();
        $villes     = Ville::all();
        return view('admin.logements.edit', compact('logement', 'owners', 'categories', 'villes'));
    }

    public function update(Request $request, Logement $logement)
    {
        $data = $request->validate([
            'titre'               => 'required|string|max:255',
            'description'         => 'required|string',
            'adresse'             => 'required|string',
            'prix'                => 'required|numeric|min:0',
            'genre_autorise'      => 'required|in:homme,femme,mixte',
            'chambre_privee'      => 'boolean',
            'capacite_personnes'  => 'required|integer|min:1',
            'distance_universite' => 'nullable|numeric',
            'user_phone'          => 'nullable|string',
            'disponible'          => 'boolean',
        ]);

        $logement->update($data);

        return redirect()->route('admin.logements.index')
                         ->with('success', 'Logement mis à jour.');
    }

    public function destroy(Logement $logement)
    {
        $logement->delete();
        return redirect()->route('admin.logements.index')
                         ->with('success', 'Logement supprimé.');
    }

    public function approve(Logement $logement)
    {
        $logement->update(['status' => 'approved', 'rejection_reason' => null]);
        return back()->with('success', 'Logement approuvé.');
    }

    public function reject(Request $request, Logement $logement)
    {
        $request->validate(['rejection_reason' => 'nullable|string|max:500']);
        $logement->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);
        return back()->with('success', 'Logement rejeté.');
    }

    public function feature(Logement $logement)
    {
        $logement->update(['is_featured' => !$logement->is_featured]);
        return back()->with('success', $logement->is_featured
            ? 'Mis en vedette.' : 'Retiré de la vedette.');
    }
}