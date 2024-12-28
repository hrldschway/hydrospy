<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DummySensorLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'sensor_id',
        'message',
        'log_at',
        'water_level',
        'wind_direction_degrees',
        'wind_direction_label',
        'wind_speed_kph',
        'wind_speed_label',
        'gust_kph',
        'rainfall_mm',
        'rainfall_label',
        'precipitation_percentage',
        'precipitation_rate_mm_per_hour',
        'soil_moisture',
        'temperature',
        'humidity',
        'barometric_pressure',
        'sea_level_pressure',
        'vapor_pressure',
        'lightning_distance_km',
        'lightning_event_count',
        'solar_radiation',
        'heat_index',
        'has_checked'
    ];

    public function sensor()
    {
        return $this->belongsTo(Sensor::class);
    }
}
