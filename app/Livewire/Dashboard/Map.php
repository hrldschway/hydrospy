<?php

namespace App\Livewire\Dashboard;

use App\Models\Sensor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Map extends Component
{
    public $sensors;
    public $incidentReports;
    public $sensor;
    public $irIcon;
    public $wrIcon;
    public $awsIcon;
    public $fewsIcon;
    public $ssewsIcon;

    public function mount()
    {
        $this->sensors = $this->getSensors()->get();
        $this->incidentReports = $this->getIncidentReports()->get();
        $this->sensor = $this->getSensor()->first();
        $this->irIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23ff003d&icon=exclamation&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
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
                ->orderBy('date_installed');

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

    public function getSensor()
    {
        $user = Auth::user();
        $query = DB::table('sensors')
                ->select('code', 'type', 'latitude', 'longitude')
                ->orderBy('date_installed');

        if ($user->pinned_sensor_id) {
            $query->where('id', $user->pinned_sensor_id);
        }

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
                DB::raw('COALESCE(users.name, sensors.code) as name'),
                DB::raw('COALESCE(report_types.name, \'\') as report_type'),
                'incident_reports.report_type as type',
                'incident_reports.latitude', 
                'incident_reports.longitude'
            )
            ->leftJoin('users', function ($join) {
                $join->on('users.id', '=', 'incident_reports.user_id');
            })
            ->leftJoin('sensors', function ($join) {
                $join->on('sensors.id', '=', 'incident_reports.sensor_id');
            })
            ->leftJoin('report_types', function ($join) {
                $join->on('report_types.id', '=', 'incident_reports.report_type_id');
            })
            ->where('incident_reports.report_at', '>=', now()->subDays(7));

        return $query;
    }

    public function render()
    {
        return view('livewire.dashboard.map');
    }
}
