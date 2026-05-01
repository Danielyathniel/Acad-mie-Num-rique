<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Certificate extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'uuid',
        'score',
        'file_path',
        'status'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($certificate) {
            $certificate->uuid = (string) Str::uuid();
        });
    }

    // ===== RELATIONS =====
    
    // Un certificat appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un certificat est lié à un cours
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}