<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = ['course_id', 'title', 'slug', 'summary', 'content'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function arModel()
    {
        return $this->hasOne(ArModel::class);
    }

    public function quiz()
    {
        return $this->hasOne(Quiz::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
