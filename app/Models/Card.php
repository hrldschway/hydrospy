<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id', 
        'type',
        'title', 
        'content', 
        'image_url', 
        'order',
        'is_visible'
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
