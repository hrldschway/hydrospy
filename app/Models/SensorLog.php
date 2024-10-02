<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorLog extends Model
{
  use HasFactory;

  protected $fillable = [
    'sensor_id',
    'message',
    'log_at',
    'water_level',
    'wind_direction',
    'wind_speed',
    'rainfall_rate',
    'soil_moisture',
    'temperature',
    'humidity',
    'pressure',
    'lightning_count',
    'lightning_distance'
  ];

  protected $casts = [
    'log_at' => 'datetime'
  ];

  public function sensor()
  {
    return $this->belongsTo(Sensor::class);
  }
}
