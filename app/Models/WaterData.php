<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaterData extends Model
{
  use HasFactory;

  protected $fillable = [
    'sensor_log_id',
    'level_one',
    'level_two',
    'level_three',
    'level_four',
    'level_five',
    'level_six'
  ];

  public function sensorLog()
  {
    return $this->belongsTo(SensorLog::class);
  }
}
