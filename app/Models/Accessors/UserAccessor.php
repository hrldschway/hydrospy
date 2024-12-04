<?php

namespace App\Models\Accessors;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait UserAccessor
{

  protected function name(): Attribute
  {
    return Attribute::make(
      set: fn(string $value) => trim($value)
    );
  }

  protected function email(): Attribute
  {
    return Attribute::make(
      set: fn(string $value) => trim($value)
    );
  }

  public function getProfilePhotoUrlAttribute()
  {
    if ($this->profile_photo_path) {
      return asset('storage/' . $this->profile_photo_path);
    }

    return $this->profile_photo_path;
  }

  public function getDefaultAddressAttribute()
  {
    return $this->addresses?->first();
  }
}
