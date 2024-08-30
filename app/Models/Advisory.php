<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Advisory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'details',
        'date_published',
        'is_visible'
    ];

    public function scropeSearchAdvisories($query, $search = '')
    {
        return $query->where('title', 'LIKE', '%' . $search . '%');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
