<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Review.php
class Review extends Model
{
    protected $fillable = [
        'user_id', 'logement_id',
        'commentaire', 'note'
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Le logement concerné
    public function logement()
    {
        return $this->belongsTo(Logement::class);
    }
}