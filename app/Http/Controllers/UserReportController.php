<?php
// app/Http/Controllers/UserReportController.php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserReportController extends Controller
{
    private const MAX_REPORTS = 3;

    public function store(Request $request, User $user)
    {
        // Ne pas se signaler soi-même
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas vous signaler vous-même.');
        }

        // Déjà signalé par cet utilisateur
        if ($user->isReportedBy(Auth::id())) {
            return back()->with('error', 'Vous avez déjà signalé ce compte.');
        }

        $request->validate([
            'reason'      => ['required', 'in:fake_profile,inappropriate_content,spam,harassment,fraud,other'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        // Créer via la relation polymorphique
        $user->reportsReceived()->create([
            'reporter_id' => Auth::id(),
            'reason'      => $request->reason,
            'description' => $request->description,
            'status'      => 'pending',
        ]);

        // Seuil atteint → suppression automatique
        if ($user->reportsCount() >= self::MAX_REPORTS) {
            $user->delete();
            return redirect('/')->with('info', 'Ce compte a été supprimé suite à de multiples signalements.');
        }

        return back()->with('success', 'Signalement envoyé. Merci pour votre vigilance.');
    }
}