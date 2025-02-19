<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeatherData extends Model
{
  use HasFactory;

  protected $fillable = [
    'sensor_id',
    'recorded_at'
  ];

  protected $casts = [
    'recorded_at' => 'datetime'
  ];

  public function sensor()
  {
    return $this->belongsTo(Sensor::class);
  }

  public function windData()
  {
    return $this->hasOne(WindData::class);
  }

  public function uvData()
  {
    return $this->hasOne(UvData::class);
  }

  public function soilData()
  {
    return $this->hasOne(SoilData::class);
  }

  public function rainData()
  {
    return $this->hasOne(RainData::class);
  }

  public function environmentData()
  {
    return $this->hasOne(EnvironmentData::class);
  }

  public function pressureData()
  {
    return $this->hasOne(PressureData::class);
  }
}
