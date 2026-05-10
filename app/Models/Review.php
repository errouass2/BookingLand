<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Review.php
class Review extends Model
{
    protected $fillable = [
         'user_id', 'logement_id', 'commentaire', 'note', 'is_visible'
    ];

    protected $casts = ['is_visible' => 'boolean'];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function reports()  { return $this->morphMany(Report::class, 'reportable'); }

    // Le logement concerné
    public function logement()
    {
        return $this->belongsTo(Logement::class);
    }
}