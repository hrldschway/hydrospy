<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncidentReportActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'incident_report_id',
        'message'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function incidentReport()
    {
        return $this->belongsTo(IncidentReport::class);
    }
}
