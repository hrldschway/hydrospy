<?php

namespace App\Models;

use App\Models\Scopes\AddressScope;
use App\Traits\HasAddress;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\AsCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Yajra\Address\Entities\Barangay;
use Yajra\Address\Entities\City;
use Yajra\Address\Entities\Province;

class Notification extends Model
{
  use HasAddress, HasFactory;

  protected $fillable = [
    'barangay_id',
    'city_id',
    'province_id',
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

  public function barangay()
  {
      return $this->belongsTo(Barangay::class);
  }

  public function city()
  {
      return $this->belongsTo(City::class);
  }

  public function province()
  {
      return $this->belongsTo(Province::class);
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

  protected static function booted()
  {
      static::addGlobalScope(new AddressScope);
  }
}
