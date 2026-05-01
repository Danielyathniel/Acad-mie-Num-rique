<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'course_id',
        'user_id',
        'title',
        'description',
        'correction',
        'correction_pdf',
        'bareme',
        'duration',
        'pass_score',
        'is_published',
    ];

    protected $casts = [
    'bareme' => 'array',
];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function submissions()
    {
        return $this->hasMany(ExamSubmission::class);
    }
}