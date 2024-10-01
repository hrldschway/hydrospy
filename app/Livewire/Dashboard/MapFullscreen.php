<?php

namespace App\Livewire\Dashboard;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class MapFullscreen extends Component
{
    public $sensors;
    public $sensor;

    public function mount()
    {
        $this->sensors = $this->getSensors()->get();
        $this->sensor = $this->getSensors()->first();
    }

    public function getSensors()
    {
        $user = Auth::user();
        $query = DB::table('sensors')
                ->select('code', 'latitude', 'longitude')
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
        return view('livewire.dashboard.map-fullscreen');
    }
}
