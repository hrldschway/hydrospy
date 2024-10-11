<?php

namespace App\Models;

use App\Traits\HasAddress;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Yajra\Address\Entities\Barangay;
use Yajra\Address\Entities\City;
use Yajra\Address\Entities\Province;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasAddress, HasApiTokens, HasFactory, Notifiable;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'barangay_id',
        'city_id',
        'province_id',
        'name',
        'email',
        'password',
        'last_login_at',
        'last_login_ip',
        'profile_photo_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
    ];

    public function addresses()
    {
        return $this->hasMany(Address::class);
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

    public function notifications()
    {
        return $this->belongsToMany(Notification::class)->withTimestamps();
    }

    protected function name(): Attribute
    {
        return Attribute::make(
        set: fn (string $value) => trim($value)
        );
    }

    protected function email(): Attribute
    {
        return Attribute::make(
        set: fn (string $value) => trim($value)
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

    public function pinnedSensors()
    {
        return $this->hasMany(PinnedSensor::class);
    }

    public function file()
    {
        return $this->morphOne(File::class, 'file');
    }

    public function incidentReports()
    {
        return $this->hasMany(IncidentReport::class);
    }

    public function incidentReportActivities()
    {
        return $this->hasMany(IncidentReport::class);
    }
}
