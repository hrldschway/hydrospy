<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Amenity extends Model
{
    use HasFactory;

    protected $fillable = [
        'evacuation_id',
        'name'
    ];

    public function evacuation()
    {
        return $this->belongsTo(Evacuation::class);
    }
}
