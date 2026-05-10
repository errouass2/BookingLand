<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Report; // ← ICI en haut, pas dans la classe

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'is_active',
        'is_verified',
        'document_path',
        'cin_recto',
        'cin_verso',
        'google_id',
        'google_avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
            'is_verified'       => 'boolean',
        ];
    }

    // ── Rôles ────────────────────────────────────────────────────────────────
    public function isAdmin()   { return $this->role === 'admin'; }
    public function isOwner()   { return $this->role === 'owner'; }
    public function isStudent() { return $this->role === 'student'; }

    // ── Logements ────────────────────────────────────────────────────────────
    public function logements()
    {
        return $this->hasMany(Logement::class);
    }

    // ── Reviews ──────────────────────────────────────────────────────────────
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // ── Messages ─────────────────────────────────────────────────────────────
    public function messagesSent()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function messagesReceived()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    // ── Signalements ─────────────────────────────────────────────────────────
    public function reportsReceived()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function reportsMade()
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function isReportedBy(int $reporterId): bool
    {
        return $this->reportsReceived()
                    ->where('reporter_id', $reporterId)
                    ->exists();
    }

    public function reportsCount(): int
    {
        return $this->reportsReceived()->count();
    }
}