<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'progress',
        'completed',
        'completed_at'
    ];

    protected $casts = [
        'completed' => 'boolean',
        'completed_at' => 'datetime'
    ];

    // ===== RELATIONS =====
    
    // Une inscription appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Une inscription est liée à un cours
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Calculer la progression basée sur les vidéos
    public function calculateProgress()
    {
        $totalVideos = $this->course->videos()->count();
        if ($totalVideos === 0) return 0;
        
        $watchedVideos = Progress::where('user_id', $this->user_id)
            ->whereIn('video_id', $this->course->videos->pluck('id'))
            ->where('watched', true)
            ->count();
        
        return round(($watchedVideos / $totalVideos) * 100);
    }
}