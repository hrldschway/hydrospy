<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Advisory extends Model
{
  use HasFactory;

  protected $fillable = [
    'user_id',
    'title',
    'details',
    'date_published',
    'is_visible'
  ];

  protected $casts = [
    'date_published' => 'datetime'
  ];

  public function scopeSearchAdvisories($query, $search = '')
  {
    return $query->where('title', 'LIKE', '%' . $search . '%');
  }

  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function files()
  {
    return $this->morphMany(File::class, 'file');
  }
}
