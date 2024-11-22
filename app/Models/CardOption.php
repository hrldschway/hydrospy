<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CardOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'card_id',
        'title',
        'is_correct'
    ];

    public function card()
    {
        return $this->belongsTo(Card::class);
    }
}
