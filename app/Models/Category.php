<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Category.php
class Category extends Model
{
    protected $fillable = ['nom'];

    // Tous les logements de cette catégorie
    public function logements()
    {
        return $this->hasMany(Logement::class);
    }
}