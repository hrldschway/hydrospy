<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Yajra\Address\Entities\Barangay;
use Yajra\Address\Entities\City;
use Yajra\Address\Entities\Province;
use Yajra\Address\HasAddress;

class Sensor extends Model
{
    use HasAddress, HasFactory;

    protected $fillable = [
        'code',
        'type',
        'end_user',
        'street',
        'barangay_id',
        'city_id',
        'province_id',
        'region_id',
        'date_installed',
        'warranty',
        'features',
        'latitude',
        'longitude'
    ];

    public function barangay()
    {
        return $this->belongsTo(Barangay::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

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
