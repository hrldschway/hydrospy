<?php

namespace App\Models;

use App\Traits\HasAddress;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Yajra\Address\Entities\Barangay;
use Yajra\Address\Entities\City;
use Yajra\Address\Entities\Province;

class Evacuation extends Model
{
  use HasAddress, HasFactory;

  protected $fillable = [
    'name',
    'street',
    'barangay_id',
    'city_id',
    'province_id',
    'latitude',
    'longitude'
  ];

  public function name(): Attribute
  {
    return Attribute::make(
      set: fn(string $value) => Str::headline($value)
    );
  }

  public function street(): Attribute
  {
    return Attribute::make(
      set: fn(string $value) => Str::headline($value)
    );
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
}
