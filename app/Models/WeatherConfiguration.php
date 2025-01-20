<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeatherConfiguration extends Model
{
    use HasFactory;

    protected $fillable = [
        'sensor_id',
        'name',
        'is_displayed',
        'order'
    ];

    public function sensor()
    {
        return $this->belongsTo(Sensor::class);
    }
}
