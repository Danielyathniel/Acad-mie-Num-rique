<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'phone',
        'poste',
        'direction',
        'type',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ===== RELATIONS =====
    
    /**
     * Relation avec les inscriptions aux cours
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Relation avec les certificats obtenus
     */
    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    /**
     * Relation avec les cours créés (pour les professeurs)
     */
    public function courses()
    {
        return $this->hasMany(Course::class, 'user_id');
    }

    /**
     * Relation avec les examens passés
     */
    public function examSubmissions()
    {
        return $this->hasMany(ExamSubmission::class);
    }

    /**
     * Relation avec les paiements effectués
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Relation avec la progression des vidéos
     */
    public function progress()
    {
        return $this->hasMany(Progress::class);
    }

    // ===== MÉTHODES UTILES =====
    
    /**
     * Vérifier si l'utilisateur est admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Vérifier si l'utilisateur est professeur
     */
    public function isProfessor(): bool
    {
        return $this->role === 'professeur';
    }

    /**
     * Vérifier si l'utilisateur est apprenant
     */
    public function isApprenant(): bool
    {
        return $this->role === 'apprenant';
    }

    /**
     * Vérifier si le compte est validé
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Vérifier si le compte est en attente
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Vérifier si le compte est rejeté
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    // ===== MÉTHODES DE PROGRESSION =====
    
    /**
     * Récupère la progression globale de l'utilisateur
     */
    public function getGlobalProgress(): float
    {
        $totalVideos = $this->progress()->count();
        if ($totalVideos === 0) return 0;
        
        $watchedVideos = $this->progress()->where('watched', true)->count();
        return round(($watchedVideos / $totalVideos) * 100, 1);
    }

    /**
     * Récupère le temps total d'apprentissage (en minutes)
     */
    public function getTotalLearningTime(): int
    {
        return $this->progress()->where('watched', true)->sum('last_position') ?? 0;
    }

    /**
     * Récupère le nombre de cours complétés
     */
    public function getCompletedCoursesCount(): int
    {
        return $this->enrollments()->where('completed', true)->count();
    }
}