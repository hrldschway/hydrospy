<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnvironmentData extends Model
{
  use HasFactory;

  protected $fillable = [
    'weather_data_id',
    'temperature',
    'humidity',
    'heat_index'
  ];

  public function weatherData()
  {
    return $this->belongsTo(WeatherData::class);
  }
}
