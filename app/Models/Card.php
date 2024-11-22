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
        'media', 
        'order',
        'is_visible'
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function cardOptions()
    {
        return $this->hasMany(CardOption::class);
    }

    public function cardQuestion()
    {
        return $this->hasOne(CardQuestion::class);
    }

    public function file()
    {
      return $this->morphOne(File::class, 'file');
    }
}
