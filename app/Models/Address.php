<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
  use HasFactory;

  protected $fillable = [
    'user_id',
    'region_id',
    'province_id',
    'city_id',
    'barangay_id',
    'street'
  ];

  public function user()
  {
    return $this->belongsTo(User::class);
  }
}
