<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PinnedSensorCollection;
use App\Models\PinnedSensor;
use App\Models\User;
use Illuminate\Http\Request;

class PinnedSensorController extends Controller
{
    public function pinSensor(Request $request)
    {
        $pinnedSensor = new PinnedSensor();
        $pinnedSensor->user_id = $request->user()->id;
        $pinnedSensor->sensor_id = $request->sensor_id;
        $pinnedSensor->save();
    }

    public function unpinSensor(PinnedSensor $pinnedSensor)
    {
        $pinnedSensor->delete();
    }

    public function index()
    {
        $user = User::find(auth()->user()->id);
        $pinnedSensors = $user->pinnedSensors()->orderByDesc('created_at')->paginate();

        return response()->json(new PinnedSensorCollection($pinnedSensors));
    }
}
