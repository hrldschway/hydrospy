<?php

namespace App\Models;

use App\Models\Accessors\UserAccessor;
use App\Traits\HasAddress;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\Notification;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Yajra\Address\Entities\Barangay;
use Yajra\Address\Entities\City;
use Yajra\Address\Entities\Province;

class User extends Authenticatable implements MustVerifyEmail
{
  use HasAddress, HasApiTokens, HasFactory, HasRoles, Notifiable, UserAccessor;

  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
    'pinned_sensor_id',
    'street',
    'barangay_id',
    'city_id',
    'province_id',
    'region_id',
    'name',
    'email',
    'password',
    'last_login_at',
    'last_login_ip',
    'profile_photo',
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

  public function sensors()
  {
    return $this->belongsToMany(Sensor::class)->withTimestamps();
  }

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

  public function routeNotificationForTelegram()
  {
    return $this->telegram_id;
  }

  public function sensor()
  {
    return $this->belongsTo(Sensor::class);
  }
}
