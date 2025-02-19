<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UvData extends Model
{
  use HasFactory;

  protected $fillable = [
    'weather_data_id',
    'index',
    'risk_level'
  ];

  public function weatherData()
  {
    return $this->belongsTo(WeatherData::class);
  }
}
