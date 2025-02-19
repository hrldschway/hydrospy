<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RainData extends Model
{
  use HasFactory;

  protected $fillable = [
    'weather_data_id',
    'mm'
  ];

  public function weatherData()
  {
    return $this->belongsTo(WeatherData::class);
  }
}
