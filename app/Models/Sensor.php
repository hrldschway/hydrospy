<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sensor extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'municipality',
        'owner',
        'address',
        'date_installed',
        'warranty',
        'features',
        'latitude',
        'longitude'
    ];

    public function sensorLogs()
    {
        return $this->hasMany(SensorLog::class);
    }

    public function notifications()
    {
        return $this->morphToMany(Notification::class, 'notificationable');
    }

    public function pinnedSensors()
    {
        return $this->hasMany(PinnedSensor::class);
    }
}
