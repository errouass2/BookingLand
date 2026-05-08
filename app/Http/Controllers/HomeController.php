<?php

namespace App\Http\Controllers;
use App\Models\Logement;
use Illuminate\View\View;

class HomeController extends Controller
{
    
   public function index(): View
{
    $logements = Logement::with(['photos', 'category'])
                    ->where('disponible', true)
                    ->latest()
                    ->take(6)
                    ->get();

    $categories = \App\Models\Category::all();

    return view('home', compact('logements', 'categories'));
}
}