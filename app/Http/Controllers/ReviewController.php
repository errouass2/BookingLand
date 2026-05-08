<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Logement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Enregistrer un nouvel avis
     */
    public function store(Request $request, Logement $logement)
    {
        $request->validate([
            'note'        => 'required|integer|min:1|max:5',
            'commentaire' => 'required|string|min:10|max:1000',
        ]);

        // Vérifier qu'il n'a pas déjà laissé un avis
        $exists = Review::where('logement_id', $logement->id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($exists) {
            return back()->with('error', 'Vous avez déjà laissé un avis pour ce logement.');
        }

        Review::create([
            'logement_id' => $logement->id,
            'user_id'     => Auth::id(),
            'note'        => $request->note,
            'commentaire' => $request->commentaire,
        ]);

        return back()->with('success', 'Votre avis a été publié.');
    }

    /**
     * Formulaire de modification
     */
    public function edit(Review $review)
    {
        abort_unless(Auth::id() === $review->user_id, 403);
        return view('reviews.edit', compact('review'));
    }

    /**
     * Mettre à jour l'avis
     */
    public function update(Request $request, Review $review)
    {
        abort_unless(Auth::id() === $review->user_id, 403);

        $request->validate([
            'note'        => 'required|integer|min:1|max:5',
            'commentaire' => 'required|string|min:10|max:1000',
        ]);

        $review->update([
            'note'        => $request->note,
            'commentaire' => $request->commentaire,
        ]);

        return redirect()
            ->route('logements.show', $review->logement_id)
            ->with('success', 'Votre avis a été modifié.');
    }

    /**
     * Supprimer un avis
     */
    public function destroy(Review $review)
    {
        abort_unless(Auth::id() === $review->user_id, 403);
        $logementId = $review->logement_id;
        $review->delete();

        return redirect()
            ->route('logements.show', $logementId)
            ->with('success', 'Votre avis a été supprimé.');
    }
}