<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorSetting extends Model
{
  use HasFactory;

    protected $fillable = [
        'sensor_id',
        'water_level',
        'wind_speed_kph',
        'gust_kph',
        'rainfall_mm',
        'precipitation_percentage',
        'soil_moisture',
        'temperature',
        'humidity',
        'barometric_pressure',
        'sea_level_pressure',
        'vapor_pressure',
        'lightning_distance_km',
        'lightning_event_count',
        'solar_radiation',
        'uv_radiation',
        'heat_index'
    ];

    public function sensor()
    {
        return $this->belongsTo(Sensor::class);
    }
}
