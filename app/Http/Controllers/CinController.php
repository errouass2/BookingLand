<?php
// app/Http/Controllers/CinController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CinController extends Controller
{
    public function show()
    {
        // Si CIN déjà remplie, rediriger vers home
        $user = Auth::user();
        if ($user->cin_recto && $user->cin_verso) {
            return redirect()->intended('/home');
        }

        return view('auth.complete-cin');
    }

   public function store(Request $request)
{
    $request->validate([
        'role'      => ['required', 'in:student,owner'],
        'cin_recto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        'cin_verso' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        'document'  => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
    ]);

    $user = Auth::user();

    $user->update([
        'role'          => $request->role,
        'cin_recto'     => $request->file('cin_recto')->store('cin', 'public'),
        'cin_verso'     => $request->file('cin_verso')->store('cin', 'public'),
        'document_path' => $request->file('document')?->store('documents', 'public'),
    ]);

    return redirect('/');
}
}