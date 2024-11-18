<?php

namespace App\Models;

use App\Models\Scopes\AddressScope;
use App\Traits\HasAddress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Yajra\Address\Entities\Barangay;
use Yajra\Address\Entities\City;
use Yajra\Address\Entities\Province;

class IncidentReport extends Model
{
  use HasAddress;
  use HasFactory;

    protected $fillable = [
        'user_id',
        'sensor_id',
        'report_type_id',
        'report_type',
        'street',
        'barangay_id',
        'city_id',
        'province_id',
        'details',
        'media',
        'status',
        'report_at',
        'latitude',
        'longitude',
        'rejection_reason'
    ];

    protected $casts = [
        'report_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reportType()
    {
        return $this->belongsTo(ReportType::class);
    }

    public function sensor()
    {
        return $this->belongsTo(Sensor::class);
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

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    protected static function booted()
    {
        static::addGlobalScope(new AddressScope);
    }
}
