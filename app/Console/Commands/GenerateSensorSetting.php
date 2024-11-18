<?php

namespace App\Console\Commands;

use App\Models\Sensor;
use App\Models\SensorSetting;
use Illuminate\Console\Command;

class GenerateSensorSetting extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sensor-settings:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $sensors = Sensor::whereDoesntHave('sensorSetting')->pluck('id');

        foreach ($sensors as $sensor) {
            $sensorSetting = new SensorSetting();
            $sensorSetting->sensor_id = $sensor;
            $sensorSetting->save();
        }

        $this->info('Generated sensor settings for all of sensors.');
    }
}
