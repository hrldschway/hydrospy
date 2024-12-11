<?php

namespace App\Console\Commands;

use App\Enums\SensorTypeEnum;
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
        $sensors = Sensor::select('id', 'type')->whereDoesntHave('sensorSetting')->get();

        if ($sensors->isEmpty()) {
            $this->info('No sensors found to generate settings for.');
            return;
        }

        $this->info('Generating sensor settings for ' . $sensors->count() . ' sensors.');

        foreach ($sensors as $sensor) {
            $sensorSetting = new SensorSetting();
            $sensorSetting->sensor_id = $sensor->id;

            switch ($sensor->type) {
                case SensorTypeEnum::AUTOMATED_WEATHER_STATION:
                    $sensorSetting->wind_speed_kph = 20;
                    $sensorSetting->gust_kph = 20;
                    $sensorSetting->rainfall_mm = 25;
                    $sensorSetting->precipitation_percentage = 50;
                    $sensorSetting->soil_moisture = 30;
                    $sensorSetting->temperature = 34;
                    $sensorSetting->humidity = 70;
                    $sensorSetting->barometric_pressure = 1013;
                    $sensorSetting->sea_level_pressure = 1013;
                    $sensorSetting->vapor_pressure = 20;
                    $sensorSetting->lightning_distance_km = 2;
                    $sensorSetting->lightning_event_count = 4;
                    $sensorSetting->solar_radiation = 1000;
                    $sensorSetting->heat_index = 30;
                    break;
                
                case SensorTypeEnum::FLOOD_EARLY_WARNING_SYSTEM:
                    $sensorSetting->water_level = 4;
                    break;
            }
            $sensorSetting->save();
        }

        $this->info('Generated sensor settings for ' . $sensors->count() . ' sensors.');
    }
}
