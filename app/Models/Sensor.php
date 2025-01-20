<?php

namespace App\Models;

use App\Models\Scopes\AddressScope;
use App\Traits\HasAddress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Yajra\Address\Entities\Barangay;
use Yajra\Address\Entities\City;
use Yajra\Address\Entities\Province;

class Sensor extends Model
{
  use HasAddress, HasFactory;

  protected $fillable = [
    'sensor_group_id',
    'code',
    'type',
    'end_user',
    'street',
    'barangay_id',
    'city_id',
    'province_id',
    'region_id',
    'date_installed',
    'warranty',
    'features',
    'is_pinned',
    'latitude',
    'longitude'
  ];

  protected $casts = [
    'date_installed' => 'date'
  ];

  public function users()
  {
    return $this->belongsToMany(User::class)->withTimestamps();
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

  public function sensorLogs()
  {
    return $this->hasMany(SensorLog::class);
  }

  public function dummySensorLogs()
  {
    return $this->hasMany(DummySensorLog::class);
  }

  public function notifications()
  {
    return $this->morphToMany(Notification::class, 'notificationable');
  }

  public function pinnedSensors()
  {
    return $this->hasMany(PinnedSensor::class);
  }

  public function sensorGroup()
  {
    return $this->belongsTo(SensorGroup::class);
  }

  public function sensorSetting()
  {
    return $this->hasOne(SensorSetting::class);
  }

  public function incidentReports()
  {
    return $this->hasMany(IncidentReport::class);
  }

  public function weatherConfigurations()
  {
    return $this->hasMany(WeatherConfiguration::class);
  }

  protected static function booted()
  {
    static::addGlobalScope(new AddressScope);
  }

  public function user()
  {
    return $this->hasOne(User::class);
  }
}
