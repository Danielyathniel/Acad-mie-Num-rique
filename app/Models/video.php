<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'course_id',
        'section_id',
        'title',
        'description',
        'path',
        'duration',
        'order',
        'is_free'
    ];

    // ===== RELATIONS =====
    
    // Une vidéo appartient à un cours
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Une vidéo appartient à une section
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    // Une vidéo a des progressions (qui l'ont regardée)
    public function progress()
    {
        return $this->hasMany(Progress::class);
    }
}