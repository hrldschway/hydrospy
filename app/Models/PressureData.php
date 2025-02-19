<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PressureData extends Model
{
  use HasFactory;

  protected $fillable = [
    'weather_data_id',
    'barometric',
    'sea_level',
    'altitude',
    'vapor'
  ];

  public function weatherData()
  {
    return $this->belongsTo(WeatherData::class);
  }
}
