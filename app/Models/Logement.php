<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logement extends Model
{
    protected $fillable = [
    'user_id',
    'category_id',
    'ville_id',
    'titre',
    'description',
    'adresse',
    'prix',
    'latitude',
    'longitude',
    'distance_universite',
    'genre_autorise',
    'chambre_privee',
    'capacite_personnes',
    'disponible',
    'user_phone',
    'water_electricity_included',
    'wifi',          
    'cuisine',  
    'status', 'is_featured', 'rejection_reason'      
];

protected $casts = [
    'chambre_privee' => 'boolean',
    'disponible' => 'boolean',
    'water_electricity_included' => 'boolean',
    'wifi' => 'boolean',       // ← Ajoutez
    'cuisine' => 'boolean',    // ← Ajoutez
     'is_featured'    => 'boolean',
];
 public function reports(){ return $this->morphMany(Report::class, 'reportable'); }

 public function messages()
    {
        return $this->hasMany(Message::class);
    }
    // Le propriétaire du logement
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // La catégorie (chambre / studio / appart)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // La ville
    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }

    // Les photos du logement
    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    // La première photo (pour la card)
    public function firstPhoto()
    {
        return $this->hasOne(Photo::class);
    }

    // Les avis des étudiants
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

   
}