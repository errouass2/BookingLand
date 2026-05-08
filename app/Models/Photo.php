<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Photo.php
class Photo extends Model
{

    protected $fillable = ['logement_id', 'path'];

    public function logement()
    {
        return $this->belongsTo(Logement::class);
    }
}
