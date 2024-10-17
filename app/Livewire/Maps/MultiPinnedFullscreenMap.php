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

    public function mount($sensorGroupId)
    {
        $this->sensors = $this->getSensors()->get();
        $this->sensor = $this->getSensors()->first();
        $this->sensorGroupId = $sensorGroupId;
    }

    public function getSensors()
    {
        $user = Auth::user();
        $query = DB::table('sensors')
                ->select('code', 'latitude', 'longitude')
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

    public function render()
    {
        return view('livewire.maps.multi-pinned-fullscreen-map');
    }
}
