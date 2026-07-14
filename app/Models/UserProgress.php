<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProgress extends Model
{
    protected $table = 'user_progress';

    protected $fillable = [
        'user_id',
        'lesson_key',
        'course_key',
        'lesson_title',
        'subject',
        'completed',
        'viewed_at',
        'completed_at',
        'quiz_completed',
        'quiz_score',
        'quiz_completed_at',
    ];

    protected $casts = [
        'completed' => 'boolean',
        'quiz_completed' => 'boolean',
        'viewed_at' => 'datetime',
        'completed_at' => 'datetime',
        'quiz_completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
