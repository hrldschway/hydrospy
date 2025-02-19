<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WindData extends Model
{
  use HasFactory;

  protected $fillable = [
    'weather_data_id',
    'speed_current_mps',
    'speed_current_kph',
    'gust_max_mps',
    'gust_max_kph',
    'direction_deg',
    'direction_cardinal'
  ];

  public function weatherData()
  {
    return $this->belongsTo(WeatherData::class);
  }
}
