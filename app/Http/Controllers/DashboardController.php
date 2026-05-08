<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isOwner()) {
            // Owner → voir ses logements
            $logements = $user->logements()
                ->with(['photos', 'category', 'reviews'])
                ->latest()
                ->get();

            return view('dashboard', compact('logements'));
        }

        // Étudiant → voir ses avis
        $reviews = $user->reviews()
            ->with(['logement.photos'])
            ->latest()
            ->get();

        return view('dashboard', compact('reviews'));
    }
}