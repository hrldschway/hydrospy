<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoilData extends Model
{
  use HasFactory;

  protected $fillable = [
    'weather_data_id',
    'moisture',
    'status',
    'condition',
    'recommendation'
  ];

  public function weatherData()
  {
    return $this->belongsTo(WeatherData::class);
  }
}
