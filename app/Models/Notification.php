<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\AsCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
  use HasFactory;

  protected $fillable = [
    'title',
    'message',
    'data',
    'schedule_at',
    'is_sent'
  ];

  /**
   * Get the attributes that should be cast.
   *
   * @return array<string, string>
   */
  protected function casts(): array
  {
    return [
      'created_at' => 'datetime:F j, Y H:i:s',
      'data' => 'array',
    ];
  }

  public function users()
  {
    return $this->belongsToMany(User::class)->withTimestamps();
  }

  public function sensors()
  {
    return $this->morphedByMany(Sensor::class, 'notificationable')->withTimestamps();
  }

  public function getCreationDateAttribute()
  {
    return Carbon::parse($this->created_at)->format('F j, Y H:i:s A');
  }

  public function getScheduledDateAttribute()
  {
    return $this->schedule_at ? Carbon::parse($this->schedule_at)->format('F j, Y H:i:s A') : null;
  }
}
