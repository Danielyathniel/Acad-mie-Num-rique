<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    protected $fillable = [
        'user_id',
        'video_id',
        'watched',
        'watched_at',
        'last_position'
    ];

    protected $casts = [
        'watched' => 'boolean',
        'watched_at' => 'datetime'
    ];

    // ===== RELATIONS =====
    
    // Une progression appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Une progression est liée à une vidéo
    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}