<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ville extends Model
{
    protected $fillable = ['nom', 'code_postal', 'region'];

    // Une ville a plusieurs logements
    public function logements()
    {
        return $this->hasMany(Logement::class);
    }
}