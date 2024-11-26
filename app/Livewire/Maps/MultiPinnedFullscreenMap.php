<?php

namespace App\Livewire\Maps;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class MultiPinnedFullscreenMap extends Component
{
    public $sensors;
    public $sensor;
    public $sensorGroupId;
    public $incidentReports;
    public $irIcon;
    public $wrIcon;
    public $awsIcon;
    public $fewsIcon;
    public $ssewsIcon;

    public function mount($sensorGroupId = null, $isDisplaySensors = false, $isDisplayIncidentReports = false)
    {
        $this->sensors = $isDisplaySensors ? $this->getSensors()->get() : null;
        $this->sensor = $this->getSensors()->first();
        $this->incidentReports = $isDisplayIncidentReports ? $this->getIncidentReports()->get() : null;
        $this->sensorGroupId = $sensorGroupId;
        $this->irIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23ffbf00&icon=exclamation&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
        $this->wrIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23ff003d&icon=cloud&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
        $this->awsIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23538cd7&icon=cloud-sun-rain&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
        $this->fewsIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23538cd7&icon=tint&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
        $this->ssewsIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23538cd7&icon=water&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
    }

    public function getSensors()
    {
        $user = Auth::user();
        $query = DB::table('sensors')
                ->select('code', 'type', 'latitude', 'longitude')
                ->where('sensor_group_id', $this->sensorGroupId)
                ->orderBy('id');

        if ($user->barangay_id != null) {
            $query->where('barangay_id', $user->barangay_id)
                ->where('city_id', $user->city_id)
                ->where('province_id', $user->province_id);
        }

        if ($user->city_id != null && $user->barangay_id == null) {
            $query->where('city_id', $user->city_id)
                ->where('province_id', $user->province_id);
        }

        if ($user->province_id != null && $user->city_id == null && $user->barangay_id == null) {
            $query->where('province_id', $user->province_id);
        }

        return $query;
    }

    public function getIncidentReports()
    {
        $query = DB::table('incident_reports')
            ->select(
                'users.name as user_name', 
                DB::raw('COALESCE(report_types.name, \'\') as report_type'),
                'latitude', 
                'longitude'
            )
            ->leftJoin('users', function ($join) {
                $join->on('users.id', '=', 'incident_reports.user_id');
            })
            ->leftJoin('sensors', function ($join) {
                $join->on('sensors.id', '=', 'incident_reports.sensor_id');
            })
            ->leftJoin('report_types', function ($join) {
                $join->on('report_types.id', '=', 'incident_reports.report_type_id');
            });

        return $query;
    }

    public function render()
    {
        return view('livewire.maps.multi-pinned-fullscreen-map');
    }
}
