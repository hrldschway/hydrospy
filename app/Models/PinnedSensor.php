<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PinnedSensor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sensor_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sensor()
    {
        return $this->belongsTo(Sensor::class);
    }
}
