<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id', 
        'title', 
        'content', 
        'media', 
        'duration', 
        'order'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function cards()
    {
        return $this->hasMany(Card::class);
    }

    public function file()
    {
      return $this->morphOne(File::class, 'file');
    }
}
