<?php

namespace App\Models;

use App\Models\Scopes\AddressScope;
use App\Traits\HasAddress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Yajra\Address\Entities\Barangay;
use Yajra\Address\Entities\City;
use Yajra\Address\Entities\Province;

class Advisory extends Model
{
  use HasAddress, HasFactory;

  protected $fillable = [
    'user_id',
    'barangay_id',
    'city_id',
    'province_id',
    'title',
    'details',
    'date_published',
    'is_visible',
    'is_sent'
  ];

  protected $casts = [
    'date_published' => 'datetime'
  ];

  public function scopeSearchAdvisories($query, $search = '')
  {
    return $query->where('title', 'LIKE', '%' . $search . '%');
  }

  public function user()
  {
    return $this->belongsTo(User::class);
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

  public function files()
  {
    return $this->morphMany(File::class, 'file');
  }

  protected static function booted()
  {
    static::addGlobalScope(new AddressScope);
  }
}
