<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpoPushToken extends Model
{
  use HasFactory;

  protected $fillable = [
    'user_id',
    'token'
  ];

  public function user()
  {
    return $this->hasOne(User::class);
  }
}
