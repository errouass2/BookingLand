<?php
// app/Http/Controllers/PhotoController.php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    // Supprimer une photo (owner)
    public function destroy(Photo $photo)
    {
        abort_if(auth()->id() !== $photo->logement->user_id, 403);

        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return back()->with('success', 'Photo supprimée !');
    }
}