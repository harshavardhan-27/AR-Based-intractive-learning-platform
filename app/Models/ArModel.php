<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArModel extends Model
{
    use HasFactory;

    protected $fillable = ['lesson_id', 'name', 'model_key', 'description'];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
