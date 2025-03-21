<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorThreshold extends Model
{
  use HasFactory;

  protected $fillable = [
    'sensor_id',
    'label',
    'priority',
    'threshold_value',
    'unit',
  ];

  /**
   * Get the sensor that owns the threshold.
   */
  public function sensor()
  {
    return $this->belongsTo(Sensor::class);
  }
}
