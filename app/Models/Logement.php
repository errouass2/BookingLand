<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// app/Models/Logement.php
class Logement extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'titre',
        'description', 'adresse', 'ville',
        'prix', 'disponible',
        'capacite_personnes','user_phone'
    ];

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

    // Les photos du logement
    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    // Les avis des étudiants
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // La première photo (pour la card)
    public function firstPhoto()
    {
        return $this->hasOne(Photo::class);
    }
}
