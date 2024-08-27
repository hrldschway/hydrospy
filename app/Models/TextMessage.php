<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class TextMessage extends Model
{
  use HasFactory;

  protected $fillable = [
    'message',
    'sender',
    'is_synced'
  ];

  public function getReceivedDateAttribute()
  {
    return $this->created_at->format('F j, Y h:i:s A');
  }
}
