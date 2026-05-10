<?php
// app/Models/Report.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'reporter_id',
        'reportable_id',
        'reportable_type',
        'reason',
        'description',
        'status',
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportable()
    {
        return $this->morphTo();
    }

    // Labels lisibles pour les raisons
    public function getReasonLabelAttribute(): string
    {
        return match($this->reason) {
            'fake_profile'           => 'Faux profil',
            'inappropriate_content'  => 'Contenu inapproprié',
            'spam'                   => 'Spam',
            'harassment'             => 'Harcèlement',
            'fraud'                  => 'Arnaque / Fraude',
            'other'                  => 'Autre',
            default                  => $this->reason,
        };
    }

    // Labels lisibles pour le statut
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'En attente',
            'reviewed'  => 'Traité',
            'dismissed' => 'Rejeté',
            default     => $this->status,
        };
    }
}