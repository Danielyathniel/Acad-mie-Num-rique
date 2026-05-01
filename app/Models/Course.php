<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Course extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'thumbnail',
        'price',
        'is_published',
        'level',
        'language',
    ];

    // Génère automatiquement le slug à partir du titre
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($course) {
            $course->slug = Str::slug($course->title);
        });
    }

    // ===== RELATIONS =====
    
    // Un cours appartient à un professeur (instructor)
    public function instructor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Un cours a plusieurs sections
    public function sections()
    {
        return $this->hasMany(Section::class)->orderBy('order');
    }

    // Un cours a plusieurs vidéos
    public function videos()
    {
        return $this->hasMany(Video::class);
    }

    // Un cours a plusieurs inscriptions
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Un cours a plusieurs certificats
    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    // ===== MÉTHODES DE PROGRESSION =====
    
    /**
     * Récupère la progression d'un utilisateur pour ce cours
     */
    public function getUserProgress($userId)
    {
        $totalVideos = $this->videos()->count();
        if ($totalVideos === 0) return 0;
        
        $completedVideos = \DB::table('progress')
            ->where('user_id', $userId)
            ->whereIn('video_id', $this->videos->pluck('id'))
            ->where('watched', true)
            ->count();
        
        return round(($completedVideos / $totalVideos) * 100);
    }

    /**
     * Récupère les vidéos complétées par un utilisateur pour ce cours
     */
    public function getUserCompletedVideos($userId)
    {
        return $this->videos()->whereHas('progress', function($q) use ($userId) {
            $q->where('user_id', $userId)->where('watched', true);
        });
    }

    /**
     * Vérifie si un utilisateur est inscrit à ce cours
     */
    public function isUserEnrolled($userId)
    {
        return $this->enrollments()->where('user_id', $userId)->exists();
    }

    /**
     * Vérifie si l'utilisateur a terminé le cours (100%)
     */
    public function isCompletedByUser($userId)
    {
        return $this->getUserProgress($userId) >= 100;
    }
}