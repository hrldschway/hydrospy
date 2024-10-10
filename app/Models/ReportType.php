<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name'
    ];

    public function incidentReports()
    {
        return $this->hasMany(IncidentReport::class);
    }
}
