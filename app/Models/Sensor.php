<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Yajra\Address\HasAddress;

class Sensor extends Model
{
  use HasAddress, HasFactory;

  protected $fillable = [
    'code',
    'type',
    'end_user',
    'address',
    'barangay_id',
    'city_id',
    'province_id',
    'date_installed',
    'warranty',
    'features',
    'latitude',
    'longitude'
  ];

  public function sensorLogs()
  {
    return $this->hasMany(SensorLog::class);
  }

  public function notifications()
  {
    return $this->morphToMany(Notification::class, 'notificationable');
  }

  public function pinnedSensors()
  {
    return $this->hasMany(PinnedSensor::class);
  }
}
