<?php

namespace App\Models;

use App\Models\Scopes\AddressScope;
use App\Traits\HasAddress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Yajra\Address\Entities\Barangay;
use Yajra\Address\Entities\City;
use Yajra\Address\Entities\Province;

class SensorGroup extends Model
{
    use HasAddress, HasFactory;

    protected $fillable = [
        'barangay_id',
        'city_id',
        'province_id',
        'name'
    ];

    public function sensors()
    {
        return $this->hasMany(Sensor::class);
    }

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

    protected static function booted()
    {
        static::addGlobalScope(new AddressScope);
    }
}
