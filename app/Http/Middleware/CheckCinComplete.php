<?php
// app/Http/Middleware/CheckCinComplete.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckCinComplete
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (
            $user &&
            $user->google_id &&                          // connecté via Google
            (empty($user->cin_recto) || empty($user->cin_verso)) && // CIN manquante
            !$request->routeIs('cin.complete') &&        // pas déjà sur la page CIN
            !$request->routeIs('cin.store') &&           // pas en train de soumettre
            !$request->routeIs('logout')                 // pas en train de se déconnecter
        ) {
            return redirect()->route('cin.complete');
        }

        return $next($request);
    }
}