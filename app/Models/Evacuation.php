<?php

namespace App\Models;

use App\Models\Scopes\AddressScope;
use App\Traits\HasAddress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Yajra\Address\Entities\Barangay;
use Yajra\Address\Entities\City;
use Yajra\Address\Entities\Province;

class Evacuation extends Model
{
    use HasAddress, HasFactory;

    protected $fillable = [
        'name',
        'capacity',
        'photo_url',
        'street',
        'barangay_id',
        'city_id',
        'province_id',
        'latitude',
        'longitude'
    ];

    protected $appends = ['address'];

    public function amenities()
    {
        return $this->hasMany(Amenity::class);
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(Barangay::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function file()
    {
      return $this->morphOne(File::class, 'file');
    }

    protected static function booted()
    {
        static::addGlobalScope(new AddressScope);
    }
}
