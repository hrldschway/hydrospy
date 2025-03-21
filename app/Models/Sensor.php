<?php

namespace App\Models;

use App\Models\Scopes\AddressScope;
use App\Traits\HasAddress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{
  BelongsTo,
  BelongsToMany,
  HasMany,
  HasOne,
  MorphToMany
};
use Yajra\Address\Entities\Barangay;
use Yajra\Address\Entities\City;
use Yajra\Address\Entities\Province;

class Sensor extends Model
{
  use HasFactory, HasAddress;

  /**
   * Mass assignable attributes.
   */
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
    'longitude',
  ];

  /**
   * Attribute casting for proper data type handling.
   */
  protected $casts = [
    'date_installed' => 'date',
    'is_pinned' => 'boolean',
    'latitude' => 'float',
    'longitude' => 'float',
  ];

  /**
   * The users associated with this sensor.
   */
  public function users(): BelongsToMany
  {
    return $this->belongsToMany(User::class)->withTimestamps();
  }

  /**
   * The sensor group this sensor belongs to.
   */
  public function sensorGroup(): BelongsTo
  {
    return $this->belongsTo(SensorGroup::class);
  }

  /**
   * The configuration settings related to this sensor.
   */
  public function sensorSetting(): HasOne
  {
    return $this->hasOne(SensorSetting::class);
  }

  /**
   * The threshold definitions for this sensor.
   */
  public function thresholds(): HasMany
  {
    return $this->hasMany(SensorThreshold::class);
  }

  /**
   * Sensor logs recorded from actual sensor data.
   */
  public function sensorLogs(): HasMany
  {
    return $this->hasMany(SensorLog::class);
  }

  /**
   * Dummy logs (test or synthetic data).
   */
  public function dummySensorLogs(): HasMany
  {
    return $this->hasMany(DummySensorLog::class);
  }

  /**
   * Notifications associated with this sensor (polymorphic).
   */
  public function notifications(): MorphToMany
  {
    return $this->morphToMany(Notification::class, 'notificationable');
  }

  /**
   * Pinned sensors (used for UI/map prioritization).
   */
  public function pinnedSensors(): HasMany
  {
    return $this->hasMany(PinnedSensor::class);
  }

  /**
   * Incident reports generated for this sensor.
   */
  public function incidentReports(): HasMany
  {
    return $this->hasMany(IncidentReport::class);
  }

  /**
   * Weather configurations linked to this sensor.
   */
  public function weatherConfigurations(): HasMany
  {
    return $this->hasMany(WeatherConfiguration::class);
  }

  /**
   * Location: Barangay relationship.
   */
  public function barangay(): BelongsTo
  {
    return $this->belongsTo(Barangay::class);
  }

  /**
   * Location: City relationship.
   */
  public function city(): BelongsTo
  {
    return $this->belongsTo(City::class);
  }

  /**
   * Location: Province relationship.
   */
  public function province(): BelongsTo
  {
    return $this->belongsTo(Province::class);
  }

  /**
   * Boot method: Apply global scopes.
   */
  protected static function booted(): void
  {
    static::addGlobalScope(new AddressScope);
  }
}
