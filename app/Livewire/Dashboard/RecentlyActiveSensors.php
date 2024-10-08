<?php

namespace App\Livewire\Dashboard;

use App\Models\SensorLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class RecentlyActiveSensors extends Component
{
    public function getSensorLatestLog()
    {
        $user = Auth::user();
        $query = SensorLog::select('sensors.id as sensor_id', 'sensors.code', 'sensor_logs.created_at')
            ->join('sensors', 'sensors.id', 'sensor_logs.sensor_id')
            ->where(function ($query) {
                $query->whereIn(
                'sensor_logs.id',
                DB::table('sensor_logs')
                    ->selectRaw('MAX(id) AS latest_id, sensor_id')
                    ->groupBy('sensor_id')
                    ->pluck('latest_id')
                );
            })
            ->orderByDesc('sensor_logs.created_at');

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

    public function refresh()
    {
        $this->getSensorLatestLog();
    }

    public function render()
    {
        $sensorsWithLatestLog = $this->getSensorLatestLog()
            ->take(3)
            ->get();

        return view('livewire.dashboard.recently-active-sensors', 
            compact('sensorsWithLatestLog'));
    }
}
